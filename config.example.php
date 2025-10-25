<?php
/**
 * Configuration Example File
 * 
 * Copy this file to config.php and update the settings for your environment
 * This example shows SQLite configuration for easy deployment
 */

// Error reporting (set to '0' in production)
error_reporting(E_ALL);
ini_set('display_errors', '1'); // Change to '0' in production
ini_set('log_errors', '1');

// Database Configuration
// For SQLite (recommended for simple deployments)
$DB_PATH = getenv('DB_PATH') ?: __DIR__ . '/data/todo_app.db';

// For MySQL (uncomment and configure if using MySQL)
// define('DB_HOST', 'your-mysql-host');
// define('DB_NAME', 'your-database-name');
// define('DB_USER', 'your-username');
// define('DB_PASS', 'your-password');

// Ensure data directory exists (for SQLite)
$dataDir = dirname($DB_PATH);
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0777, true);
    @chmod($dataDir, 0777);
}

// PDO options
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

// Database connection
try {
  // SQLite connection
  $pdo = new PDO("sqlite:$DB_PATH", null, null, $options);
  
  // For MySQL, use this instead:
  // $pdo = new PDO(
  //   "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
  //   DB_USER,
  //   DB_PASS,
  //   $options
  // );
  
  // Initialize database schema
  $pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  )");
  
  $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(255) NOT NULL,
    is_done INTEGER NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  )");
  
} catch (PDOException $e) {
  error_log('DB connection failed: ' . $e->getMessage());
  http_response_code(500);
  echo '<!DOCTYPE html><html><body><h1>Database Error</h1><p>Unable to connect to database.</p></body></html>';
  exit;
}

// Session configuration
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => $secure,
  'httponly' => true,
  'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) session_start();

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; font-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; connect-src 'none'; object-src 'none'; base-uri 'self'; frame-ancestors 'none';");
?>
