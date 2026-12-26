<?php
require_once __DIR__ . '/functions.php';
csrf_check();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('tours.php');
}

$tourId  = (int)($_POST['tour_id'] ?? 0);
$dateId  = (int)($_POST['date_id'] ?? 0);
$people  = max(1, (int)($_POST['people'] ?? 1));
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$comment = trim($_POST['comment'] ?? '');
$slug    = $_POST['slug'] ?? '';

$fail = static function (string $msg) use ($slug) {
    flash('booking_error', $msg);
    redirect('tour.php?slug=' . urlencode($slug));
};

if (!$tourId || !$dateId)                       $fail('Некорректные данные.');
if (mb_strlen($name) < 2)                        $fail('Укажите имя.');
if (strlen(phone_digits($phone)) < 10)           $fail('Некорректный телефон.');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $fail('Некорректный email.');

$pdo = db();
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare(
        'SELECT seats_left FROM tour_dates WHERE id = ? AND tour_id = ? FOR UPDATE'
    );
    $stmt->execute([$dateId, $tourId]);
    $seatsLeft = $stmt->fetchColumn();

    if ($seatsLeft === false)              throw new RuntimeException('Дата не найдена.');
    if ((int)$seatsLeft < $people)          throw new RuntimeException('Недостаточно мест.');

    $pdo->prepare(
        'INSERT INTO bookings (tour_id, tour_date_id, name, phone, email, people, comment)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    )->execute([$tourId, $dateId, $name, $phone, $email ?: null, $people, $comment ?: null]);

    $pdo->prepare('UPDATE tour_dates SET seats_left = seats_left - ? WHERE id = ?')
        ->execute([$people, $dateId]);

    $pdo->commit();
} catch (Throwable $ex) {
    $pdo->rollBack();
    $fail($ex->getMessage());
}

flash('booking_success', 'Бронирование оформлено! Мы свяжемся с вами.');
redirect('tour.php?slug=' . urlencode($slug));
