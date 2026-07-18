CREATE DATABASE IF NOT EXISTS uas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE uas_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','pengajar','siswa') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  quota INT NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  class_id INT NOT NULL,
  description TEXT NOT NULL,
  pdf_file VARCHAR(255) DEFAULT NULL,
  youtube_link VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_materials_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  class_id INT NOT NULL,
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_enrollments_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_enrollments_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS instructors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password_hash, role) VALUES
('Admin Noir', 'admin@noir.academy', '$2y$10$I7JSif25CnGzC6RhDCCP0.GxwgDJPc1fDacNzqQ8IOlZPWiZuI6Hi', 'admin'),
('Teacher Noir', 'teacher@noir.academy', '$2y$10$qn5L/9znkA0essbcQ8KgJuX4hOCwYu5fH.4hifbyeZt1olFNV1kIi', 'pengajar'),
('Student Noir', 'student@noir.academy', '$2y$10$Ij.OFneAcl6yBV8NpNtMluh0X541dYGHeR6Sue42dE6/jykJeIMLu', 'siswa');

INSERT INTO students (name, email, phone, address) VALUES
('Alya Putri', 'alya@example.com', '081234567890', 'Bandung'),
('Bima Saputra', 'bima@example.com', '081234567891', 'Jakarta'),
('Citra Lestari', 'citra@example.com', '081234567892', 'Surabaya');

INSERT INTO classes (name, category, quota, description) VALUES
('Frontend Mastery', 'Web Development', 20, 'Kelas intensif frontend modern dengan Bootstrap dan JavaScript.'),
('Backend Fundamentals', 'Backend Development', 15, 'Belajar arsitektur backend, API, dan database.'),
('UI/UX Strategy', 'Design', 12, 'Kelas desain pengalaman pengguna untuk produk digital.');
