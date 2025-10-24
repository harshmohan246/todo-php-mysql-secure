
<?php require __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/partials/head.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>

<div class="container container-narrow my-5">
  <div class="card card-shadow">
    <div class="card-body">
      <h1 class="h4 mb-4">Create an account</h1>
      <?php
      $error = '';
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        // Password policy: >=8 chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

        if (!$email) {
          $error = 'Valid email is required.';
        } elseif (!preg_match($pattern, $password)) {
          $error = 'Password must be at least 8 characters and include at least one uppercase letter, one lowercase letter, one number, and one special character.';
        } else {
          // Check if user already exists
          $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
          $stmt->execute([$email]);
          if ($stmt->fetch()) {
            $error = 'Email already registered.';
          } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
            $stmt->execute([$email, $hash]);
            header('Location: login.php?registered=1');
            exit;
          }
        }
      }
      if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input
            type="email"
            class="form-control"
            name="email"
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
            required
          >
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input
            type="password"
            class="form-control"
            name="password"
            required
            minlength="8"
            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
            title="Min 8 chars, include at least 1 uppercase, 1 lowercase, 1 number, and 1 special character (@$!%*?&)."
          >
          <div class="form-text">
            Min 8 chars, include at least 1 uppercase, 1 lowercase, 1 number, and 1 special character (@$!%*?&).
          </div>
        </div>
        <button class="btn btn-primary">Register</button>
        <a href="login.php" class="btn btn-link">Have an account? Login</a>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/foot.php'; ?>
