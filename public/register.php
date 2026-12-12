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

    if ($username === '' || strlen($password) < 8) {
        http_response_code(400);
        $error = 'Username required and password must be at least 8 characters.';
    } elseif (user_find($username)) {
        http_response_code(409);
        $error = 'Username already taken.';
    } elseif (!user_create($username, $password)) {
        http_response_code(500);
        $error = 'Could not create user.';
    } else {
        header('Location: login.php', true, 302);
        exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register</title></head>
<body>
<h1>Register</h1>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="register.php">
  <?= csrf_field() ?>
  <label>Username <input name="username" required></label><br>
  <label>Password <input type="password" name="password" required minlength="8"></label><br>
  <button type="submit">Register</button>
</form>
<p><a href="login.php">Login</a></p>
</body></html>