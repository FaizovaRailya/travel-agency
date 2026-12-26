<?php
require_once __DIR__ . '/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM tours WHERE slug = ? AND is_active = 1');
$stmt->execute([$slug]);
$tour = $stmt->fetch();

if (!$tour) {
    http_response_code(404);
    exit('Тур не найден');
}

$stmt = db()->prepare(
    'SELECT * FROM tour_dates
      WHERE tour_id = ? AND start_date >= CURDATE() AND seats_left > 0
      ORDER BY start_date'
);
$stmt->execute([$tour['id']]);
$dates = $stmt->fetchAll();

$success = flash('booking_success');
$error   = flash('booking_error');
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tour['title']) ?> — Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="page-header">
        <a href="tours.php" class="logo-link">← К турам</a>
        <h1 class="page-title"><?= e($tour['title']) ?></h1>
    </header>

    <main class="container tour-page">
        <div class="tour-hero" style="background-image:url('<?= e($tour['image']) ?>')"></div>

        <div class="tour-info">
            <p><strong>Страна:</strong> <?= e($tour['country']) ?><?= $tour['city'] ? ', ' . e($tour['city']) : '' ?></p>
            <p><strong>Длительность:</strong> <?= (int)$tour['duration_days'] ?> дн.</p>
            <p><strong>Стоимость:</strong> <?= format_price((float)$tour['price']) ?></p>
            <p><?= nl2br(e($tour['description'])) ?></p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <h2 class="section-title">Доступные даты</h2>

        <?php if (!$dates): ?>
            <p class="empty">Свободных дат пока нет — оставьте заявку, мы подберём вариант.</p>
        <?php else: ?>
            <form class="booking-form" method="post" action="booking.php">
                <?= csrf_field() ?>
                <input type="hidden" name="tour_id" value="<?= (int)$tour['id'] ?>">
                <input type="hidden" name="slug" value="<?= e($tour['slug']) ?>">

                <label>Дата
                    <select name="date_id" required>
                        <?php foreach ($dates as $d): ?>
                            <option value="<?= (int)$d['id'] ?>">
                                <?= date('d.m.Y', strtotime($d['start_date'])) ?> —
                                <?= date('d.m.Y', strtotime($d['end_date'])) ?>
                                (свободно: <?= (int)$d['seats_left'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Количество человек
                    <input type="number" name="people" value="1" min="1" max="10" required>
                </label>

                <label>Ваше имя
                    <input type="text" name="name" required minlength="2">
                </label>

                <label>Телефон
                    <input type="tel" name="phone" required placeholder="+7 (___) ___-__-__">
                </label>

                <label>Email (необязательно)
                    <input type="email" name="email">
                </label>

                <label>Комментарий
                    <textarea name="comment" rows="3"></textarea>
                </label>

                <button type="submit" class="button_orage">Забронировать</button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>