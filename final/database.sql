DROP DATABASE IF EXISTS peyada;
CREATE DATABASE peyada;
USE peyada;

-- Imran: table 1
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(11) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','rider','admin') NOT NULL
);

-- Imran: table 2
CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Arpon: table 1
CREATE TABLE riders (
  user_id INT PRIMARY KEY,
  vehicle ENUM('Bicycle','Motorbike','Car') NOT NULL,
  plate VARCHAR(30),
  area VARCHAR(30),
  bio VARCHAR(150),
  balance INT NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Arpon: table 2
CREATE TABLE cashouts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rider_id INT NOT NULL,
  method ENUM('bKash','Nagad','Bank') NOT NULL,
  account VARCHAR(16) NOT NULL,
  amount INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (rider_id) REFERENCES riders(user_id) ON DELETE CASCADE
);

-- sample data (rider login: arif@gmail.com / rider1234)
INSERT INTO users (id, name, email, phone, password_hash, role) VALUES
(1, 'Arif', 'arif@gmail.com', '01712345678', '$2y$10$Ef8PmDJDKiS0ZKkgg3zj..MJkfdjubJ2tbSM17ldJdw14tY4r4WmW', 'rider');
INSERT INTO riders VALUES (1, 'Motorbike', 'DHAKA-METRO-HA-12-3456', 'Dhaka', '', 1450);
INSERT INTO cashouts (rider_id, method, account, amount) VALUES (1, 'bKash', '01712345678', 500);
INSERT INTO users (id, name, email, phone, password_hash, role) VALUES
(2, 'Atonu', 'atonu@gmail.com', '01812345678', '$2y$10$Ef8PmDJDKiS0ZKkgg3zj..MJkfdjubJ2tbSM17ldJdw14tY4r4WmW', 'rider'),
(3, 'Nisa', 'nisa@gmail.com', '01912345678', '$2y$10$Ef8PmDJDKiS0ZKkgg3zj..MJkfdjubJ2tbSM17ldJdw14tY4r4WmW', 'customer');
INSERT INTO riders VALUES (2, 'Bicycle', NULL, 'Gazipur', '', 600);

-- shared with Arafat (customer makes orders, rider delivers them)
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pickup VARCHAR(100) NOT NULL,
  drop_place VARCHAR(100) NOT NULL,
  area VARCHAR(30) NOT NULL,
  type ENUM('Parcel','Food','Document') NOT NULL,
  distance DECIMAL(4,1) NOT NULL,
  fare INT NOT NULL,
  status ENUM('Open','Accepted','Picked up','On the way','Delivered') NOT NULL DEFAULT 'Open',
  rider_id INT NULL,
  FOREIGN KEY (rider_id) REFERENCES riders(user_id) ON DELETE SET NULL
);
INSERT INTO orders (pickup, drop_place, area, type, distance, fare) VALUES
('Gazipur Chowrasta', 'Tongi Station Road', 'Gazipur', 'Food', 4.5, 95),
('Board Bazar', 'Uttara Sector 3', 'Gazipur', 'Parcel', 11.0, 190),
('Mirpur 10', 'Banani Road 11', 'Dhaka', 'Document', 9.0, 150),
('Dhanmondi 27', 'Gulshan 2', 'Dhaka', 'Parcel', 7.5, 140);
