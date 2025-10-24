
<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../csrf.php';
if(!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
header('Location: ../index.php');
