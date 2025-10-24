<?php
// Azure App Service Configuration - SQLite Version
// Perfect for 1-month hosting without external dependencies

// Use SQLite database file
$DB_PATH = getenv('DB_PATH') ?: __DIR__ . '/data/todo_app.db';

// Ensure data directory exists
$dataDir = dirname($DB_PATH);
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO("sqlite:$DB_PATH", null, null, $options);
  
  // Initialize database schema if needed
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
  
  // Create demo user if not exists (password: demopass)
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
  $stmt->execute(['demo@example.com']);
  if ($stmt->fetchColumn() == 0) {
    $pdo->exec("INSERT INTO users (email, password_hash) VALUES ('demo@example.com', '\$2y\$10\$k2o9kq9Q1Gvz3o8ZtZbL.O6b6rCw3z2QHnXx6/5rZ2IhK3ZlYqLzO')");
    
    // Add demo task
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['demo@example.com']);
    $userId = $stmt->fetchColumn();
    
    $pdo->exec("INSERT INTO tasks (user_id, title, is_done) VALUES ($userId, 'Welcome to your Todo App on Azure!', 0)");
  }
  
} catch (PDOException $e) {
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
  'secure' => $secure,
  'httponly' => true,
  'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) session_start();

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; font-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none';");

// Azure-specific logging
if (getenv('WEBSITE_INSTANCE_ID')) {
  ini_set('error_log', '/home/LogFiles/php_errors.log');
  ini_set('display_errors', '0');
  ini_set('log_errors', '1');
}
?>
