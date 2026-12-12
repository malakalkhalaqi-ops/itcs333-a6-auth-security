<?php
declare(strict_types=1);
require __DIR__ . '/../src/csrf.php';
require __DIR__ . '/../src/users.php';
start_secure_session();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $user = $username !== '' ? user_find($username) : null;
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: dashboard.php', true, 302);
        exit;
    }
    http_response_code(401);
    $error = 'Invalid username or password.';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title></head>
<body>
<h1>Login</h1>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="login.php">
  <?= csrf_field() ?>
  <label>Username <input name="username" required></label><br>
  <label>Password <input type="password" name="password" required></label><br>
  <button type="submit">Login</button>
</form>
<p><a href="register.php">Register</a></p>
</body></html>