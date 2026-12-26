<?php
require_once __DIR__ . '/functions.php';

$q       = trim($_GET['q'] ?? '');
$country = trim($_GET['country'] ?? '');
$sort    = $_GET['sort'] ?? 'new';

$where  = ['is_active = 1'];
$params = [];
if ($q !== '') {
    $where[]        = '(title LIKE :q OR short_description LIKE :q)';
    $params[':q']   = '%' . $q . '%';
}
if ($country !== '') {
    $where[]              = 'country = :country';
    $params[':country']   = $country;
}

$order = match ($sort) {
    'price_asc'  => 'price ASC',
    'price_desc' => 'price DESC',
    default      => 'id DESC',
};

$sql  = 'SELECT * FROM tours WHERE ' . implode(' AND ', $where) . ' ORDER BY ' . $order;
$stmt = db()->prepare($sql);
$stmt->execute($params);
$tours = $stmt->fetchAll();

$countries = db()->query('SELECT DISTINCT country FROM tours WHERE is_active = 1 ORDER BY country')->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Все туры — Travel Agency</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="page-header">
        <a href="index.php" class="logo-link">← На главную</a>
        <h1 class="page-title">Все туры</h1>
    </header>

    <main class="container">
        <form class="filters" method="get">
            <input type="text" name="q" placeholder="Поиск по названию" value="<?= e($q) ?>">
            <select name="country">
                <option value="">Все страны</option>
                <?php foreach ($countries as $c): ?>
                    <option value="<?= e($c) ?>" <?= $c === $country ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="sort">
                <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Сначала новые</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option>
            </select>
            <button type="submit">Применить</button>
        </form>

        <div class="tours-grid">
            <?php if (!$tours): ?>
                <p class="empty">Ничего не найдено.</p>
            <?php endif; ?>
            <?php foreach ($tours as $t): ?>
                <article class="tour-card">
                    <div class="tour-card__img" style="background-image:url('<?= e($t['image']) ?>')"></div>
                    <div class="tour-card__body">
                        <span class="tour-card__country"><?= e($t['country']) ?></span>
                        <h3 class="tour-card__title"><?= e($t['title']) ?></h3>
                        <p class="tour-card__desc"><?= e($t['short_description']) ?></p>
                        <div class="tour-card__footer">
                            <span class="tour-card__price"><?= format_price((float)$t['price']) ?></span>
                            <a class="tour-card__link" href="tour.php?slug=<?= urlencode($t['slug']) ?>">Подробнее →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
</body>

</html>