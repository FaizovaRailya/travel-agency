<?php
require_once __DIR__ . '/functions.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name   = trim($_POST['name'] ?? '');
    $text   = trim($_POST['text'] ?? '');
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $tourId = (int)($_POST['tour_id'] ?? 0) ?: null;

    if (mb_strlen($name) < 2)   $errors[] = 'Укажите имя.';
    if (mb_strlen($text) < 10)  $errors[] = 'Отзыв слишком короткий (минимум 10 символов).';

    if (!$errors) {
        db()->prepare(
            'INSERT INTO reviews (name, rating, text, tour_id, is_approved)
             VALUES (?, ?, ?, ?, 0)'
        )->execute([$name, $rating, $text, $tourId]);
        $success = true;
    }
}

$reviews = db()->query(
    'SELECT r.*, t.title AS tour_title
       FROM reviews r
       LEFT JOIN tours t ON t.id = r.tour_id
      WHERE r.is_approved = 1
      ORDER BY r.created_at DESC'
)->fetchAll();

$tours = db()->query('SELECT id, title FROM tours WHERE is_active = 1 ORDER BY title')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы — Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="page-header">
        <a href="index.php" class="logo-link">← На главную</a>
        <h1 class="page-title">Отзывы путешественников</h1>
    </header>

    <main class="container">
        <section class="reviews-list">
            <?php foreach ($reviews as $r): ?>
                <article class="review">
                    <div class="review__head">
                        <strong><?= e($r['name']) ?></strong>
                        <span class="review__stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) ?></span>
                    </div>
                    <?php if ($r['tour_title']): ?>
                        <div class="review__tour">Тур: <?= e($r['tour_title']) ?></div>
                    <?php endif; ?>
                    <p><?= nl2br(e($r['text'])) ?></p>
                    <small class="review__date"><?= date('d.m.Y', strtotime($r['created_at'])) ?></small>
                </article>
            <?php endforeach; ?>
            <?php if (!$reviews): ?><p class="empty">Пока нет отзывов — станьте первым!</p><?php endif; ?>
        </section>

        <section class="review-form-wrap">
            <h2 class="section-title">Оставить отзыв</h2>
            <?php if ($success): ?>
                <div class="alert alert-success">Спасибо! Отзыв появится после модерации.</div>
            <?php endif; ?>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-error"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form class="booking-form" method="post">
                <?= csrf_field() ?>
                <label>Ваше имя <input type="text" name="name" required></label>
                <label>Тур
                    <select name="tour_id">
                        <option value="">— не указан —</option>
                        <?php foreach ($tours as $t): ?>
                            <option value="<?= (int)$t['id'] ?>"><?= e($t['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Оценка
                    <select name="rating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>"><?= $i ?> ★</option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label>Текст отзыва <textarea name="text" rows="5" required minlength="10"></textarea></label>
                <button type="submit" class="button_orage">Отправить</button>
            </form>
        </section>
    </main>
</body>

</html>