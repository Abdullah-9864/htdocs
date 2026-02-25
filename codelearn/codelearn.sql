-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS codelearn;
USE codelearn;

-- Drop existing tables for a fresh setup
DROP TABLE IF EXISTS remember_me;
DROP TABLE IF EXISTS users;

-- Create users table with all required fields
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL COMMENT 'User full name',
  email VARCHAR(100) NOT NULL COMMENT 'User email address',
  password VARCHAR(255) NOT NULL COMMENT 'Hashed password',
  phone VARCHAR(15) COMMENT 'Pakistani phone number with country code',
  role ENUM('admin', 'instructor', 'student') NOT NULL DEFAULT 'student' COMMENT 'User role',
  agreed_to_terms BOOLEAN DEFAULT FALSE COMMENT 'Terms and conditions acceptance',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Account creation time',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update time',
  last_login TIMESTAMP NULL COMMENT 'Last login time',
  PRIMARY KEY (id),
  UNIQUE KEY (email),
  UNIQUE KEY (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CodeLearn users table';

-- Create remember_me table for persistent login
CREATE TABLE remember_me (
  user_id INT NOT NULL COMMENT 'User ID',
  token VARCHAR(32) NOT NULL COMMENT 'Remember me token',
  expiry DATETIME NOT NULL COMMENT 'Token expiry time',
  ip_address VARCHAR(45) COMMENT 'IP address used for login',
  user_agent TEXT COMMENT 'User agent/browser info',
  PRIMARY KEY (user_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Remember me tokens';

-- Insert default users with Pakistani context
INSERT INTO users (name, email, password, phone, role, agreed_to_terms) VALUES
-- Abdullah Shahid as admin (using your name for LogicBin)
('Abdullah Shahid', 'abdullah@logicbin.pk', '$2y$10$9VvBcwW0DZrQd1sR7L/4UuHGXjk6G7i1IaNJgTYZcbk8l5Q4O9b3y', '+923001234567', 'admin', TRUE),

-- Sample instructor with Pakistani details
('Ayesha Khan', 'ayesha@logicbin.pk', '$2y$10$EzgK54xUpxONMAg85VLCVuDDD0Em9h9L9dn1VoJK9Ej.oZPeSeuDG', '+923112345678', 'instructor', TRUE),

-- Sample student with Pakistani details
('Ali Ahmed', 'ali.student@logicbin.pk', '$2y$10$N9qo8uLOickgx2ZMRZoMy.MrYVlzYFqg9vZzO-EC6Vg1p8bt6ZQ7i', '+923213456789', 'student', TRUE);

-- Select all users to verify
SELECT * FROM users;
