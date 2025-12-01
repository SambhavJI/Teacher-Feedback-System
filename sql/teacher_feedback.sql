-- teacher_feedback.sql
CREATE DATABASE IF NOT EXISTS teacher_feedback;
USE teacher_feedback;

-- teachers table
DROP TABLE IF EXISTS teachers;
CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  department VARCHAR(100) DEFAULT NULL
);

-- reviews table
DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  teacher_id INT NOT NULL,
  rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  review TEXT,
  username VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- admin table (simple)
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- sample teachers
INSERT INTO teachers (name, department) VALUES
('Dr. A. Sharma', 'Computer Science'),
('Prof. R. Singh', 'Mathematics'),
('Ms. P. Verma', 'Physics');

-- sample admin: username=admin, password=admin123 (plaintext for demo)
INSERT INTO admins (username, password) VALUES ('admin', 'admin123');

-- sample reviews
INSERT INTO reviews (teacher_id, rating, review, username) VALUES
(1,5,'Excellent teacher, clear explanations','Ravi'),
(1,4,'Good but speaks fast sometimes','Raj'),
(2,3,'Needs more practical examples','Priya');
