-- tranzio_db.sql
DROP DATABASE IF EXISTS tranzio_db;
CREATE DATABASE tranzio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tranzio_db;

-- users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','admin','courier') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- parcels table
CREATE TABLE parcels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tracking_number VARCHAR(80) NOT NULL UNIQUE,
  branch VARCHAR(120),
  state VARCHAR(80),
  status VARCHAR(80),
  estimated_delivery DATE,
  email_updates TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- branches table
CREATE TABLE branches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  branch_code VARCHAR(12) UNIQUE NOT NULL,
  branch_name VARCHAR(150) NOT NULL,
  state VARCHAR(80) NOT NULL,
  city VARCHAR(80),
  address TEXT,
  phone VARCHAR(30)
);

-- sample users (password for all below is "password123" hashed by PHP; you'll signup too)
INSERT INTO users (name, email, password, role)
VALUES
('Admin User','admin@tranzio.test','$2y$10$zQ8Yx0A7D5pWDb3a1bZ3UOW5m7nJ1h6J3gJ6sXQ0tK9qV9H1yZTpl','admin'),
('Courier User','courier@tranzio.test','$2y$10$zQ8Yx0A7D5pWDb3a1bZ3UOW5m7nJ1h6J3gJ6sXQ0tK9qV9H1yZTpl','courier'),
('Customer User','customer@tranzio.test','$2y$10$zQ8Yx0A7D5pWDb3a1bZ3UOW5m7nJ1h6J3gJ6sXQ0tK9qV9H1yZTpl','customer');

-- sample parcels
INSERT INTO parcels (tracking_number, branch, state, status, estimated_delivery, email_updates)
VALUES
('TRZ20251009001','TRANZIO KL Central','Kuala Lumpur','In Transit', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 1),
('TRZ20251009002','TRANZIO Penang','Penang','Picked up', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 0),
('TRZ20251009003','TRANZIO Johor','Johor','Out for Delivery', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 1),
('TRZ20251009004','TRANZIO Sabah','Sabah','Delivered', DATE_ADD(CURDATE(), INTERVAL -1 DAY), 0);

-- populate branches for all Negeri & FT
INSERT INTO branches (branch_code, branch_name, state, city, address, phone)
VALUES
('TRZ01','TRANZIO Johor Central','Johor','Johor Bahru','No.1 Jalan Utama, Johor Bahru','07-3000001'),
('TRZ02','TRANZIO Kedah HQ','Kedah','Alor Setar','No.2 Jalan Alor, Alor Setar','04-3000002'),
('TRZ03','TRANZIO Kelantan Central','Kelantan','Kota Bharu','No.3 Jalan Kota, Kota Bharu','09-3000003'),
('TRZ04','TRANZIO Melaka Hub','Melaka','Melaka City','No.4 Jalan Melaka, Melaka','06-3000004'),
('TRZ05','TRANZIO Negeri Sembilan Office','Negeri Sembilan','Seremban','No.5 Jalan Seremban, Seremban','06-3000005'),
('TRZ06','TRANZIO Pahang Depot','Pahang','Kuantan','No.6 Jalan Kuantan, Kuantan','09-3000006'),
('TRZ07','TRANZIO Perak HQ','Perak','Ipoh','No.7 Jalan Ipoh, Ipoh','05-3000007'),
('TRZ08','TRANZIO Perlis Branch','Perlis','Kangar','No.8 Jalan Kangar, Kangar','04-3000008'),
('TRZ09','TRANZIO Penang Hub','Penang','George Town','No.9 Jalan Penang, George Town','04-3000009'),
('TRZ10','TRANZIO Sabah Main','Sabah','Kota Kinabalu','No.10 Jalan Kinabalu, Kota Kinabalu','088-3000010'),
('TRZ11','TRANZIO Sarawak Hub','Sarawak','Kuching','No.11 Jalan Kuching, Kuching','082-3000011'),
('TRZ12','TRANZIO Selangor Central','Selangor','Shah Alam','No.12 Jalan Shah Alam, Shah Alam','03-3000012'),
('TRZ13','TRANZIO Terengganu Branch','Terengganu','Kuala Terengganu','No.13 Jalan Terengganu, Kuala Terengganu','09-3000013'),
('TRZ14','TRANZIO Kuala Lumpur Hub','Kuala Lumpur','Kuala Lumpur','No.14 Jalan KL, Kuala Lumpur','03-3000014'),
('TRZ15','TRanzio Putrajaya','Putrajaya','Putrajaya','Presint 1, Putrajaya','03-3000015'),
('TRZ16','TRANZIO Labuan Office','Labuan','Labuan','Jalan Labuan, Labuan','087-3000016');
