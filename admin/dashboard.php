<?php
require_once __DIR__ . '/auth.php';

$tab = $_GET['tab'] ?? 'bookings';

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        db()->prepare('UPDATE bookings SET status = ? WHERE id = ?')
            ->execute([$_POST['status'], (int)$_POST['id']]);
    }
    if ($action === 'review') {
        db()->prepare('UPDATE reviews SET is_approved = ? WHERE id = ?')
            ->execute([(int)$_POST['approve'], (int)$_POST['id']]);
    }
    if ($action === 'review_delete') {
        db()->prepare('DELETE FROM reviews WHERE id = ?')->execute([(int)$_POST['id']]);
    }
    if ($action === 'tour_delete') {
        db()->prepare('DELETE FROM tours WHERE id = ?')->execute([(int)$_POST['id']]);
    }
    if ($action === 'tour_toggle') {
        db()->prepare('UPDATE tours SET is_active = 1 - is_active WHERE id = ?')
            ->execute([(int)$_POST['id']]);
    }
    if ($action === 'tour_save') {
        $data = [
            trim($_POST['slug']),
            trim($_POST['title']),
            trim($_POST['country']),
            trim($_POST['city']),
            trim($_POST['short_description']),
            trim($_POST['description']),
            (float)$_POST['price'],
            (int)$_POST['duration_days'],
            trim($_POST['image']),
        ];
        if (!empty($_POST['id'])) {
            $data[] = (int)$_POST['id'];
            db()->prepare('UPDATE tours SET slug=?, title=?, country=?, city=?, short_description=?, description=?, price=?, duration_days=?, image=? WHERE id=?')->execute($data);
        } else {
            db()->prepare('INSERT INTO tours (slug, title, country, city, short_description, description, price, duration_days, image) VALUES (?,?,?,?,?,?,?,?,?)')->execute($data);
        }
    }
    redirect('dashboard.php?tab=' . urlencode($tab));
}

$bookings = db()->query(
    'SELECT b.*, t.title AS tour_title, td.start_date
       FROM bookings b
       LEFT JOIN tours t ON t.id = b.tour_id
       LEFT JOIN tour_dates td ON td.id = b.tour_date_id
      ORDER BY b.created_at DESC LIMIT 200'
)->fetchAll();

$tours   = db()->query('SELECT * FROM tours ORDER BY id DESC')->fetchAll();
$reviews = db()->query(
    'SELECT r.*, t.title AS tour_title FROM reviews r
       LEFT JOIN tours t ON t.id = r.tour_id ORDER BY r.is_approved, r.created_at DESC'
)->fetchAll();

$editTour = null;
if (!empty($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM tours WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editTour = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <header class="page-header">
        <h1 class="page-title">Админ-панель</h1>
        <div>
            <?= e($_SESSION['admin']['login']) ?> |
            <a href="logout.php">Выйти</a>
        </div>
    </header>

    <nav class="admin-tabs">
        <a href="?tab=bookings" class="<?= $tab === 'bookings' ? 'active' : '' ?>">Заявки/брони (<?= count($bookings) ?>)</a>
        <a href="?tab=tours" class="<?= $tab === 'tours' ? 'active' : '' ?>">Туры (<?= count($tours) ?>)</a>
        <a href="?tab=reviews" class="<?= $tab === 'reviews' ? 'active' : '' ?>">Отзывы (<?= count($reviews) ?>)</a>
    </nav>

    <main class="container">

        <?php if ($tab === 'bookings'): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Дата</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Тур</th>
                        <th>Чел.</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= (int)$b['id'] ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($b['created_at'])) ?></td>
                            <td><?= e($b['name']) ?></td>
                            <td><?= e($b['phone']) ?></td>
                            <td><?= $b['tour_title'] ? e($b['tour_title']) : '<em>заявка</em>' ?></td>
                            <td><?= (int)$b['people'] ?></td>
                            <td><span class="badge badge-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
                            <td>
                                <form method="post" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <?php foreach (['new', 'confirmed', 'cancelled'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php elseif ($tab === 'tours'): ?>
            <h2 class="section-title"><?= $editTour ? 'Редактировать тур' : 'Добавить тур' ?></h2>
            <form method="post" class="booking-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="tour_save">
                <input type="hidden" name="id" value="<?= $editTour ? (int)$editTour['id'] : '' ?>">
                <label>Slug <input name="slug" required value="<?= e($editTour['slug'] ?? '') ?>"></label>
                <label>Название <input name="title" required value="<?= e($editTour['title'] ?? '') ?>"></label>
                <label>Страна <input name="country" required value="<?= e($editTour['country'] ?? '') ?>"></label>
                <label>Город <input name="city" value="<?= e($editTour['city'] ?? '') ?>"></label>
                <label>Краткое описание <textarea name="short_description" rows="2"><?= e($editTour['short_description'] ?? '') ?></textarea></label>
                <label>Описание <textarea name="description" rows="4"><?= e($editTour['description'] ?? '') ?></textarea></label>
                <label>Цена <input type="number" step="0.01" name="price" required value="<?= e($editTour['price'] ?? 0) ?>"></label>
                <label>Дней <input type="number" name="duration_days" required value="<?= e($editTour['duration_days'] ?? 1) ?>"></label>
                <label>Картинка (путь) <input name="image" value="<?= e($editTour['image'] ?? 'image/img1.png') ?>"></label>
                <button class="button_orage" type="submit">Сохранить</button>
                <?php if ($editTour): ?><a href="?tab=tours">Отмена</a><?php endif; ?>
            </form>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Тур</th>
                        <th>Цена</th>
                        <th>Активен</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tours as $t): ?>
                        <tr>
                            <td><?= (int)$t['id'] ?></td>
                            <td><?= e($t['title']) ?></td>
                            <td><?= format_price((float)$t['price']) ?></td>
                            <td><?= $t['is_active'] ? 'Да' : 'Нет' ?></td>
                            <td class="actions">
                                <a href="?tab=tours&edit=<?= (int)$t['id'] ?>">Ред.</a>
                                <form method="post" style="display:inline"><?= csrf_field() ?>
                                    <input type="hidden" name="action" value="tour_toggle">
                                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                    <button type="submit"><?= $t['is_active'] ? 'Скрыть' : 'Показать' ?></button>
                                </form>
                                <form method="post" style="display:inline" onsubmit="return confirm('Удалить?')"><?= csrf_field() ?>
                                    <input type="hidden" name="action" value="tour_delete">
                                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                    <button type="submit" class="danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Имя</th>
                        <th>Оценка</th>
                        <th>Тур</th>
                        <th>Текст</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $r): ?>
                        <tr>
                            <td><?= (int)$r['id'] ?></td>
                            <td><?= e($r['name']) ?></td>
                            <td><?= str_repeat('★', (int)$r['rating']) ?></td>
                            <td><?= e($r['tour_title'] ?? '—') ?></td>
                            <td><?= nl2br(e(mb_substr($r['text'], 0, 120))) ?></td>
                            <td><?= $r['is_approved'] ? 'Опубликован' : 'На модерации' ?></td>
                            <td class="actions">
                                <form method="post" style="display:inline"><?= csrf_field() ?>
                                    <input type="hidden" name="action" value="review">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <input type="hidden" name="approve" value="<?= $r['is_approved'] ? 0 : 1 ?>">
                                    <button type="submit"><?= $r['is_approved'] ? 'Снять' : 'Одобрить' ?></button>
                                </form>
                                <form method="post" style="display:inline" onsubmit="return confirm('Удалить?')"><?= csrf_field() ?>
                                    <input type="hidden" name="action" value="review_delete">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <button type="submit" class="danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>

</html>