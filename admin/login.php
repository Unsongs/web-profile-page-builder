<?php
require __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . base_url('/admin/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, name, password, status FROM wp_users
         WHERE username = ? OR email = ? LIMIT 1'
    );
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && (int)$user['status'] === 1 && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']   = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];

        $pdo->prepare('UPDATE wp_users SET last_login = NOW() WHERE id = ?')
            ->execute([$user['id']]);

        header('Location: ' . base_url('/admin/index.php'));
        exit;
    }

    $error = 'Username/email atau password salah, atau akun nonaktif.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: sans-serif; background:#ecf0f5; display:flex;
               justify-content:center; align-items:center; height:100vh; margin:0; }
        form { background:#fff; padding:32px; width:320px; border-radius:6px;
               box-shadow:0 2px 8px rgba(0,0,0,.1); }
        input { width:100%; padding:10px; margin:6px 0 14px; box-sizing:border-box; }
        button { width:100%; padding:10px; background:#3c8dbc; color:#fff; border:0; cursor:pointer; }
        .error { color:#c0392b; margin-bottom:12px; font-size:14px; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Login Admin</h2>
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <label>Username atau email</label>
        <input type="text" name="login" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>