<?php
$host    = '127.0.0.1';
$port    = '3306';
$db      = 'fluxario';
$user    = 'root';
$pass    = 'Jisson12';          // En XAMPP suele ser vacío ''. Si usas Docker/clave, escríbela aquí.
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
