<?php
$host = 'localhost';
$db   = 'gestion_comercial';
$user = 'root';
$pass = ''; // En XAMPP normalmente root no tiene contraseña. Ajustar si corresponde.
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('No se pudo conectar con MySQL. Revisa config/database.php y que MySQL esté iniciado. Detalle: ' . htmlspecialchars($e->getMessage()));
}
