<?php
date_default_timezone_set('America/Guayaquil');

define('SITE_URL', 'https://legal-evolution.com');
define('DB_HOST', 'localhost');
define('DB_NAME', 'legal_evolution');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');

// Credenciales SMTP autenticadas (completar con datos reales del servidor de correo)
define('SMTP_HOST', 'mail.legal-evolution.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'info@legal-evolution.com');
define('SMTP_PASS', 'CAMBIAR_CLAVE_SMTP');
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
