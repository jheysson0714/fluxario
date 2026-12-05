<?php
// Carga Composer y las variables del archivo .env (DB_HOST, DB_PASS, etc.)
require_once __DIR__ . '/entorno.php';

// Lee los datos de conexión desde el .env; así no quedan escritos en el código que se sube a GitHub
$host    = $_ENV['DB_HOST'];      // Servidor de MySQL (127.0.0.1 para Docker)
$port    = $_ENV['DB_PORT'];      // Puerto de MySQL
$db      = $_ENV['DB_NAME'];      // Nombre de la base de datos
$user    = $_ENV['DB_USER'];      // Usuario de MySQL
$pass    = $_ENV['DB_PASS'];      // Contraseña de MySQL
$charset = $_ENV['DB_CHARSET'];   // Juego de caracteres (utf8mb4)

// Arma la cadena de conexión (DSN) que necesita PDO (PHP Data Objects)
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

// Opciones de PDO
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones cuando una consulta falla
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve filas como arreglos con nombres de columna
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa consultas preparadas reales de MySQL
];

try {
    // Abre la conexión; $pdo queda disponible para los modelos
    $pdo = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOException $e) {
    // Si no se puede conectar, detiene la app mostrando el motivo
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
