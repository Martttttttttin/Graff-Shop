<?php
// ============================================================
//  db/conexion.php  —  Conexión PDO a MySQL
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'estadomental_db');
define('DB_USER', 'root');       // ← cambia por tu usuario
define('DB_PASS', '');           // ← cambia por tu contraseña
define('DB_CHAR', 'utf8mb4');

function getConexion(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHAR;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}