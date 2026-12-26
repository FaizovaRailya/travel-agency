<?php
require_once dirname(__DIR__) . '/functions.php';
if (is_admin()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM users WHERE login = ? LIMIT 1');
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $user['id'], 'login' => $user['login']];
        redirect('dashboard.php');
    }
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Вход в админку</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="admin-login">
        <h1>Вход в админ-панель</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="booking-form">
            <?= csrf_field() ?>
            <label>Логин <input type="text" name="login" required autofocus></label>
            <label>Пароль <input type="password" name="password" required></label>
            <button type="submit" class="button_orage">Войти</button>
        </form>
    </div>
</body>

</html>