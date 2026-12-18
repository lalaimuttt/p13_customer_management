
<?php
session_start();
require __DIR__ . '/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT id, username, password_hash, full_name, role
         FROM users
         WHERE username = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | Customer Management</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-bg">
<main class="auth-card">
    <div class="brand-mark">CM</div>
    <h1>Customer Management</h1>
    <p class="muted">Masuk ke sistem pengelolaan pelanggan</p>

    <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input name="username" required autocomplete="off">

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn primary full">Masuk</button>
    </form>

    <div class="hint">
        <strong>Akun praktikum</strong><br>
        admin / admin123<br>
        staff / staff123
    </div>
</main>
</body>
</html>
