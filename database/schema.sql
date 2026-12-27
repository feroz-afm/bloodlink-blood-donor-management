-- =====================================================================
--  BloodLink - Blood Donor & Request Management System
--  Database: MySQL / MariaDB (XAMPP)
--  Import this file in phpMyAdmin (Import tab) or run:
--      mysql -u root -p < database/schema.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS bloodlink
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bloodlink;

DROP TABLE IF EXISTS responses;
DROP TABLE IF EXISTS blood_requests;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------------------
-- 1. users : every registered person (a user may also be a donor)
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100)  NOT NULL,
  email          VARCHAR(150)  NOT NULL UNIQUE,
  password_hash  VARCHAR(255)  NOT NULL,
  phone          VARCHAR(20)   NOT NULL,
  blood_group    ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  district       VARCHAR(50)   NOT NULL,
  is_donor       TINYINT(1)    NOT NULL DEFAULT 1,
  last_donation  DATE          NULL,
  created_at     DATETIME      NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. blood_requests : a request for blood posted by a user
-- ---------------------------------------------------------------------
CREATE TABLE blood_requests (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id        INT UNSIGNED  NOT NULL,
  patient_name   VARCHAR(100)  NOT NULL,
  blood_group    ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  bags           TINYINT UNSIGNED NOT NULL DEFAULT 1,
  hospital       VARCHAR(150)  NOT NULL,
  district       VARCHAR(50)   NOT NULL,
  needed_date    DATE          NOT NULL,
  contact_phone  VARCHAR(20)   NOT NULL,
  note           TEXT          NULL,
  status         ENUM('Open','Fulfilled','Closed') NOT NULL DEFAULT 'Open',
  created_at     DATETIME      NOT NULL,
  updated_at     DATETIME      NOT NULL,
  CONSTRAINT fk_request_user FOREIGN KEY (user_id)
      REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_request_search (blood_group, district, status)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. responses : a donor offering to donate for a request
--    (resolves the many-to-many between donors and requests)
-- ---------------------------------------------------------------------
CREATE TABLE responses (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id     INT UNSIGNED  NOT NULL,
  donor_id       INT UNSIGNED  NOT NULL,
  message        VARCHAR(255)  NULL,
  created_at     DATETIME      NOT NULL,
  CONSTRAINT fk_response_request FOREIGN KEY (request_id)
      REFERENCES blood_requests(id) ON DELETE CASCADE,
  CONSTRAINT fk_response_donor FOREIGN KEY (donor_id)
      REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT uq_one_response UNIQUE (request_id, donor_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Demo data  (password for every demo account: password123)
-- ---------------------------------------------------------------------
INSERT INTO users (name, email, password_hash, phone, blood_group, district, is_donor, last_donation, created_at) VALUES
('Rahim Uddin',   'rahim@example.com',   '$2y$10$FNTdJSXuAK7aRofm.Q.tu.4wN1vh9txIGiEi.oh1WhM/D6Yj4qMPu', '01711000001', 'O+',  'Bogura',    1, '2026-08-10', '2026-12-01 10:00:00'),
('Karima Begum',  'karima@example.com',  '$2y$10$FNTdJSXuAK7aRofm.Q.tu.4wN1vh9txIGiEi.oh1WhM/D6Yj4qMPu', '01711000002', 'A+',  'Dhaka',     1, NULL,         '2026-12-02 11:30:00'),
('Sajid Hasan',   'sajid@example.com',   '$2y$10$FNTdJSXuAK7aRofm.Q.tu.4wN1vh9txIGiEi.oh1WhM/D6Yj4qMPu', '01711000003', 'B+',  'Rajshahi',  1, '2026-11-20', '2026-12-03 09:15:00'),
('Nusrat Jahan',  'nusrat@example.com',  '$2y$10$FNTdJSXuAK7aRofm.Q.tu.4wN1vh9txIGiEi.oh1WhM/D6Yj4qMPu', '01711000004', 'O-',  'Bogura',    1, NULL,         '2026-12-04 14:45:00'),
('Tanvir Ahmed',  'tanvir@example.com',  '$2y$10$FNTdJSXuAK7aRofm.Q.tu.4wN1vh9txIGiEi.oh1WhM/D6Yj4qMPu', '01711000005', 'AB+', 'Chattogram',0, NULL,         '2026-12-05 16:20:00');

INSERT INTO blood_requests (user_id, patient_name, blood_group, bags, hospital, district, needed_date, contact_phone, note, status, created_at, updated_at) VALUES
(5, 'Abdul Karim',  'O+', 2, 'Shaheed Ziaur Rahman Medical College Hospital', 'Bogura',  '2027-01-05', '01711000005', 'Surgery scheduled in the morning.', 'Open',      '2026-12-20 08:00:00', '2026-12-20 08:00:00'),
(2, 'Ayesha Akter', 'A+', 1, 'Dhaka Medical College Hospital',                'Dhaka',   '2027-01-03', '01711000002', 'Thalassemia patient.',              'Open',      '2026-12-21 12:10:00', '2026-12-21 12:10:00'),
(3, 'Mizanur Rahman','B+',3, 'Rajshahi Medical College Hospital',             'Rajshahi','2026-12-28', '01711000003', NULL,                                'Fulfilled', '2026-12-18 18:30:00', '2026-12-22 09:00:00'),
(1, 'Shirin Sultana','O-',1, 'Mohammad Ali Hospital',                         'Bogura',  '2027-01-08', '01711000001', 'Delivery case, please call first.','Open',      '2026-12-23 20:45:00', '2026-12-23 20:45:00');

INSERT INTO responses (request_id, donor_id, message, created_at) VALUES
(1, 1, 'I am in Bogura and available on that date.', '2026-12-20 09:00:00'),
(1, 4, 'Can come after 10 AM.',                      '2026-12-20 10:30:00'),
(4, 4, 'I have O- and can donate.',                  '2026-12-24 07:15:00');
