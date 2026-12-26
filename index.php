<?php
require_once __DIR__ . '/functions.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'request') {
    csrf_check();
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (mb_strlen($name) < 2) {
        $errors[] = 'Укажите имя.';
    }
    if (strlen(phone_digits($phone)) < 10) {
        $errors[] = 'Введите корректный телефон.';
    }
    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO bookings (name, phone, comment) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $phone, 'Заявка с главной страницы']);
        $success = true;
    }
}

$tour = db()->query(
    'SELECT * FROM tours WHERE is_active = 1 ORDER BY id LIMIT 1'
)->fetch();

$review = db()->query(
    'SELECT * FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 1'
)->fetch();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Agency</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
</head>

<body>
    <header class="header">
        <nav class="navigation">
            <img id="logo" src="image/turist.png" alt="logo">
            <div class="nav">
                <a href="tours.php">Все туры</a>
                <a href="reviews.php">Отзывы</a>
                <a href="#contacts">Контакты</a>
            </div>
            <svg class="burger" width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="30" height="3" fill="#D9D9D9" />
                <rect y="11" width="30" height="3" fill="#D9D9D9" />
                <rect y="22" width="30" height="3" fill="#D9D9D9" />
            </svg>
        </nav>
        <div class="head">
            <h1 id="1_4" class="heading">Открой новый мир</h1>
            <p class="heading_text">Незабываемые туры<br>по уголкам различных стран</p>
            <button class="button_orage" type="button" onclick="document.getElementById('contacts').scrollIntoView({behavior:'smooth'})">Оставить заявку</button>
        </div>
        <div class="group">
            <div class="messenger">
                <p class="messenger_text">Подписывайтесь в соцсетях</p>
                <div class="contact">
                    <button type="button"><img src="image/facebook.png" alt="Facebook"></button>
                    <button type="button"><img src="image/VK.png" alt="VK"></button>
                    <button type="button"><img src="image/Telegram.png" alt="Telegram"></button>
                    <button type="button"><img src="image/Twitter.png" alt="Twitter"></button>
                </div>
            </div>
            <div class="img">
                <?php foreach ([1, 2, 3] as $i): ?>
                    <div id="img<?= $i ?>" class="img_text">
                        <p><?= sprintf('%02d', $i) ?></p>
                        <div class="img_text_arrow">
                            <p><?= ['Альпийские<br>горы', 'Сказочная<br>Италия', 'Австралийская<br>пустыня'][$i - 1] ?></p>
                            <a href="tours.php"><svg width="30" height="15" viewBox="0 0 30 15" fill="none">
                                    <path d="M0 7.36401V8.36401H28.0713V7.36401V6.36401H0V7.36401ZM28.7784 8.07112C29.169 7.6806 29.169 7.04743 28.7784 6.65691L22.4145 0.292946C22.024 -0.0975785 21.3908 -0.0975785 21.0003 0.292946C20.6097 0.68347 20.6097 1.31664 21.0003 1.70716L26.6571 7.36401L21.0003 13.0209C20.6097 13.4114 20.6097 14.0446 21.0003 14.4351C21.3908 14.8256 22.024 14.8256 22.4145 14.4351L28.7784 8.07112Z" fill="white" />
                                </svg></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </header>
    <!-- ↓↓ ДУБЛИКАТ .img ДЛЯ МОБИЛЬНОЙ ВЕРСИИ (виден только на мобильных) ↓↓ -->
    <div class="img-mobile">
        <?php
        $mobileCards = [
            ['id' => 'img1-m', 'label' => 'Альпийские<br>горы',    'slug' => 'alpiyskie-gory'],
            ['id' => 'img2-m', 'label' => 'Сказочная<br>Италия',   'slug' => 'italia'],
            ['id' => 'img3-m', 'label' => 'Австралийская<br>пустыня', 'slug' => 'avstraliya'],
        ];
        foreach ($mobileCards as $i => $card):
        ?>
            <a href="tour.php?slug=<?= urlencode($card['slug']) ?>"
                id="<?= $card['id'] ?>"
                class="img_text"
                aria-label="Открыть тур: <?= strip_tags($card['label']) ?>">
                <p><?= sprintf('%02d', $i + 1) ?></p>
                <div class="img_text_arrow">
                    <p><?= $card['label'] ?></p>
                    <svg width="30" height="15" viewBox="0 0 30 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 7.36401V8.36401H28.0713V7.36401V6.36401H0V7.36401ZM28.7784 8.07112C29.169 7.6806 29.169 7.04743 28.7784 6.65691L22.4145 0.292946C22.024 -0.0975785 21.3908 -0.0975785 21.0003 0.292946C20.6097 0.68347 20.6097 1.31664 21.0003 1.70716L26.6571 7.36401L21.0003 13.0209C20.6097 13.4114 20.6097 14.0446 21.0003 14.4351C21.3908 14.8256 22.024 14.8256 22.4145 14.4351L28.7784 8.07112Z" fill="white" />
                    </svg>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <main class="main">
        <div class="main1_3">
            <?php if ($tour): ?>
                <div id="main_img1" class="main_img" style="background-image:url('<?= e($tour['image']) ?>')">
                    <p class="data"><?= e($tour['duration_days']) ?><br><span>дней</span></p>
                    <div class="main_img_arrow">
                        <p><?= e($tour['title']) ?></p>
                        <a href="tour.php?slug=<?= urlencode($tour['slug']) ?>">
                            <svg width="41" height="15" viewBox="0 0 41 15" fill="none">
                                <path d="M0 7.36401V8.36401H40V7.36401V6.36401H0V7.36401ZM40.7071 8.07112C41.0976 7.6806 41.0976 7.04743 40.7071 6.65691L34.3431 0.292946C33.9526 -0.0975785 33.3195 -0.0975785 32.9289 0.292946C32.5384 0.68347 32.5384 1.31664 32.9289 1.70716L38.5858 7.36401L32.9289 13.0209C32.5384 13.4114 32.5384 14.0446 32.9289 14.4351C33.3195 14.8256 33.9526 14.8256 34.3431 14.4351L40.7071 8.07112Z" fill="white" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="main_text">
                    <p class="main_h">Посмотрите все<br>направления туров</p>
                    <p class="main_p"><?= nl2br(e($tour['short_description'])) ?></p>
                    <a href="tours.php"><button class="button" type="button">Смотреть все</button></a>
                </div>
            <?php endif; ?>
        </div>

        <div class="zayavka" id="contacts">
            <div class="zayavka_text">
                <p class="main_h">Оставьте заявку<br>на бесплатную<br>консультацию</p>
                <p class="main_p">Мы перезвоним вам<br>в ближайшее время</p>
            </div>
            <form class="form" method="post" action="index.php#contacts">
                <?= csrf_field() ?>
                <input type="hidden" name="form" value="request">
                <?php if ($success): ?>
                    <div class="alert alert-success">Спасибо! Мы свяжемся с вами.</div>
                <?php endif; ?>
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert-error"><?= e($err) ?></div>
                <?php endforeach; ?>
                <input id="name" class="input" type="text" name="name" placeholder="Ваше имя" required
                    value="<?= e($_POST['name'] ?? '') ?>">
                <input type="tel" id="phone" name="phone" placeholder="+7 (___) ___-__-__" autocomplete="tel" required
                    value="<?= e($_POST['phone'] ?? '') ?>">
                <button type="submit">Отправить</button>
                <p>Нажимая кнопку, вы даете согласие<br>на <span>обработку персональных данных</span></p>
            </form>
        </div>

        <?php if ($review): ?>
            <div class="main1_3">
                <div class="main_text">
                    <p class="main_h">Отзывы наших<br>путешественников</p>
                    <p class="main_p">90% наших участников приходят по личной<br>рекомендации от друзей.</p>
                    <a href="reviews.php"><button class="button" type="button">Читать отзывы</button></a>
                </div>
                <div id="main_img3" class="main_img" style="background-image:url('image/otzyv.png')">
                    <p class="data">Отзыв<br><span><?= e($review['name']) ?></span></p>
                    <div class="main_img_arrow">
                        <p><?= nl2br(e(mb_substr($review['text'], 0, 60))) ?>…</p>
                        <a href="reviews.php"><svg width="41" height="15" viewBox="0 0 41 15" fill="none">
                                <path d="M0 7.36401V8.36401H40V7.36401V6.36401H0V7.36401ZM40.7071 8.07112C41.0976 7.6806 41.0976 7.04743 40.7071 6.65691L34.3431 0.292946C33.9526 -0.0975785 33.3195 -0.0975785 32.9289 0.292946C32.5384 0.68347 32.5384 1.31664 32.9289 1.70716L38.5858 7.36401L32.9289 13.0209C32.5384 13.4114 32.5384 14.0446 32.9289 14.4351C33.3195 14.8256 33.9526 14.8256 34.3431 14.4351L40.7071 8.07112Z" fill="white" />
                            </svg></a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <img src="image/turist_black.png" alt="logo">
        <a href="#">Политика<br>конфиденциальности</a>
        <a href="#">Соглашение на обработку<br>персональных данных</a>
        <div class="contact">
            <button type="button"><img src="image/Facebook_black.png" alt="Facebook"></button>
            <button type="button"><img src="image/VK_black.png" alt="VK"></button>
            <button type="button"><img src="image/Telegram_black.png" alt="Telegram"></button>
            <button type="button"><img src="image/Twitter_black.png" alt="Twitter"></button>
        </div>
    </footer>

    <script src="https://unpkg.com/imask"></script>
    <script>
        const el = document.getElementById('phone');
        if (el) IMask(el, {
            mask: '+{7} (000) 000-00-00'
        });
    </script>
</body>

</html>