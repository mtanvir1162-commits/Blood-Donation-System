CREATE DATABASE IF NOT EXISTS blooddonation;
USE blooddonation;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), email VARCHAR(100) UNIQUE, phone VARCHAR(20),
  password VARCHAR(255), address VARCHAR(150),
  role VARCHAR(10), status VARCHAR(10),
  blood_group VARCHAR(5), gender VARCHAR(10), age INT, weight INT,
  last_donation DATE NULL, available VARCHAR(3) DEFAULT 'Yes',
  patient_name VARCHAR(100), hospital VARCHAR(100), relation VARCHAR(30), emergency_phone VARCHAR(20),
  employee_id VARCHAR(10), designation VARCHAR(50), office VARCHAR(100), shift VARCHAR(10), join_date DATE NULL,
  photo VARCHAR(100) NULL
);

CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  seeker_id INT, donor_id INT, bags INT, need_date DATE, note VARCHAR(200),
  status VARCHAR(10) DEFAULT 'Pending',
  FOREIGN KEY (seeker_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
);
