DROP DATABASE IF EXISTS fluxario;
CREATE DATABASE fluxario;
USE fluxario;

CREATE TABLE usuario (
    id_usuario        SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    num_documento     INT UNSIGNED NULL UNIQUE,          -- NULL permitido: quien se registra con Google no lo trae
    nombre            VARCHAR(255) NOT NULL,
    telefono          VARCHAR(20) NULL,                  -- NULL permitido: Google no entrega teléfono
    correo            VARCHAR(255) NOT NULL UNIQUE,
    google_id         VARCHAR(255) NULL UNIQUE,          -- Identificador único ("sub") de la cuenta de Google
    direccion         VARCHAR(255) NULL,                 -- NULL permitido: Google no entrega dirección
    contrasena        VARCHAR(255) BINARY NULL,          -- NULL cuando el usuario solo entra con Google
    rol               ENUM('Administrador', 'Empleado') NOT NULL,
    estado            BOOLEAN NOT NULL DEFAULT TRUE,
    id_administrador  SMALLINT UNSIGNED NULL,
    FOREIGN KEY (id_administrador) REFERENCES usuario (id_usuario)
);

CREATE TABLE proveedor (
    id_proveedor  SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nit           VARCHAR(20) NOT NULL UNIQUE,
    nombre        VARCHAR(255) NOT NULL,
    direccion     VARCHAR(255) NOT NULL,
    telefono      VARCHAR(20) NOT NULL,
    correo        VARCHAR(255) NOT NULL,
    pagina_web    VARCHAR(255) NULL,
    dia_entrega   DATE NOT NULL,
    estado        BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE categoria (
    id_categoria  SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(255) NOT NULL,
    descripcion   VARCHAR(255) NOT NULL,
    estado        BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE producto (
    id_producto      SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo_sku       VARCHAR(30) NOT NULL UNIQUE,
    nombre           VARCHAR(255) NOT NULL,
    descripcion      VARCHAR(255) NULL,
    precio_venta     MEDIUMINT UNSIGNED NOT NULL,
    precio_costo     MEDIUMINT UNSIGNED NOT NULL,
    iva              TINYINT UNSIGNED NOT NULL,
    stock            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    stock_minimo     SMALLINT UNSIGNED NOT NULL,
    stock_maximo     SMALLINT UNSIGNED NOT NULL,
    ubicacion_stock  VARCHAR(100) NOT NULL,
    estado           BOOLEAN NOT NULL DEFAULT TRUE,
    id_categoria     SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categoria (id_categoria)
);

CREATE TABLE advertencia (
    id_advertencia    MEDIUMINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo              ENUM('Stock bajo', 'Exceso de stock') NOT NULL,
    fecha_creacion    DATE NOT NULL,
    stock_registrado  SMALLINT UNSIGNED NOT NULL,
    estado            BOOLEAN NOT NULL DEFAULT TRUE,
    id_producto       SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
);

CREATE TABLE cliente (
    id_cliente         MEDIUMINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_documento     ENUM('CC', 'CE', 'NIT', 'PAS') NOT NULL,
    num_documento      VARCHAR(20) NOT NULL UNIQUE,
    nombre             VARCHAR(255) NOT NULL,
    telefono           VARCHAR(20) NOT NULL,
    correo             VARCHAR(255) NULL,
    direccion          VARCHAR(255) NOT NULL,
    autoriza_datos     BOOLEAN NOT NULL DEFAULT FALSE,
    fecha_autorizacion DATE NULL
);

CREATE TABLE venta (
    id_venta           MEDIUMINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    num_venta          VARCHAR(30) NOT NULL UNIQUE,
    fecha              DATE NOT NULL,
    sub_total          INT UNSIGNED NOT NULL,
    descuento          INT UNSIGNED NOT NULL DEFAULT 0,
    iva                INT UNSIGNED NOT NULL,
    monto_final        INT UNSIGNED NOT NULL,
    metodo_pago        ENUM('Efectivo', 'Tarjeta', 'Transferencia') NOT NULL,
    estado_venta       BOOLEAN NOT NULL DEFAULT TRUE,
    direccion_entrega  VARCHAR(255) NULL,
    id_usuario         SMALLINT UNSIGNED NOT NULL,
    id_cliente         MEDIUMINT UNSIGNED NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario),
    FOREIGN KEY (id_cliente) REFERENCES cliente (id_cliente)
);

CREATE TABLE compra (
    id_compra     MEDIUMINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    num_factura   VARCHAR(30) NOT NULL UNIQUE,
    fecha         DATE NOT NULL,
    sub_total     INT UNSIGNED NOT NULL,
    iva           INT UNSIGNED NOT NULL,
    monto_final   INT UNSIGNED NOT NULL,
    estado        BOOLEAN NOT NULL DEFAULT TRUE,
    id_usuario    SMALLINT UNSIGNED NOT NULL,
    id_proveedor  SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario),
    FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor)
);

CREATE TABLE Detalle_compra (
    id_compra       MEDIUMINT UNSIGNED NOT NULL,
    id_producto     SMALLINT UNSIGNED NOT NULL,
    cantidad        SMALLINT UNSIGNED NOT NULL,
    costo_unitario  MEDIUMINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_compra, id_producto),
    FOREIGN KEY (id_compra) REFERENCES compra (id_compra),
    FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
);

CREATE TABLE Detalle_venta (
    id_venta         MEDIUMINT UNSIGNED NOT NULL,
    id_producto      SMALLINT UNSIGNED NOT NULL,
    cantidad         SMALLINT UNSIGNED NOT NULL,
    precio_unitario  MEDIUMINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_venta, id_producto),
    FOREIGN KEY (id_venta) REFERENCES venta (id_venta),
    FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
);

CREATE TABLE trae (
    id_proveedor  SMALLINT UNSIGNED NOT NULL,
    id_producto   SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_proveedor, id_producto),
    FOREIGN KEY (id_proveedor) REFERENCES proveedor (id_proveedor),
    FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
);

CREATE TABLE movimiento_inventario (
    id_movimiento     MEDIUMINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo              ENUM('Entrada', 'Salida', 'Ajuste') NOT NULL,
    cantidad          SMALLINT UNSIGNED NOT NULL,
    fecha             DATE NOT NULL,
    stock_anterior    SMALLINT UNSIGNED NOT NULL,
    stock_resultante  SMALLINT UNSIGNED NOT NULL,
    motivo            VARCHAR(255) NULL,
    referencia        VARCHAR(50) NULL,
    id_usuario        SMALLINT UNSIGNED NOT NULL,
    id_producto       SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario),
    FOREIGN KEY (id_producto) REFERENCES producto (id_producto)
);

CREATE TABLE configuracion_negocio (
    id_configuracion  TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_negocio    VARCHAR(255) NOT NULL,
    nit               VARCHAR(20) NOT NULL,
    direccion         VARCHAR(255) NOT NULL,
    telefono          VARCHAR(20) NOT NULL,
    iva_por_defecto   TINYINT UNSIGNED NOT NULL,
    logo              VARCHAR(255) NULL
);

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

/*Registro usuario*/
DELIMITER //
CREATE PROCEDURE nombre_usuario(
IN P_NUM_DOCUMENTO INT,
IN P_NOMBRE VARCHAR (255),
IN P_TELEFONO VARCHAR (255),
IN P_CORREO VARCHAR (255),
IN P_DIRECCION VARCHAR (255),
IN P_CONTRASENA VARCHAR (255),
IN P_ROL ENUM ('Administrador','Empleado'),
IN P_ESTADO BOOLEAN
)
BEGIN
	INSERT INTO usuario (NUM_DOCUMENTO, NOMBRE, TELEFONO, CORREO, DIRECCION, CONTRASENA, ROL, ESTADO)
    VALUES (P_NUM_DOCUMENTO, P_NOMBRE, P_TELEFONO, P_CORREO, P_DIRECCION, P_CONTRASENA, P_ROL, P_ESTADO);
END //
DELIMITER ;

/*Registros proveedor*/
DELIMITER //
CREATE PROCEDURE nombre_proveedor(
IN P_NIT VARCHAR (20),
IN P_NOMBRE VARCHAR (255),
IN P_DIRECCION VARCHAR (255),
IN P_TELEFONO VARCHAR (20),
IN P_CORREO VARCHAR (255),
IN P_PAGINA_WEB VARCHAR(255),
IN P_DIA_ENTREGA DATE,
IN P_ESTADO TINYINT
)
BEGIN
	INSERT INTO proveedor (NIT, NOMBRE, DIRECCION, TELEFONO, CORREO, PAGINA_WEB, DIA_ENTREGA, ESTADO)
    VALUES (P_NIT, P_NOMBRE, P_DIRECCION, P_TELEFONO, P_CORREO,P_PAGINA_WEB, P_DIA_ENTREGA, P_ESTADO);
END //

DELIMITER ;

/*Registros categoria*/
DELIMITER //
CREATE PROCEDURE categoria_producto(
IN P_NOMBRE VARCHAR (255),
IN P_DESCRIPCION VARCHAR (255),
IN P_ESTADO BOOLEAN
)
BEGIN
	INSERT INTO categoria (NOMBRE,DESCRIPCION,ESTADO)
    VALUES (P_NOMBRE,P_DESCRIPCION,P_ESTADO);
END //
DELIMITER ;

/*Registros productos*/
DELIMITER //
CREATE PROCEDURE detalles_productos(
IN P_CODIGO_SKU VARCHAR (30),
IN P_NOMBRE VARCHAR(255),
IN P_DESCRIPCION VARCHAR(255),
IN P_PRECIO_VENTA MEDIUMINT,
IN P_PRECIO_COSTO MEDIUMINT,
IN P_IVA TINYINT,
IN P_STOCK SMALLINT,
IN P_STOCK_MINIMO SMALLINT,
IN P_STOCK_MAXIMO SMALLINT,
IN P_UBICACION_STOCK VARCHAR (100),
IN P_ESTADO BOOLEAN,
IN P_ID_CATEGORIA SMALLINT UNSIGNED
)
BEGIN	
	INSERT INTO producto(CODIGO_SKU, NOMBRE, DESCRIPCION,PRECIO_VENTA,PRECIO_COSTO,
    IVA,STOCK,STOCK_MINIMO,STOCK_MAXIMO,UBICACION_STOCK,ESTADO,ID_CATEGORIA)
    VALUES (P_CODIGO_SKU, P_NOMBRE, P_DESCRIPCION,P_PRECIO_VENTA,P_PRECIO_COSTO,P_IVA,P_STOCK,
    P_STOCK_MINIMO,P_STOCK_MAXIMO,P_UBICACION_STOCK,P_ESTADO,P_ID_CATEGORIA);
    END //
DELIMITER ;

/*Registro advertencia*/
DELIMITER //
CREATE PROCEDURE nombre_advertencia(
IN P_TIPO ENUM ('Stock bajo', 'Exceso de stock'),
IN P_FECHA_CREACION DATE,
IN P_STOCK_REGISTRADO SMALLINT,
IN P_ESTADO BOOLEAN,
IN P_ID_PRODUCTO SMALLINT UNSIGNED
)
BEGIN 
	INSERT INTO advertencia(TIPO, FECHA_CREACION, STOCK_REGISTRADO, ESTADO, ID_PRODUCTO)
	VALUES (P_TIPO, P_FECHA_CREACION, P_STOCK_REGISTRADO, P_ESTADO, P_ID_PRODUCTO);
    END //

DELIMITER ;

/*Registro cliente*/
DELIMITER //
CREATE PROCEDURE nombre_cliente (
IN P_TIPO_DOCUMENTO ENUM ('CC','CE','NIT','PAS'),
IN P_NUM_DOCUMENTO VARCHAR (20),
IN P_NOMBRE VARCHAR (255),
IN P_TELEFONO VARCHAR(20),
IN P_CORREO VARCHAR (255),
IN P_DIRECCION VARCHAR(255),
IN P_AUTORIZA_DATOS BOOLEAN,
IN P_FECHA_AUTORIZACION DATE
)
BEGIN
	INSERT INTO cliente(TIPO_DOCUMENTO,NUM_DOCUMENTO,NOMBRE,TELEFONO,CORREO,DIRECCION,AUTORIZA_DATOS,FECHA_AUTORIZACION)
    VALUES (P_TIPO_DOCUMENTO,P_NUM_DOCUMENTO,P_NOMBRE,P_TELEFONO,P_CORREO,P_DIRECCION,P_AUTORIZA_DATOS,P_FECHA_AUTORIZACION);
	END // 

DELIMITER ;

/*Registro venta*/
DELIMITER //
CREATE PROCEDURE nombre_venta(
IN P_NUM_VENTA VARCHAR (30),
IN P_FECHA DATE,
IN P_SUB_TOTAL INT,
IN P_DESCUENTO INT,
IN P_IVA INT,
IN P_MONTO_FINAL INT,
IN P_METODO_PAGO ENUM ('Efectivo','Tarjeta','Transferencia'),
IN P_ESTADO_VENTA BOOLEAN,
IN P_DIRECCION_ENTREGA VARCHAR (255),
IN P_ID_USUARIO SMALLINT UNSIGNED,
IN P_ID_CLIENTE MEDIUMINT UNSIGNED
)
BEGIN
	INSERT INTO venta (num_venta, fecha, sub_total, descuento, iva, monto_final, metodo_pago,
                       estado_venta, direccion_entrega, id_usuario, id_cliente)
    VALUES (P_NUM_VENTA, P_FECHA, P_SUB_TOTAL, P_DESCUENTO, P_IVA, P_MONTO_FINAL, P_METODO_PAGO,
            P_ESTADO_VENTA, P_DIRECCION_ENTREGA, P_ID_USUARIO, P_ID_CLIENTE);
END //
DELIMITER ;

/*Consulta multi tabla*/


DELIMITER //
CREATE PROCEDURE CONSULTA_PROVEEDOR()
BEGIN
SELECT producto.ID_PRODUCTO, producto.NOMBRE, producto.STOCK, proveedor.NOMBRE, 
proveedor.TELEFONO, proveedor.CORREO, proveedor.NIT  
FROM producto INNER JOIN proveedor 
ON proveedor.ID_PROVEEDOR = producto.ID_PRODUCTO;
END //
DELIMITER ; 

CALL CONSULTA_PROVEEDOR();

DELIMITER //
CREATE PROCEDURE CONSULTA_ESPECIFICA(IN P_ID INT)
BEGIN
SELECT producto.ID_PRODUCTO, producto.NOMBRE, producto.STOCK, proveedor.NOMBRE, 
proveedor.TELEFONO, proveedor.CORREO, proveedor.NIT  
FROM producto INNER JOIN proveedor 
ON proveedor.ID_PROVEEDOR = producto.ID_PRODUCTO
WHERE producto.ID_PRODUCTO = P_ID;
END //
DELIMITER ; 

/*============================================DISPARADORES===========================================*/

DELIMITER //
 
/* 1. VENTA: al agregar un producto a una venta, valida y descuenta el stock */
CREATE TRIGGER trg_detalle_venta_ai
AFTER INSERT ON Detalle_venta
FOR EACH ROW
BEGIN
    DECLARE v_stock SMALLINT UNSIGNED;
    DECLARE v_usuario SMALLINT UNSIGNED;
    DECLARE v_fecha DATE;
    DECLARE v_num VARCHAR(30);
 
    SELECT stock INTO v_stock FROM producto WHERE id_producto = NEW.id_producto FOR UPDATE;
 
    IF v_stock < NEW.cantidad THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para la venta';
    END IF;
 
    SELECT id_usuario, fecha, num_venta INTO v_usuario, v_fecha, v_num
    FROM venta WHERE id_venta = NEW.id_venta;
 
    UPDATE producto SET stock = stock - NEW.cantidad WHERE id_producto = NEW.id_producto;
 
    INSERT INTO movimiento_inventario
        (tipo, cantidad, fecha, stock_anterior, stock_resultante, motivo, referencia, id_usuario, id_producto)
    VALUES
        ('Salida', NEW.cantidad, v_fecha, v_stock, v_stock - NEW.cantidad, 'Venta', v_num, v_usuario, NEW.id_producto);
END //
 
/* 2. COMPRA: al agregar un producto a una compra, suma el stock */
CREATE TRIGGER trg_detalle_compra_ai
AFTER INSERT ON Detalle_compra
FOR EACH ROW
BEGIN
    DECLARE v_stock SMALLINT UNSIGNED;
    DECLARE v_usuario SMALLINT UNSIGNED;
    DECLARE v_fecha DATE;
    DECLARE v_fact VARCHAR(30);
 
    SELECT stock INTO v_stock FROM producto WHERE id_producto = NEW.id_producto FOR UPDATE;
 
    SELECT id_usuario, fecha, num_factura INTO v_usuario, v_fecha, v_fact
    FROM compra WHERE id_compra = NEW.id_compra;
 
    UPDATE producto
    SET stock = stock + NEW.cantidad,
        precio_costo = NEW.costo_unitario
    WHERE id_producto = NEW.id_producto;
 
    INSERT INTO movimiento_inventario
        (tipo, cantidad, fecha, stock_anterior, stock_resultante, motivo, referencia, id_usuario, id_producto)
    VALUES
        ('Entrada', NEW.cantidad, v_fecha, v_stock, v_stock + NEW.cantidad, 'Compra', v_fact, v_usuario, NEW.id_producto);
END //
 
/* 3. VENTA ANULADA: devuelve el stock de los productos vendidos */
CREATE TRIGGER trg_venta_au
AFTER UPDATE ON venta
FOR EACH ROW
BEGIN
    IF OLD.estado_venta = TRUE AND NEW.estado_venta = FALSE THEN
        INSERT INTO movimiento_inventario
            (tipo, cantidad, fecha, stock_anterior, stock_resultante, motivo, referencia, id_usuario, id_producto)
        SELECT 'Entrada', d.cantidad, CURDATE(), p.stock, p.stock + d.cantidad,
               'Anulacion de venta', NEW.num_venta, NEW.id_usuario, d.id_producto
        FROM Detalle_venta d JOIN producto p ON p.id_producto = d.id_producto
        WHERE d.id_venta = NEW.id_venta;
 
        UPDATE producto p JOIN Detalle_venta d ON d.id_producto = p.id_producto
        SET p.stock = p.stock + d.cantidad
        WHERE d.id_venta = NEW.id_venta;
    END IF;
END //
 
/* 4. PRODUCTO: crea o cierra advertencias cuando cambia el stock */
CREATE TRIGGER trg_producto_au
AFTER UPDATE ON producto
FOR EACH ROW
BEGIN
    IF NEW.stock < NEW.stock_minimo AND NOT EXISTS
       (SELECT 1 FROM advertencia
        WHERE id_producto = NEW.id_producto AND tipo = 'Stock bajo' AND estado = TRUE) THEN
        INSERT INTO advertencia (tipo, fecha_creacion, stock_registrado, id_producto)
        VALUES ('Stock bajo', CURDATE(), NEW.stock, NEW.id_producto);
    END IF;
 
    IF NEW.stock > NEW.stock_maximo AND NOT EXISTS
       (SELECT 1 FROM advertencia
        WHERE id_producto = NEW.id_producto AND tipo = 'Exceso de stock' AND estado = TRUE) THEN
        INSERT INTO advertencia (tipo, fecha_creacion, stock_registrado, id_producto)
        VALUES ('Exceso de stock', CURDATE(), NEW.stock, NEW.id_producto);
    END IF;
 
    UPDATE advertencia SET estado = FALSE
    WHERE id_producto = NEW.id_producto AND estado = TRUE
      AND ((tipo = 'Stock bajo' AND NEW.stock >= NEW.stock_minimo)
        OR (tipo = 'Exceso de stock' AND NEW.stock <= NEW.stock_maximo));
END //
 
DELIMITER ;
 