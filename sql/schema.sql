CREATE DATABASE IF NOT EXISTS travel_agency
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_agency;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tours (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  country VARCHAR(100) NOT NULL,
  city VARCHAR(100) DEFAULT NULL,
  short_description TEXT,
  description MEDIUMTEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  duration_days INT NOT NULL DEFAULT 1,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tour_dates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tour_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  seats_total INT NOT NULL DEFAULT 10,
  seats_left INT NOT NULL DEFAULT 10,
  price DECIMAL(10,2) DEFAULT NULL,
  CONSTRAINT fk_td_tour FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tour_id INT DEFAULT NULL,
  tour_date_id INT DEFAULT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  people INT NOT NULL DEFAULT 1,
  comment TEXT,
  status ENUM('new','confirmed','cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_b_tour FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE SET NULL,
  CONSTRAINT fk_b_date FOREIGN KEY (tour_date_id) REFERENCES tour_dates(id) ON DELETE SET NULL
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  rating TINYINT NOT NULL DEFAULT 5,
  text TEXT NOT NULL,
  tour_id INT DEFAULT NULL,
  is_approved TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_r_tour FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE SET NULL
);

INSERT INTO tours (slug, title, country, city, short_description, description, price, duration_days, image) VALUES
('vodopad-norvegii', 'Большой водопад Норвегии', 'Норвегия', 'Берген',
 'Незабываемые красоты Норвегии с редкими породами деревьев и первозданной природой.',
 'Семидневное путешествие по фьордам Норвегии: водопады, ледники, старинные деревни и каботажные прогулки на лодках.',
 129000, 7, 'image/vodopad.png'),
('italia', 'Сказочная Италия', 'Италия', 'Рим',
 'Колизей, Тоскана, Венеция и невероятная кухня.',
 'Классический тур по Италии: Рим, Флоренция, Венеция. Экскурсии, гастрономия, свободное время.',
 98000, 6, 'image/img2.png'),
('alpiyskie-gory', 'Альпийские горы', 'Швейцария', 'Церматт',
 'Горные вершины, озёра и канатные дороги.',
 'Походный тур с видами на Маттерхорн. Проживание в шале, треккинги любой сложности.',
 145000, 8, 'image/img1.png'),
('avstraliya', 'Австралийская пустыня', 'Австралия', 'Алис-Спрингс',
 'Красные пески, аборигенская культура и звёздное небо.',
 'Экспедиция вглубь континента: Улуру, каньоны, ночные наблюдения за звёздами.',
 210000, 10, 'image/img3.png');

INSERT INTO tour_dates (tour_id, start_date, end_date, seats_total, seats_left, price) VALUES
(1, '2025-10-10', '2025-10-17', 12, 12, 129000),
(1, '2025-10-23', '2025-10-30', 12, 12, 135000),
(2, '2025-11-05', '2025-11-11', 15, 15, 98000),
(3, '2025-12-01', '2025-12-09', 10, 10, 145000),
(4, '2026-01-15', '2026-01-25', 8, 8, 210000);

INSERT INTO reviews (name, rating, text, tour_id, is_approved) VALUES
('Николай Смирнов', 5, 'Пожалуй, это был мой самый лучший отпуск. Организация на высоте!', 1, 1),
('Анна Петрова', 5, 'Италия прекрасна, а гид — просто волшебник. Вернусь ещё.', 2, 1);