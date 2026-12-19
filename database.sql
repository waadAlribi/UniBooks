CREATE DATABASE IF NOT EXISTS unibooks CHARACTER SET utf8mb4;
USE unibooks;
CREATE TABLE books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  material_type ENUM('Textbook','Study notes') NOT NULL,
  book_condition ENUM('New','Good','Fair') NOT NULL,
  owner_name VARCHAR(100) NOT NULL,
  description TEXT,
  availability ENUM('Available','Exchanged') NOT NULL DEFAULT 'Available'
);
CREATE TABLE exchange_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  student_name VARCHAR(100) NOT NULL,
  university_id VARCHAR(20) NOT NULL,
  message VARCHAR(500) NOT NULL,
  status ENUM('Pending','Accepted','Rejected') NOT NULL DEFAULT 'Pending',
  UNIQUE (book_id, university_id),
  FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
);
