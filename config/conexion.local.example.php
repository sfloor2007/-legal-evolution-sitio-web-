<?php
// config/conexion.php
date_default_timezone_set('America/Guayaquil');

define('DB_HOST', 'localhost');
define('DB_NAME', 'legal_evolution');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');

// Configuración SMTP autenticada (reemplazar por PHPMailer/SMTP real de LEGAL EVOLUTION)
define('MAIL_FROM', 'info@legal-evolution.com');
define('MAIL_FROM_NAME', 'LEGAL EVOLUTION S.A.');
define('MAIL_NOTIFY_TO', 'info@legal-evolution.com');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
