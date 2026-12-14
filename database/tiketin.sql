CREATE DATABASE IF NOT EXISTS tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tiketin;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS ticket_types;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(50) NOT NULL,
  location VARCHAR(150) NOT NULL,
  event_date DATE NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- quota = kapasitas total, sold = terjual. Sisa kuota = quota - sold
CREATE TABLE ticket_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  name VARCHAR(50) NOT NULL,
  price DECIMAL(12,0) NOT NULL,
  quota INT NOT NULL,
  sold INT NOT NULL DEFAULT 0,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  ticket_type_id INT NOT NULL,
  buyer_name VARCHAR(100) NOT NULL,
  buyer_email VARCHAR(100) NULL,
  qty INT NOT NULL,
  total DECIMAL(14,0) NOT NULL,
  order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  created_by INT NULL,
  FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Akun admin: username admin, password admin123
INSERT INTO users (name, username, password) VALUES ('Admin Tiketin', 'admin', '$2y$12$Id7JJQ5u5NJatlvzmcjnqODuFrZ176JTwe55x0SiqWPwPTQ/d/tba');

INSERT INTO events (id, name, category, location, event_date, description) VALUES
(1, 'Pensi Gelora Muda', 'Musik', 'Lapangan Kampus Timur', '2027-01-17', 'Pentas seni dan konser musik pelajar.'),
(2, 'Seminar Karier Digital', 'Seminar', 'Aula Utama', '2026-12-20', 'Seminar pengembangan karier di bidang teknologi.'),
(3, 'Festival Kuliner Nusantara', 'Festival', 'Taman Kota', '2027-02-07', 'Bazar makanan dari berbagai daerah.');

INSERT INTO ticket_types (id, event_id, name, price, quota, sold) VALUES
(1, 1, 'Early Bird', 50000, 30, 28),
(2, 1, 'Regular', 75000, 200, 7),
(3, 1, 'VIP', 150000, 20, 2),
(4, 2, 'Regular', 30000, 100, 13),
(5, 3, 'Regular', 25000, 300, 6),
(6, 3, 'VIP', 80000, 30, 0);

INSERT INTO orders (code, ticket_type_id, buyer_name, buyer_email, qty, total, order_date, created_by) VALUES
('TKN-20261201-0001', 1, 'Rina Putri', 'rina@example.com', 10, 500000, '2026-12-01 09:15:00', 1),
('TKN-20261202-0002', 1, 'Dimas Pratama', 'dimas@example.com', 12, 600000, '2026-12-02 13:40:00', 1),
('TKN-20261203-0003', 1, 'Salsa Aulia', NULL, 6, 300000, '2026-12-03 10:05:00', 1),
('TKN-20261204-0004', 2, 'Bagas Wicaksono', 'bagas@example.com', 4, 300000, '2026-12-04 16:20:00', 1),
('TKN-20261205-0005', 2, 'Citra Lestari', NULL, 3, 225000, '2026-12-05 11:30:00', 1),
('TKN-20261206-0006', 3, 'Eko Santoso', 'eko@example.com', 2, 300000, '2026-12-06 14:10:00', 1),
('TKN-20261207-0007', 4, 'Fajar Nugroho', NULL, 5, 150000, '2026-12-07 08:45:00', 1),
('TKN-20261208-0008', 4, 'Gita Maharani', 'gita@example.com', 8, 240000, '2026-12-08 15:00:00', 1),
('TKN-20261209-0009', 5, 'Hana Safitri', NULL, 6, 150000, '2026-12-09 12:25:00', 1);
