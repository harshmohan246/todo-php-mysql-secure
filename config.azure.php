<?php
// Azure App Service Configuration
// This file uses environment variables for secure credential management

// Database credentials from Azure App Service Configuration
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'todo_app';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_CHARSET = 'utf8mb4';

// For Azure Database for MySQL, connection string format:
// DB_HOST should be: <servername>.mysql.database.azure.com
// DB_USER should be: <username>@<servername> (for older servers) or just <username> (for flexible servers)

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

// SSL/TLS for Azure MySQL (recommended for production)
$sslEnabled = getenv('DB_SSL_ENABLED') === 'true';
if ($sslEnabled) {
  // Azure Database for MySQL requires SSL
  $options[PDO::MYSQL_ATTR_SSL_CA] = true;
  $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false; // Set to true in production with proper CA cert
}

try {
  $pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET",
    $DB_USER,
    $DB_PASS,
    $options
  );
} catch (PDOException $e) {
  // Log the real error to Azure Application Insights or log stream
  error_log('DB connection failed: ' . $e->getMessage());
  http_response_code(500);
  die('Internal server error - Unable to connect to database');
}

// Session hardening
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => $secure, // Always true on Azure App Service (HTTPS enforced)
  'httponly' => true,
  'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) session_start();

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm/bootstrap@5.3.3; script-src 'self' https://cdn.jsdelivr.net https://cdn.jsdelivr.net/npm/bootstrap@5.3.3; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'none';");

// Azure-specific logging
if (getenv('WEBSITE_INSTANCE_ID')) {
  // Running on Azure App Service
  ini_set('error_log', '/home/LogFiles/php_errors.log');
  ini_set('display_errors', '0');
  ini_set('log_errors', '1');
}
?>
