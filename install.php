<?php
require_once __DIR__ . '/config.php';

$count = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($count > 0) {
    exit('Администратор уже создан. Удалите install.php.');
}

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = db()->prepare('INSERT INTO users (login, password_hash) VALUES (?, ?)');
$stmt->execute(['admin', $hash]);

echo 'Готово. Логин: admin, пароль: admin123.<br>Обязательно удалите install.php!';
