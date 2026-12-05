<?php
/*
 * entorno.php
 * Carga las librerías de Composer y las variables del archivo .env.
 * Lo usan conexion.php y google.php; gracias a require_once solo se ejecuta una vez por petición.
 */

// Ruta del autoload que genera Composer (carpeta vendor/, creada con "composer install")
$autoload = __DIR__ . '/../vendor/autoload.php';

// Si no existe vendor/, falta ejecutar "composer install" en esta máquina
if (!file_exists($autoload)) {
    // Detiene la app con un mensaje claro en lugar de un error de PHP difícil de entender
    die('Faltan las dependencias. Ejecuta "composer install" en la carpeta del proyecto.');
}

// Carga automáticamente las clases de las librerías instaladas con Composer (por ejemplo, Dotenv)
require_once $autoload;

// Prepara el lector del archivo .env ubicado en la raíz del proyecto (una carpeta arriba de config/)
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

// Lee el .env si existe; safeLoad() no lanza error si falta, así podemos dar un mensaje propio
$dotenv->safeLoad();

// Si no hay .env, la app no sabe cómo conectarse a la base de datos
if (!file_exists(dirname(__DIR__) . '/.env')) {
    // Explica cómo crearlo a partir de la plantilla
    die('Falta el archivo .env. Copia ".env.example" como ".env" y completa tus datos.');
}

// Exige que estas variables existan en el .env (pueden estar vacías, por ejemplo DB_PASS en XAMPP)
$dotenv->required(['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_CHARSET']);
