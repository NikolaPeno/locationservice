-- sql/init.sql
DROP DATABASE IF EXISTS location_service;
CREATE DATABASE location_service CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE location_service;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE objects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  category VARCHAR(50),
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (username, password_hash, role) VALUES
('admin', CONCAT('$2y$10$', SUBSTRING(MD5(RAND()),1,22), 'PLACEHOLDER'), 'admin');

-- The above placeholder hash will be updated by PHP installer if used.
-- For quick testing, you can set a known hash:
-- password: admin123
UPDATE users SET password_hash = '$2y$10$5bR9W0cl/uDG7FJbG0C4Y.8hllqZ6p1g8p6YbKJ5i8m9lQqgC8uQG' WHERE username='admin';

INSERT INTO objects (name, description, category, lat, lng)
VALUES
('Универзитет', 'Главна зграда универзитета', 'образовање', 44.7722, 17.1910),
('Центар града', 'Трг у центру', 'орјентир', 44.7758, 17.1939),
('Библиотека', 'Градска библиотека', 'култура', 44.7710, 17.1975);
