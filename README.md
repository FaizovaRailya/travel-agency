# Travel Agency — онлайн-платформа туристического агентства

Учебный проект: полнофункциональная веб-платформа для планирования и бронирования путешествий.

Стек: **PHP 8+ · MySQL 8 / MariaDB 10 · чистый HTML/CSS/JS**.
Без фреймворков и Composer — чтобы было видно, как всё устроено «под капотом».

---

## Содержание

- [Возможности](#возможности)
- [Структура проекта](#структура-проекта)
- [Требования](#требования)
- [Установка (XAMPP)](#установка-xampp)
- [Установка (OpenServer)](#установка-openserver)
- [Установка (Linux / macOS)](#установка-linux--macos)
- [Первый запуск](#первый-запуск)
- [Учётные данные по умолчанию](#учётные-данные-по-умолчанию)
- [Роутинг](#роутинг)
- [Схема БД](#схема-бд)
- [Безопасность](#безопасность)
- [Настройка](#настройка)
- [Возможные ошибки](#возможные-ошибки)
- [Что можно добавить](#что-можно-добавить)
- [Лицензия](#лицензия)

---

## Возможности

### Клиентская часть

| Страница                         | Что делает                                                                                                                                |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| **Главная** (`index.php`)        | Динамический блок «Тур дня» и последний одобренный отзыв подтягиваются из БД. Форма заявки на консультацию с серверной валидацией и CSRF. |
| **Каталог туров** (`tours.php`)  | Список туров, поиск по названию/описанию, фильтр по стране, сортировка по цене и дате.                                                    |
| **Карточка тура** (`tour.php`)   | Описание, длительность, цена, календарь доступных дат с остатком мест, форма бронирования.                                                |
| **Бронирование** (`booking.php`) | Транзакционное оформление: проверка свободных мест (with `FOR UPDATE`), запись брони, декремент `seats_left`.                             |
| **Отзывы** (`reviews.php`)       | Список одобренных отзывов + форма нового отзыва с рейтингом (попадает на модерацию).                                                      |

### Админ-панель (`admin/`)

- **Логин** (`admin/index.php`) — bcrypt, `password_verify`, `session_regenerate_id`.
- **Заявки и брони** (`admin/dashboard.php?tab=bookings`) — таблица со статусами, смена статуса (`new` / `confirmed` / `cancelled`).
- **Туры** (`?tab=tours`) — CRUD: добавление, редактирование, скрытие/публикация, удаление.
- **Отзывы** (`?tab=reviews`) — модерация: одобрить / снять с публикации / удалить.

### Технические детали

- **PDO + prepared statements** — SQL-инъекции исключены.
- **CSRF-токены** на всех POST-формах.
- **Транзакции** для критичных операций (бронирование).
- **Экранирование вывода** через `e()` (обёртка над `htmlspecialchars`).
- **Пароли** — `password_hash()` (bcrypt), в открытом виде не хранятся.
- **Сессии** — `session_regenerate_id` при логине.
- **Адаптивная вёрстка** — оригинальный CSS + медиа-запросы до 480px.

---

## Структура проекта

```
travel-agency/
├── admin/
│   ├── auth.php            # Гард: пропускает только авторизованных
│   ├── dashboard.php       # Дашборд (табы: bookings / tours / reviews)
│   ├── index.php           # Логин в админку
│   └── logout.php          # Выход
├── image/                  # Картинки (mayak.png, turist.png, img1-3.png, ...)
├── sql/
│   └── schema.sql          # Схема БД + демо-данные
├── booking.php             # Обработчик бронирования (транзакция)
├── config.php              # Константы БД + PDO-хелпер db()
├── functions.php           # Утилиты: e(), csrf, flash, redirect, is_admin...
├── index.php               # Главная
├── install.php             # Одноразовый скрипт — создаёт админа
├── reviews.php             # Список + форма отзыва
├── tour.php                # Карточка тура + бронь
├── tours.php               # Каталог с фильтрами
├── style.css               # Все стили (включая дополнения для новых страниц)
├── README.md
└── .htaccess               # (опционально) запрет доступа к config.php, sql/
```

---

## Требования

- **PHP 8.0+** с расширениями `pdo`, `pdo_mysql`, `mbstring`
- **MySQL 5.7+ / MariaDB 10.3+**
- **Apache / Nginx** (или встроенный PHP-сервер)
- **Браузер** — Chrome / Firefox / Safari (последние версии)

Проверить версии можно так:

```bash
php -v
mysql --version
```

Расширения:

```bash
php -m | grep -i pdo
php -m | grep -i mbstring
```

Если нет — включите в `php.ini` строки:

```ini
extension=pdo_mysql
extension=mbstring
```

---

## Установка (XAMPP)

### 1. Клонируйте / скопируйте проект

```
C:\xampp\htdocs\travel-agency\
```

### 2. Запустите сервисы

XAMPP Control Panel → **Start** напротив **Apache** и **MySQL**.

### 3. Создайте БД и импортируйте схему

**Через phpMyAdmin (проще):**

1. Откройте `http://localhost/phpmyadmin`.
2. Войдите (`root` / пусто).
3. **Не выбирайте** БД в левом меню.
4. Вкладка **Импорт** → выберите `sql/schema.sql` → **Вперёд**.

**Через CLI:**

```cmd
cd C:\xampp\mysql\bin
mysql -u root -p < C:\xampp\htdocs\travel-agency\sql\schema.sql
```

На запрос пароля — просто Enter (по умолчанию в XAMPP пусто).

Проверка:

```cmd
mysql -u root -p -e "SHOW DATABASES LIKE 'travel_agency';"
mysql -u root -p travel_agency -e "SHOW TABLES;"
```

### 4. Настройте `config.php`

```php
const DB_HOST = 'localhost';
const DB_NAME = 'travel_agency';
const DB_USER = 'root';
const DB_PASS = '';
```

### 5. Создайте администратора

Откройте в браузере:

```
http://localhost/travel-agency/install.php
```

Увидите: **«Готово. Логин: admin, пароль: admin123.»**

### 6. Удалите `install.php`

```cmd
del C:\xampp\htdocs\travel-agency\install.php
```

⚠️ **Обязательно!** Иначе любой сможет пересоздать админа после сброса БД.

### 7. Откройте сайт

```
http://localhost/travel-agency/
http://localhost/travel-agency/admin/index.php
```

---

## Установка (OpenServer)

1. Скопируйте проект в `C:\OpenServer\domains\travel-agency\`.
2. Через трей: **OpenServer → Настройки → Домены** — при необходимости добавьте домен.
3. Запустите сервер (зелёный флажок).
4. Импортируйте `sql/schema.sql` через phpMyAdmin (`http://127.0.0.1/phpmyadmin`) или CLI:

```cmd
cd C:\OpenServer\modules\database\MySQL-8.0\bin
mysql -u root -p < C:\OpenServer\domains\travel-agency\sql\schema.sql
```

5. Настройте `config.php` (пароль root в OpenServer часто `root`, уточните в настройках).
6. Откройте `http://travel-agency/install.php`, затем удалите `install.php`.
7. Готово: `http://travel-agency/`.

---

## Установка (Linux / macOS)

### 1. Скопируйте проект

```bash
sudo cp -r travel-agency /var/www/html/
sudo chown -R www-data:www-data /var/www/html/travel-agency
```

### 2. Импортируйте БД

```bash
mysql -u root -p < /var/www/html/travel-agency/sql/schema.sql
```

### 3. Настройте `config.php`

```php
const DB_HOST = 'localhost';
const DB_NAME = 'travel_agency';
const DB_USER = 'root';
const DB_PASS = 'ваш_пароль';
```

### 4. Создайте админа и удалите `install.php`

```bash
curl http://localhost/travel-agency/install.php
rm /var/www/html/travel-agency/install.php
```

### Альтернатива — встроенный сервер PHP (для разработки)

```bash
cd /path/to/travel-agency
php -S localhost:8000
```

Откройте `http://localhost:8000`. MySQL всё равно нужен.

---

## Первый запуск

После установки:

1. **Главная** — `http://localhost/travel-agency/` — должен подтянуться тур «Большой водопад Норвегии».
2. **Каталог** — `http://localhost/travel-agency/tours.php` — 4 карточки.
3. **Карточка тура** — клик по карточке → форма брони.
4. **Бронирование** — выберите дату, заполните форму → см. подтверждение.
5. **Админка** — `http://localhost/travel-agency/admin/index.php`, вход `admin / admin123` → дашборд со вкладками. В «Заявки» должна появиться ваша тестовая бронь.
6. **Отзывы** — `http://localhost/travel-agency/reviews.php` — оставьте отзыв. Он попадёт на модерацию (в админке, вкладка «Отзывы» → «Одобрить»), после чего появится на сайте.

---

## Учётные данные по умолчанию

| Логин   | Пароль     | Роль          |
| ------- | ---------- | ------------- |
| `admin` | `admin123` | администратор |

⚠️ **Смените пароль в продакшене.** Способы:

- Через SQL (нужно сгенерировать bcrypt-хеш):
  ```bash
  php -r "echo password_hash('новый_пароль', PASSWORD_DEFAULT);"
  ```
  Затем:
  ```sql
  UPDATE users SET password_hash = '<хеш>' WHERE login = 'admin';
  ```
- Или удалить строку `admin` и заново запустить `install.php` (с другим паролем в скрипте).

---

## Роутинг

Проект — набор отдельных PHP-файлов (без фронт-контроллера). Прямые адреса:

| URL                                 | Файл                  |
| ----------------------------------- | --------------------- |
| `/index.php`                        | Главная               |
| `/tours.php`                        | Каталог               |
| `/tour.php?slug=vodopad-norvegii`   | Карточка тура         |
| `/booking.php`                      | POST-обработчик брони |
| `/reviews.php`                      | Отзывы                |
| `/admin/index.php`                  | Логин                 |
| `/admin/dashboard.php?tab=bookings` | Дашборд               |
| `/admin/logout.php`                 | Выход                 |

---

## Схема БД

```
users
├── id, login (UNIQUE), password_hash, role, created_at

tours
├── id, slug (UNIQUE), title, country, city
├── short_description, description
├── price, duration_days, image
├── is_active, created_at

tour_dates            ← одна запись = одна дата начала тура
├── id, tour_id (FK→tours), start_date, end_date
├── seats_total, seats_left, price
└── ON DELETE CASCADE

bookings
├── id, tour_id (FK), tour_date_id (FK)
├── name, phone, email, people, comment
├── status (new | confirmed | cancelled)
└── created_at
└── FK: SET NULL при удалении тура/даты (история сохраняется)

reviews
├── id, name, rating (1..5), text
├── tour_id (FK, NULL — можно без тура)
├── is_approved (0 = на модерации, 1 = опубликован)
└── created_at
```

**Логика бронирования:** при создании брони происходит `SELECT ... FOR UPDATE` по `tour_dates`, проверка `seats_left >= people`, вставка в `bookings` и `UPDATE tour_dates SET seats_left = seats_left - people`. Всё — в одной транзакции. При ошибке — `rollback`.

---

## Безопасность

| Угроза                     | Защита                                                                 |
| -------------------------- | ---------------------------------------------------------------------- |
| SQL-инъекции               | PDO + prepared statements, `ATTR_EMULATE_PREPARES => false`            |
| XSS                        | `e()` = `htmlspecialchars(ENT_QUOTES, 'UTF-8')` на всём выводе         |
| CSRF                       | Токен в сессии + `hash_equals` при POST                                |
| Brute-force логина         | `password_verify`, `session_regenerate_id` (можно добавить rate-limit) |
| Пароли                     | `password_hash(PASSWORD_DEFAULT)` = bcrypt                             |
| Открытые админ-URL         | `admin/auth.php` редиректит на форму входа                             |
| Дублирование `install.php` | Скрипт сам блокируется, если `users` не пуст; но **удалите его**       |
| Утечка `config.php`        | Рекомендуется `.htaccess` в корне (см. ниже)                           |

**Рекомендуемый `.htaccess` в корне** (Apache):

```apache
<Files "config.php">
  Require all denied
</Files>
<Files "install.php">
  Require all denied
</Files>
<Directory "sql">
  Require all denied
</Directory>
```

В продакшене также включите `display_errors = Off` в `php.ini`.

---

## Настройка

Все константы — в `config.php`:

```php
const DB_HOST = 'localhost';   // хост MySQL
const DB_NAME = 'travel_agency'; // имя БД
const DB_USER = 'root';        // пользователь
const DB_PASS = '';            // пароль
```

Порт, если MySQL не на 3306:

```php
const DB_HOST = 'localhost;port=3307';
```

---

## Возможные ошибки

| Ошибка                                                 | Причина                               | Решение                             |
| ------------------------------------------------------ | ------------------------------------- | ----------------------------------- |
| `Fatal error: Failed opening required 'functions.php'` | Файл отсутствует или лежит не в корне | См. `functions.php` в корне проекта |
| `Unknown database 'travel_agency'`                     | Не импортировали `schema.sql`         | Импортировать заново                |
| `Access denied for user 'root'@'localhost'`            | Неверный пароль в `config.php`        | Сверить с рабочим паролем в CLI     |
| `Table 'travel_agency.users' doesn't exist`            | Неполный импорт                       | Переимпортировать `schema.sql`      |
| `CSRF token mismatch`                                  | Истекла сессия / старая форма         | Обновить страницу (F5)              |
| `Headers already sent`                                 | BOM или пробел перед `<?php`          | Сохранить файл UTF-8 без BOM        |
| Пустая страница                                        | Открыт `file://...` вместо `http://`  | Открыть через localhost             |
| Ошибка `class="alert"` не отображается                 | Кэш браузера                          | Ctrl+F5                             |

Полный чек-лист «правильной установки»:

- [ ] MySQL запущен, БД `travel_agency` видна в phpMyAdmin
- [ ] `config.php` содержит актуальные креды
- [ ] Все файлы из раздела «Структура проекта» на месте
- [ ] `functions.php` и `config.php` — в **корне**, не в `admin/`
- [ ] Все файлы в UTF-8 без BOM
- [ ] `install.php` выполнен и **удалён**
- [ ] `http://localhost/travel-agency/index.php` открывается без ошибок
- [ ] Вход в админку `admin / admin123` работает

---

## Что можно добавить

Идеи для расширения (по возрастанию сложности):

1. **Валидация на клиенте** — JS-маска телефона уже подключена через IMask.
2. **Пагинация** в каталоге и списке отзывов.
3. **Личный кабинет клиента** — регистрация, история броней, отмена.
4. **Email-уведомления** — `PHPMailer` при новой брони и смене статуса.
5. **Онлайн-оплата** — ЮKassa / Stripe / Tinkoff, добавить статус `paid` и вебхук.
6. **Интеграция с внешними системами бронирования** — API-адаптер.
7. **Календарь доступности** — страница со всеми датами всех туров.
8. **REST API** — JSON-эндпоинты для мобильного клиента.
9. **Юнит-тесты** — PHPUnit на сервисы бронирования и валидацию.
10. **Docker** — `docker-compose.yml` с php:8-apache + mysql:8.

---

## Учебные цели проекта

Проект демонстрирует:

- MVC-подобное разделение (модели через PDO, вьюхи — шаблоны PHP, контроллеры — отдельные скрипты).
- Работа с **prepared statements** и **транзакциями**.
- **Аутентификация и авторизация** без фреймворка.
- **CSRF** и **XSS-экранирование** «руками».
- **CRUD** в админке.
- **Адаптивная вёрстка** на чистом CSS.
- Практика работы с формами, файлами, сессиями.

---

## Лицензия

Учебный проект. Свободно используйте в личных и образовательных целях.
Изображения в `image/` — принадлежат соответствующим правообладателям,
перед публичным запуском замените на собственные / лицензионные.
