# Fluxario

Sistema de inventario para mipymes de Bogotá: productos, categorías, proveedores, compras, ventas, alertas de stock y usuarios con roles. Hecho en PHP (patrón MVC) con MySQL.

## Requisitos

- **PHP 8.1 o superior** con las extensiones `pdo_mysql` y `curl`
- **Composer** 2
- **MySQL 8**. Aquí se usa en Docker, pero XAMPP también sirve.
- **Docker** (opcional), para MySQL y phpMyAdmin

## Instalación en una máquina nueva

### 1. Clonar el repositorio

```bash
git clone -b migracion-mvc git@github.com:jheysson0714/fluxario.git
cd fluxario
```

### 2. Instalar las dependencias

```bash
composer install
```

Este comando crea la carpeta `vendor/` y, si no existe, copia `.env.example` como `.env`.

### 3. Levantar MySQL y phpMyAdmin con Docker

Cambia `TU_CLAVE` por la contraseña que quieras para MySQL:

```bash
docker run -d --name mysql -e MYSQL_ROOT_PASSWORD=TU_CLAVE -p 3306:3306 mysql:latest
docker run -d --name phpmyadmin --link mysql:db -p 8080:80 phpmyadmin
```

phpMyAdmin queda en http://localhost:8080 (servidor `db`, usuario `root`).

### 4. Crear la base de datos

> ⚠️ `FINAL.sql` empieza con `DROP DATABASE IF EXISTS fluxario`: **borra** la base existente.

```bash
docker exec -i mysql mysql -uroot -pTU_CLAVE < BD-fluxario/FINAL.sql
```

El script crea las tablas, los procedimientos y los triggers que actualizan el stock en ventas, compras y anulaciones.

### 5. Configurar el archivo `.env`

Abre `.env` y completa:

| Variable | Qué poner |
|---|---|
| `DB_PASS` | La contraseña de MySQL del paso 3 |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` | Las credenciales de Google Cloud (ver abajo). Si las dejas vacías, el botón de Google muestra "aún no está configurado". |

### 6. Iniciar el servidor

Desde la carpeta del proyecto:

```bash
composer serve
```

Abre http://localhost:8000.

### 7. Crear el primer Administrador

El registro crea usuarios con rol **Empleado**. Para convertir tu usuario en Administrador:

```bash
docker exec -i mysql mysql -uroot -pTU_CLAVE fluxario -e "UPDATE usuario SET rol='Administrador' WHERE correo='tu@correo.com';"
```

## Inicio de sesión con Google

1. En [Google Cloud Console](https://console.cloud.google.com/), crea un **ID de cliente de OAuth** de tipo **Aplicación web**.
2. En **URI de redireccionamiento autorizados** agrega exactamente:
   `http://localhost:8000/app/controladores/GoogleControlador.php`
3. Copia el ID y el secreto en el `.env`.
4. Mientras la app esté en modo **Prueba**, agrega tu correo en **Usuarios de prueba**.

## Estructura

```
app/
  controladores/   Reciben los formularios y redirigen (MVC: C)
  modelos/         Consultas a la base de datos (MVC: M)
  vista/           Páginas PHP/HTML (MVC: V)
config/
  entorno.php      Carga Composer y el .env
  conexion.php     Conexión PDO a MySQL
  auth.php         Sesión y permisos por rol
  google.php       Configuración de Google OAuth (lee el .env)
BD-fluxario/
  FINAL.sql        Esquema completo: tablas, procedimientos y triggers
```

## Seguridad

- **Nunca subas el archivo `.env`.** Ya está en `.gitignore`.
- Si alguna clave llegó a subirse a GitHub, **cámbiala**: borrarla en un commit nuevo no la quita del historial.
