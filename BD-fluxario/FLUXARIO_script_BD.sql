-- =====================================================================
--  FLUXARIO — Sistema de inventario para MiPymes
--  Script de base de datos para MySQL 8.0.16 o superior
--  Fuente: MER v2 (10 entidades, 12 relaciones) y diagrama de clases.
--  13 tablas = 10 entidades + 3 tablas intermedias (relaciones N:M):
--      proveedor_producto (Trae), detalle_compra (Incluye), detalle_venta (Contiene)
--
--  Reglas de borrado:
--    ON DELETE RESTRICT : no deja borrar el registro padre si tiene hijos.
--                         Usuarios, productos, categorías y proveedores no se
--                         borran: se desactivan con su columna estado.
--    ON DELETE CASCADE  : el detalle de una compra o venta se borra con ella.
--    ON DELETE SET NULL : si se suprimen los datos de un cliente (derecho de
--                         supresión, Ley 1581 de 2012), sus ventas quedan
--                         como "consumidor final".
--    ON UPDATE CASCADE  : en todas las llaves foráneas.
--
--  La actualización del stock, el kárdex y las advertencias se programan en
--  el backend (Java), dentro de una transacción. La base de datos garantiza
--  con CHECK que el stock nunca quede negativo y que cada movimiento cuadre.
-- =====================================================================

DROP DATABASE IF EXISTS fluxario_db;
CREATE DATABASE fluxario_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE fluxario_db;


-- =====================================================================
--  CONFIGURACIÓN
-- =====================================================================

CREATE TABLE configuracion_negocio (
  id_configuracion  INT            NOT NULL DEFAULT 1  COMMENT 'Identificador de la configuración; siempre 1 (una sola fila)',
  nit               VARCHAR(20)    NOT NULL  COMMENT 'NIT del negocio, con o sin dígito de verificación (ej. 900123456-7)',
  nombre_negocio    VARCHAR(100)   NOT NULL  COMMENT 'Nombre o razón social que aparece en comprobantes y reportes',
  direccion         VARCHAR(150)   NOT NULL  COMMENT 'Dirección del negocio',
  telefono          VARCHAR(20)    NOT NULL  COMMENT 'Teléfono del negocio (solo dígitos)',
  logo              VARCHAR(255)   NULL      COMMENT 'Ruta o URL del logo del negocio',
  iva_por_defecto   DECIMAL(5,2)   NOT NULL DEFAULT 19.00  COMMENT 'Porcentaje de IVA que se propone al crear un producto',
  PRIMARY KEY (id_configuracion),
  CONSTRAINT ck_config_una_fila  CHECK (id_configuracion = 1),
  CONSTRAINT ck_config_nit       CHECK (nit REGEXP '^[0-9]{6,15}(-[0-9])?$'),
  CONSTRAINT ck_config_telefono  CHECK (telefono REGEXP '^[0-9]{7,15}$'),
  CONSTRAINT ck_config_iva       CHECK (iva_por_defecto BETWEEN 0 AND 100)
) ENGINE = InnoDB
  COMMENT = 'Datos del negocio que usa el sistema (HU-09). Entidad independiente: una sola fila';


-- =====================================================================
--  USUARIOS
-- =====================================================================

CREATE TABLE usuario (
  id_usuario      INT                               NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único del usuario',
  num_documento   VARCHAR(20)                       NOT NULL  COMMENT 'Número de documento; se usa para iniciar sesión',
  nombre          VARCHAR(100)                      NOT NULL  COMMENT 'Nombre completo',
  telefono        VARCHAR(20)                       NOT NULL  COMMENT 'Teléfono de contacto (solo dígitos)',
  correo          VARCHAR(100)                      NOT NULL  COMMENT 'Correo electrónico; sirve para recuperar la contraseña',
  direccion       VARCHAR(150)                      NOT NULL  COMMENT 'Dirección de residencia',
  contrasena      VARCHAR(255)                      NOT NULL  COMMENT 'Contraseña cifrada (hash bcrypt); nunca en texto plano',
  rol             ENUM('ADMINISTRADOR','EMPLEADO')  NOT NULL DEFAULT 'EMPLEADO'  COMMENT 'Rol del usuario (enum Rol del diagrama de clases)',
  estado          TINYINT(1)                        NOT NULL DEFAULT 1  COMMENT 'Estado: 1 = activo, 0 = inactivo (no puede iniciar sesión)',
  registrado_por  INT                               NULL      COMMENT 'Administrador que registró al usuario (relación reflexiva Registra); NULL para el primer administrador',
  PRIMARY KEY (id_usuario),
  CONSTRAINT uq_usuario_documento  UNIQUE (num_documento),
  CONSTRAINT uq_usuario_correo     UNIQUE (correo),
  CONSTRAINT ck_usuario_documento  CHECK (CHAR_LENGTH(num_documento) BETWEEN 5 AND 20),
  CONSTRAINT ck_usuario_correo     CHECK (correo LIKE '%_@_%._%'),
  CONSTRAINT ck_usuario_telefono   CHECK (telefono REGEXP '^[0-9]{7,15}$'),
  CONSTRAINT ck_usuario_contrasena CHECK (CHAR_LENGTH(contrasena) >= 60),
  CONSTRAINT ck_usuario_estado     CHECK (estado IN (0, 1)),
  CONSTRAINT fk_usuario_registrado_por FOREIGN KEY (registrado_por) REFERENCES usuario (id_usuario)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Personas que operan el sistema: administradores y empleados (HU-01 a HU-07)';


-- =====================================================================
--  CATÁLOGO
-- =====================================================================

CREATE TABLE categoria (
  id_categoria  INT           NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único de la categoría',
  nombre        VARCHAR(45)   NOT NULL  COMMENT 'Nombre de la categoría',
  descripcion   VARCHAR(150)  NULL      COMMENT 'Descripción de la categoría',
  estado        TINYINT(1)    NOT NULL DEFAULT 1  COMMENT 'Estado: 1 = activa, 0 = inactiva',
  PRIMARY KEY (id_categoria),
  CONSTRAINT uq_categoria_nombre UNIQUE (nombre),
  CONSTRAINT ck_categoria_nombre CHECK (TRIM(nombre) <> ''),
  CONSTRAINT ck_categoria_estado CHECK (estado IN (0, 1))
) ENGINE = InnoDB
  COMMENT = 'Clasificación de los productos (HU-10, HU-11)';

CREATE TABLE producto (
  id_producto      INT            NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único del producto',
  codigo_sku       VARCHAR(30)    NOT NULL  COMMENT 'Código interno único del producto (SKU)',
  nombre           VARCHAR(100)   NOT NULL  COMMENT 'Nombre del producto',
  descripcion      TEXT           NULL      COMMENT 'Descripción detallada',
  precio_venta     DECIMAL(12,2)  NOT NULL  COMMENT 'Precio de venta al público vigente (sin IVA)',
  precio_costo     DECIMAL(12,2)  NOT NULL  COMMENT 'Último costo de compra por unidad; se usa en el inventario valorizado',
  iva              DECIMAL(5,2)   NOT NULL DEFAULT 19.00  COMMENT 'Porcentaje de IVA del producto',
  stock            INT            NOT NULL DEFAULT 0  COMMENT 'Unidades disponibles; solo cambia con movimientos de inventario',
  stock_minimo     INT            NOT NULL DEFAULT 0  COMMENT 'Al llegar a este nivel se genera una advertencia STOCK_BAJO',
  stock_maximo     INT            NOT NULL  COMMENT 'Cantidad máxima recomendada en bodega',
  ubicacion_stock  VARCHAR(60)    NULL      COMMENT 'Ubicación física: estante, vitrina, bodega',
  estado           TINYINT(1)     NOT NULL DEFAULT 1  COMMENT 'Estado: 1 = activo, 0 = inactivo (no se vende)',
  id_categoria     INT            NOT NULL  COMMENT 'Categoría del producto (relación Pertenece)',
  PRIMARY KEY (id_producto),
  CONSTRAINT uq_producto_sku        UNIQUE (codigo_sku),
  CONSTRAINT ck_producto_sku        CHECK (TRIM(codigo_sku) <> ''),
  CONSTRAINT ck_producto_nombre     CHECK (TRIM(nombre) <> ''),
  CONSTRAINT ck_producto_precio     CHECK (precio_venta > 0),
  CONSTRAINT ck_producto_costo      CHECK (precio_costo >= 0),
  CONSTRAINT ck_producto_iva        CHECK (iva BETWEEN 0 AND 100),
  CONSTRAINT ck_producto_stock      CHECK (stock >= 0),
  CONSTRAINT ck_producto_minimo     CHECK (stock_minimo >= 0),
  CONSTRAINT ck_producto_maximo     CHECK (stock_maximo >= stock_minimo),
  CONSTRAINT ck_producto_estado     CHECK (estado IN (0, 1)),
  CONSTRAINT fk_producto_categoria  FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Productos del catálogo (HU-12 a HU-15, HU-20)';

CREATE TABLE proveedor (
  id_proveedor  INT           NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único del proveedor',
  nit           VARCHAR(20)   NOT NULL  COMMENT 'NIT del proveedor, con o sin dígito de verificación',
  nombre        VARCHAR(100)  NOT NULL  COMMENT 'Nombre o razón social',
  direccion     VARCHAR(150)  NOT NULL  COMMENT 'Dirección del proveedor',
  telefono      VARCHAR(20)   NOT NULL  COMMENT 'Teléfono (solo dígitos)',
  correo        VARCHAR(100)  NULL      COMMENT 'Correo electrónico',
  pagina_web    VARCHAR(150)  NULL      COMMENT 'Página web',
  dia_entrega   VARCHAR(20)   NULL      COMMENT 'Día habitual de entrega del pedido (ej. martes)',
  estado        TINYINT(1)    NOT NULL DEFAULT 1  COMMENT 'Estado: 1 = activo, 0 = inactivo',
  PRIMARY KEY (id_proveedor),
  CONSTRAINT uq_proveedor_nit      UNIQUE (nit),
  CONSTRAINT ck_proveedor_nit      CHECK (nit REGEXP '^[0-9]{6,15}(-[0-9])?$'),
  CONSTRAINT ck_proveedor_nombre   CHECK (TRIM(nombre) <> ''),
  CONSTRAINT ck_proveedor_telefono CHECK (telefono REGEXP '^[0-9]{7,15}$'),
  CONSTRAINT ck_proveedor_correo   CHECK (correo IS NULL OR correo LIKE '%_@_%._%'),
  CONSTRAINT ck_proveedor_estado   CHECK (estado IN (0, 1))
) ENGINE = InnoDB
  COMMENT = 'Empresas que surten la mercancía (HU-16 a HU-18)';

CREATE TABLE proveedor_producto (
  id_proveedor  INT  NOT NULL  COMMENT 'Proveedor (relación Trae)',
  id_producto   INT  NOT NULL  COMMENT 'Producto que el proveedor puede surtir (relación Trae)',
  PRIMARY KEY (id_proveedor, id_producto),
  CONSTRAINT fk_provprod_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_provprod_producto  FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Tabla intermedia de la relación N:M Trae: qué productos puede surtir cada proveedor (HU-19)';


-- =====================================================================
--  VENTAS: CLIENTES
-- =====================================================================

CREATE TABLE cliente (
  id_cliente          INT                          NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único del cliente',
  tipo_documento      ENUM('CC','CE','NIT','PAS')  NOT NULL DEFAULT 'CC'  COMMENT 'Tipo de documento (enum TipoDocumento)',
  num_documento       VARCHAR(20)                  NOT NULL  COMMENT 'Número de documento',
  nombre              VARCHAR(100)                 NOT NULL  COMMENT 'Nombre completo o razón social',
  telefono            VARCHAR(20)                  NOT NULL  COMMENT 'Teléfono (solo dígitos)',
  correo              VARCHAR(100)                 NULL      COMMENT 'Correo electrónico (opcional)',
  direccion           VARCHAR(150)                 NULL      COMMENT 'Dirección (opcional)',
  autoriza_datos      TINYINT(1)                   NOT NULL DEFAULT 0  COMMENT 'Autorización de tratamiento de datos (Ley 1581 de 2012): 1 = sí',
  fecha_autorizacion  DATETIME                     NULL      COMMENT 'Fecha y hora en que el cliente dio la autorización',
  PRIMARY KEY (id_cliente),
  CONSTRAINT uq_cliente_documento     UNIQUE (tipo_documento, num_documento),
  CONSTRAINT ck_cliente_documento     CHECK (CHAR_LENGTH(num_documento) BETWEEN 5 AND 20),
  CONSTRAINT ck_cliente_telefono      CHECK (telefono REGEXP '^[0-9]{7,15}$'),
  CONSTRAINT ck_cliente_correo        CHECK (correo IS NULL OR correo LIKE '%_@_%._%'),
  CONSTRAINT ck_cliente_autorizacion  CHECK (autoriza_datos = 1 AND fecha_autorizacion IS NOT NULL)
) ENGINE = InnoDB
  COMMENT = 'Clientes que autorizaron el tratamiento de sus datos (HU-31). Sin autorización, la venta va como consumidor final';


-- =====================================================================
--  COMPRAS
-- =====================================================================

CREATE TABLE compra (
  id_compra     INT                           NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único de la compra',
  num_factura   VARCHAR(30)                   NOT NULL  COMMENT 'Número de la factura del proveedor',
  fecha         DATE                          NOT NULL  COMMENT 'Fecha de la factura',
  sub_total     DECIMAL(12,2)                 NOT NULL  COMMENT 'Suma de cantidad × costo unitario de los detalles',
  iva           DECIMAL(12,2)                 NOT NULL DEFAULT 0.00  COMMENT 'Valor total del IVA de la compra',
  monto_final   DECIMAL(12,2)                 NOT NULL  COMMENT 'Sub_total + IVA',
  estado        ENUM('REGISTRADA','ANULADA')  NOT NULL DEFAULT 'REGISTRADA'  COMMENT 'Estado de la compra (enum EstadoCompra)',
  id_proveedor  INT                           NOT NULL  COMMENT 'Proveedor que emitió la factura (relación Suministra)',
  id_usuario    INT                           NOT NULL  COMMENT 'Usuario que registró la compra (relación Añade)',
  PRIMARY KEY (id_compra),
  CONSTRAINT uq_compra_factura    UNIQUE (id_proveedor, num_factura),
  CONSTRAINT ck_compra_factura    CHECK (TRIM(num_factura) <> ''),
  CONSTRAINT ck_compra_valores    CHECK (sub_total >= 0 AND iva >= 0),
  CONSTRAINT ck_compra_monto      CHECK (monto_final = sub_total + iva),
  CONSTRAINT fk_compra_proveedor  FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_compra_usuario    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Compras de mercancía a los proveedores (HU-27 a HU-30)';

CREATE TABLE detalle_compra (
  id_compra       INT            NOT NULL  COMMENT 'Compra a la que pertenece la línea (relación Incluye)',
  id_producto     INT            NOT NULL  COMMENT 'Producto comprado (relación Incluye)',
  cantidad        INT            NOT NULL  COMMENT 'Unidades compradas',
  costo_unitario  DECIMAL(12,2)  NOT NULL  COMMENT 'Costo por unidad en esta factura',
  PRIMARY KEY (id_compra, id_producto),
  CONSTRAINT fk_detcompra_compra   FOREIGN KEY (id_compra) REFERENCES compra (id_compra)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detcompra_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT ck_detcompra_valores  CHECK (cantidad > 0 AND costo_unitario > 0)
) ENGINE = InnoDB
  COMMENT = 'Tabla intermedia de la relación N:M Incluye: productos de cada compra';


-- =====================================================================
--  VENTAS
-- =====================================================================

CREATE TABLE venta (
  id_venta           INT                                                         NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único de la venta',
  num_venta          VARCHAR(20)                                                 NOT NULL  COMMENT 'Consecutivo visible de la venta (ej. V-000045)',
  fecha              DATETIME                                                    NOT NULL DEFAULT CURRENT_TIMESTAMP  COMMENT 'Fecha y hora de la venta',
  sub_total          DECIMAL(12,2)                                               NOT NULL  COMMENT 'Suma de cantidad × precio unitario de los detalles',
  descuento          DECIMAL(12,2)                                               NOT NULL DEFAULT 0.00  COMMENT 'Valor del descuento aplicado (HU-34)',
  iva                DECIMAL(12,2)                                               NOT NULL DEFAULT 0.00  COMMENT 'Valor total del IVA de la venta',
  monto_final        DECIMAL(12,2)                                               NOT NULL  COMMENT 'Sub_total - descuento + IVA',
  metodo_pago        ENUM('EFECTIVO','TARJETA','TRANSFERENCIA','NEQUI','DAVIPLATA')  NOT NULL DEFAULT 'EFECTIVO'  COMMENT 'Método de pago (enum MetodoPago)',
  estado_venta       ENUM('COMPLETADA','ANULADA')                                NOT NULL DEFAULT 'COMPLETADA'  COMMENT 'Estado de la venta (enum EstadoVenta)',
  direccion_entrega  VARCHAR(150)                                                NULL      COMMENT 'Dirección de entrega si es domicilio',
  id_usuario         INT                                                         NOT NULL  COMMENT 'Usuario que realizó la venta (relación Realiza)',
  id_cliente         INT                                                         NULL      COMMENT 'Cliente (relación Corresponde); NULL = consumidor final',
  PRIMARY KEY (id_venta),
  CONSTRAINT uq_venta_numero     UNIQUE (num_venta),
  CONSTRAINT ck_venta_valores    CHECK (sub_total >= 0 AND descuento >= 0 AND iva >= 0),
  CONSTRAINT ck_venta_descuento  CHECK (descuento <= sub_total),
  CONSTRAINT ck_venta_monto      CHECK (monto_final = sub_total - descuento + iva),
  CONSTRAINT fk_venta_cliente    FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_venta_usuario    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Ventas del negocio (HU-32 a HU-37)';

CREATE TABLE detalle_venta (
  id_venta         INT            NOT NULL  COMMENT 'Venta a la que pertenece la línea (relación Contiene)',
  id_producto      INT            NOT NULL  COMMENT 'Producto vendido (relación Contiene)',
  cantidad         INT            NOT NULL  COMMENT 'Unidades vendidas',
  precio_unitario  DECIMAL(12,2)  NOT NULL  COMMENT 'Precio por unidad al momento de la venta (no cambia si después sube el precio)',
  PRIMARY KEY (id_venta, id_producto),
  CONSTRAINT fk_detventa_venta    FOREIGN KEY (id_venta) REFERENCES venta (id_venta)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detventa_producto FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT ck_detventa_valores  CHECK (cantidad > 0 AND precio_unitario > 0)
) ENGINE = InnoDB
  COMMENT = 'Tabla intermedia de la relación N:M Contiene: productos de cada venta';


-- =====================================================================
--  INVENTARIO (KÁRDEX Y ADVERTENCIAS)
-- =====================================================================

CREATE TABLE movimiento_inventario (
  id_movimiento     INT                                                                              NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único del movimiento',
  tipo              ENUM('ENTRADA_COMPRA','SALIDA_VENTA','AJUSTE_ENTRADA','AJUSTE_SALIDA','DEVOLUCION')  NOT NULL  COMMENT 'Tipo de movimiento (enum TipoMovimiento); define si suma o resta',
  cantidad          INT                                                                              NOT NULL  COMMENT 'Unidades que entran o salen (siempre positivo)',
  stock_anterior    INT                                                                              NOT NULL  COMMENT 'Stock del producto antes del movimiento',
  stock_resultante  INT                                                                              NOT NULL  COMMENT 'Stock del producto después del movimiento',
  fecha             DATETIME                                                                         NOT NULL DEFAULT CURRENT_TIMESTAMP  COMMENT 'Fecha y hora del movimiento',
  motivo            VARCHAR(150)                                                                     NULL      COMMENT 'Motivo; obligatorio en los ajustes (pérdida, daño, conteo físico, inventario inicial)',
  referencia        VARCHAR(60)                                                                      NULL      COMMENT 'Documento que originó el movimiento (ej. Venta V-000045, Compra FV-889)',
  id_producto       INT                                                                              NOT NULL  COMMENT 'Producto afectado (relación Tiene)',
  id_usuario        INT                                                                              NOT NULL  COMMENT 'Usuario responsable (relación Ejecuta)',
  PRIMARY KEY (id_movimiento),
  CONSTRAINT ck_mov_cantidad   CHECK (cantidad > 0),
  CONSTRAINT ck_mov_stock      CHECK (stock_anterior >= 0 AND stock_resultante >= 0),
  CONSTRAINT ck_mov_cuadre     CHECK (
      (tipo IN ('ENTRADA_COMPRA','AJUSTE_ENTRADA','DEVOLUCION') AND stock_resultante = stock_anterior + cantidad)
   OR (tipo IN ('SALIDA_VENTA','AJUSTE_SALIDA')               AND stock_resultante = stock_anterior - cantidad)),
  CONSTRAINT ck_mov_motivo     CHECK (tipo NOT IN ('AJUSTE_ENTRADA','AJUSTE_SALIDA') OR (motivo IS NOT NULL AND TRIM(motivo) <> '')),
  CONSTRAINT fk_mov_producto   FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_mov_usuario    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Kárdex: cada entrada y salida de unidades (HU-22 a HU-24, HU-28, HU-33)';

CREATE TABLE advertencia (
  id_advertencia    INT                            NOT NULL AUTO_INCREMENT  COMMENT 'Identificador único de la advertencia',
  tipo              ENUM('STOCK_BAJO','AGOTADO')   NOT NULL  COMMENT 'Tipo de advertencia (enum TipoAdvertencia)',
  fecha_creacion    DATETIME                       NOT NULL DEFAULT CURRENT_TIMESTAMP  COMMENT 'Fecha y hora en que se generó',
  stock_registrado  INT                            NOT NULL  COMMENT 'Stock del producto cuando se generó la advertencia',
  estado            ENUM('PENDIENTE','ATENDIDA')   NOT NULL DEFAULT 'PENDIENTE'  COMMENT 'Estado (enum EstadoAdvertencia); pasa a ATENDIDA al reponer stock',
  id_producto       INT                            NOT NULL  COMMENT 'Producto que generó la advertencia (relación Genera)',
  PRIMARY KEY (id_advertencia),
  CONSTRAINT ck_adv_stock        CHECK (stock_registrado >= 0),
  CONSTRAINT ck_adv_tipo         CHECK (tipo <> 'AGOTADO' OR stock_registrado = 0),
  CONSTRAINT fk_adv_producto     FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB
  COMMENT = 'Alertas de stock bajo o agotado por producto (HU-25, HU-26)';


-- =====================================================================
--  ÍNDICES DE CONSULTA (búsquedas y reportes frecuentes)
-- =====================================================================

CREATE INDEX ix_producto_nombre    ON producto (nombre);                       -- HU-15 búsqueda por nombre
CREATE INDEX ix_venta_fecha        ON venta (fecha);                           -- HU-37, HU-41 reportes por periodo
CREATE INDEX ix_compra_fecha       ON compra (fecha);                          -- HU-30, HU-41
CREATE INDEX ix_mov_producto_fecha ON movimiento_inventario (id_producto, fecha);  -- HU-24 kárdex por producto
CREATE INDEX ix_adv_estado         ON advertencia (estado);                    -- HU-26, HU-38 advertencias pendientes
