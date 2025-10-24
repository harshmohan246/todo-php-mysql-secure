
<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../csrf.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();

$title = trim($_POST['title'] ?? '');
if($title !== '') {
  $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title) VALUES (?, ?)');
  $stmt->execute([$_SESSION['user_id'], $title]);
}
header('Location: ../index.php');
