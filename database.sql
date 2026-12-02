CREATE DATABASE IF NOT EXISTS lumera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lumera;
CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('user','admin') NOT NULL DEFAULT 'user',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS bookings(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,tour_id INT NOT NULL,tour_name VARCHAR(190) NOT NULL,customer_name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL,travel_date DATE NOT NULL,guests TINYINT UNSIGNED NOT NULL DEFAULT 1,comment TEXT,status VARCHAR(30) NOT NULL DEFAULT 'Новая',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS favorites(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,tour_id INT NOT NULL,UNIQUE KEY uniq_favorite(user_id,tour_id),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reviews(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,body TEXT NOT NULL,approved TINYINT(1) NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS contact_messages(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL,message TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
-- Создание администратора: после импорта откройте register.php, создайте пользователя, затем выполните запрос ниже, подставив его email.
-- UPDATE users SET role='admin' WHERE email='ваш-email@example.com';

CREATE TABLE IF NOT EXISTS tours(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(190) NOT NULL,country VARCHAR(100) NOT NULL,region VARCHAR(50) NOT NULL,duration INT NOT NULL,price INT NOT NULL,image VARCHAR(255) NOT NULL,description TEXT NOT NULL,active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
INSERT IGNORE INTO tours(id,name,country,region,duration,price,image,description) VALUES
(1,'Мальдивы: бирюзовая лагуна','Мальдивы','Острова',8,189000,'img/dest-maldives.jpg','Вилла у воды, белоснежный песок и неспешный отдых.'),
(2,'Португалия: океан и скалы','Португалия','Европа',7,95000,'img/dest-portugal.jpg','Атлантическое побережье, уютные города и гастрономия.'),
(3,'Шри-Ланка: островной ритм','Шри-Ланка','Азия',10,82000,'img/dest-srilanka.jpg','Чайные холмы, океан и тропические маршруты.');

-- Статистика просмотров страниц (IP-адреса не сохраняются).
CREATE TABLE IF NOT EXISTS visit_stats(id BIGINT AUTO_INCREMENT PRIMARY KEY,page VARCHAR(190) NOT NULL,session_key CHAR(64) NOT NULL,visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_visit_date(visited_at),INDEX idx_visit_page(page)) ENGINE=InnoDB;
