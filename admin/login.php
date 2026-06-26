<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    if (hash_equals(ADMIN_PASSWORD, $password)) {
        session_regenerate_id(true);
        $_SESSION['dib_admin'] = true;
        redirect_to('index.php');
    }
    $error = 'Incorrect password.';
}
?>
<!doctype html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DiB Admin Login</title>
  <link rel="stylesheet" href="../assets/css/site.css?v=20260618-3">
</head>
<body>
  <main class="section">
    <div class="container content">
      <h1>DiB Admin</h1>
      <?php if (!empty($error)): ?><p class="notice"><?php echo e($error); ?></p><?php endif; ?>
      <form method="post">
        <label>Password <input type="password" name="password" required autofocus></label>
        <button class="button primary" type="submit">Log in</button>
      </form>
    </div>
  </main>
</body>
</html>
