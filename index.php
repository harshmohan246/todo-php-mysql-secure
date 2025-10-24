
<?php require __DIR__ . '/config.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

// Fetch tasks for user
$stmt = $pdo->prepare('SELECT id, title, is_done, created_at FROM tasks WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();
?>
<?php include __DIR__ . '/partials/head.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>

<div class="container container-narrow my-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h4 m-0">My Tasks</h1>
    <form class="d-flex" method="post" action="actions/add_task.php">
      <?php require_once __DIR__ . '/csrf.php'; csrf_field(); ?>
      <input type="text" name="title" class="form-control me-2" placeholder="New task..." required maxlength="255">
      <button class="btn btn-primary">Add</button>
    </form>
  </div>

  <div class="card card-shadow">
    <ul class="list-group list-group-flush">
      <?php if(!$tasks): ?>
        <li class="list-group-item py-4 text-center text-muted">No tasks yet — add one above.</li>
      <?php endif; ?>
      <?php foreach($tasks as $t): ?>
        <li class="list-group-item d-flex align-items-center justify-content-between">
          <div class="form-check d-flex align-items-center">
            <form method="post" action="actions/toggle_task.php" class="me-3">
              <?php require_once __DIR__ . '/csrf.php'; csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$t['id']; ?>">
              <input class="form-check-input" type="checkbox" onchange="this.form.submit()"
                     <?php echo $t['is_done'] ? 'checked' : ''; ?>>
            </form>
            <label class="form-check-label <?php echo $t['is_done'] ? 'strike' : ''; ?>">
              <?php echo htmlspecialchars($t['title']); ?>
            </label>
          </div>
          <div>
            <form method="post" action="actions/delete_task.php" onsubmit="return confirm('Delete this task?')" class="d-inline">
              <?php require_once __DIR__ . '/csrf.php'; csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$t['id']; ?>">
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<?php include __DIR__ . '/partials/foot.php'; ?>
