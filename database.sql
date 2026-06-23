CREATE DATABASE IF NOT EXISTS student_system;
USE student_system;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, major) VALUES
('Ahmad Ali', 'ahmad@gmail.com', 'Computer Engineering'),
('Sara Hassan', 'sara@gmail.com', 'Software Engineering'),
('Omar Yasin', 'omar@gmail.com', 'Data Science');