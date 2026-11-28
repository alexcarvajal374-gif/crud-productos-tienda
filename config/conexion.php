 <?php

$host = '127.0.0.1';
$db   = 'tienda_crud';
$user = 'root';
$pass = ''; // Cambia esto en tu entorno si usas contraseña; no subas claves reales al repo
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Error de conexión con la base de datos.');
}

