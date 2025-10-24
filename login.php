
<?php require __DIR__ . '/config.php'; ?>
<?php if(isset($_SESSION['user_id'])) { header('Location: index.php'); exit; } ?>
<?php include __DIR__ . '/partials/head.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>

<div class="container container-narrow my-5">
  <div class="card card-shadow">
    <div class="card-body">
      <h1 class="h4 mb-4">Login</h1>
      <?php if(isset($_GET['registered'])): ?>
        <div class="alert alert-success">Registration successful. Please log in.</div>
      <?php endif; ?>

      <?php
      // Simple session-based rate limiting
      $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
      $_SESSION['last_login_attempt'] = $_SESSION['last_login_attempt'] ?? 0;
      $now = time();
      if ($_SESSION['login_attempts'] >= 5 && ($now - $_SESSION['last_login_attempt']) < 300) {
        die('<div class="container container-narrow my-5"><div class="alert alert-danger">Too many login attempts. Try again later.</div></div>');
      }

      $error = '';
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) { $error = 'Email and password are required.'; }
        else {
          $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
          $stmt->execute([$email]);
          $user = $stmt->fetch();
          if ($user && password_verify($password, $user['password_hash'])) {
            // Successful login
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $email;
            // reset attempts
            $_SESSION['login_attempts'] = 0;
            header('Location: index.php');
            exit;
          } else {
            $error = 'Invalid credentials.';
            $_SESSION['login_attempts']++;
            $_SESSION['last_login_attempt'] = $now;
          }
        }
      }
      if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <a class="btn btn-link" href="register.php">Create account</a>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/foot.php'; ?>
