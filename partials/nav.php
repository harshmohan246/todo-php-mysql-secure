
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">To-Do</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><span class="navbar-text me-3"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm me-2" href="login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
