
-- Drop and recreate database to avoid duplicate insert errors
DROP DATABASE IF EXISTS communityvoice;
CREATE DATABASE communityvoice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE communityvoice;

-- =============================================
-- Table: users
-- Stores all system users (admin, employee, citizen)
-- =============================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'employee', 'citizen') NOT NULL DEFAULT 'citizen',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: categories
-- Stores suggestion categories
-- =============================================
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: suggestions
-- Stores all citizen suggestions
-- =============================================
CREATE TABLE suggestions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  category_id INT NOT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  status ENUM('pending', 'reviewed', 'forwarded', 'rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: votes
-- Stores votes on suggestions (one vote per user per suggestion)
-- =============================================
CREATE TABLE votes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  suggestion_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (suggestion_id) REFERENCES suggestions(id) ON DELETE CASCADE,
  UNIQUE KEY unique_vote (user_id, suggestion_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Insert Sample Data
-- =============================================

-- Password for all users: password123 (hashed using bcrypt)
INSERT INTO users (name, email, password, role) VALUES
    ('Admin User', 'admin@communityvoice.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'admin'),
    ('John Employee', 'employee@communityvoice.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'employee'),
    ('Sarah Employee', 'employee2@communityvoice.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'employee'),
    ('Alice Smith', 'alice@example.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'citizen'),
    ('Bob Johnson', 'bob@example.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'citizen'),
    ('Carol Williams', 'carol@example.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'citizen'),
    ('David Brown', 'david@example.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'citizen'),
    ('Emma Davis', 'emma@example.com', '$2y$10$60asGJMIU6JZ9z8W4G7KS.5buG/WK5M1yY60k.fOk9zw2wN2EU4kq', 'citizen');

-- =============================================
-- Insert Categories
-- =============================================
INSERT INTO categories (name) VALUES
    ('Environmental'),
    ('Educational'),
    ('Healthcare'),
    ('Transportation'),
    ('Public Services'),
    ('Infrastructure'),
    ('Technology'),
    ('Recreation');

-- =============================================
-- Insert Suggestions
-- =============================================
INSERT INTO suggestions (user_id, title, description, category_id, status, created_at) VALUES
(4, 'Install Solar Panels in Public Parks', 'We should install solar panels in all public parks to provide clean energy for lighting and facilities.', 1, 'pending', '2025-01-15 10:30:00'),
(5, 'Build More Public Libraries', 'Our city needs more public libraries in residential areas.', 2, 'reviewed', '2025-01-20 14:20:00'),
(4, 'Create Bike Lanes on Main Streets', 'Adding dedicated bike lanes on main streets would encourage cycling.', 4, 'forwarded', '2025-02-05 09:15:00'),
(6, 'Expand Community Health Clinics', 'We need more community health clinics in underserved areas.', 3, 'pending', '2025-02-10 11:45:00'),
(7, 'Improve Waste Recycling Program', 'The current recycling program is limited. We need more recycling bins.', 1, 'pending', '2025-02-15 16:00:00'),
(5, 'Free WiFi in Public Spaces', 'Providing free WiFi in parks and libraries would help students.', 7, 'reviewed', '2025-02-20 13:30:00'),
(8, 'Renovate Old School Buildings', 'Several school buildings are outdated and need renovation.', 2, 'pending', '2025-03-01 08:00:00'),
(4, 'Build Community Garden Spaces', 'Community gardens would promote urban farming and social connection.', 1, 'pending', '2025-03-05 10:45:00'),
(6, 'Increase Public Transportation Frequency', 'Buses should run more frequently during peak hours.', 4, 'forwarded', '2025-03-10 07:30:00'),
(7, 'Create Youth Recreation Center', 'We need a recreation center for youth with sports and art facilities.', 8, 'pending', '2025-03-15 15:20:00'),
(5, 'Install More Street Lights', 'Many residential streets are poorly lit at night.', 6, 'pending', '2025-03-20 18:00:00'),
(8, 'Launch Mobile Health Service', 'A mobile health service could reach remote residents.', 3, 'reviewed', '2025-03-25 12:00:00'),
(4, 'Improve Road Maintenance', 'Many roads have potholes. A maintenance schedule is needed.', 6, 'rejected', '2025-04-01 09:30:00'),
(6, 'Online Portal for City Services', 'Create an online portal for residents to access city services.', 7, 'pending', '2025-04-05 11:00:00'),
(7, 'Plant More Trees in Urban Areas', 'Increasing tree coverage will improve air quality and aesthetics.', 1, 'pending', '2025-04-10 14:15:00');

-- =============================================
-- Insert Votes (cleaned)
-- =============================================
INSERT INTO votes (user_id, suggestion_id, created_at) VALUES
-- Suggestion 1
(5, 1, '2025-01-15 11:00:00'),
(6, 1, '2025-01-15 12:30:00'),
(7, 1, '2025-01-16 09:00:00'),
(8, 1, '2025-01-16 14:00:00'),

-- Suggestion 2
(4, 2, '2025-01-20 15:00:00'),
(6, 2, '2025-01-21 10:00:00'),
(7, 2, '2025-01-21 11:30:00'),
(8, 2, '2025-01-22 08:45:00'),
(5, 2, '2025-01-22 16:20:00'),

-- Suggestion 3
(5, 3, '2025-02-05 10:00:00'),
(6, 3, '2025-02-05 11:15:00'),
(7, 3, '2025-02-05 13:45:00'),
(8, 3, '2025-02-06 09:30:00'),
(4, 3, '2025-02-06 15:00:00'),

-- Suggestion 4
(4, 4, '2025-02-10 12:00:00'),
(5, 4, '2025-02-10 14:30:00'),
(8, 4, '2025-02-11 09:00:00'),

-- Suggestion 5
(4, 5, '2025-02-15 17:00:00'),
(6, 5, '2025-02-16 10:30:00'),
(8, 5, '2025-02-16 13:00:00'),
(5, 5, '2025-02-17 11:00:00'),
(7, 5, '2025-02-17 15:45:00'),

-- Suggestion 6
(4, 6, '2025-02-20 14:00:00'),
(7, 6, '2025-02-21 09:30:00'),
(8, 6, '2025-02-21 11:00:00'),

-- Suggestion 7
(5, 7, '2025-03-01 09:00:00'),
(6, 7, '2025-03-01 10:30:00'),

-- Suggestion 8
(5, 8, '2025-03-05 11:30:00'),
(6, 8, '2025-03-05 13:00:00'),
(7, 8, '2025-03-05 15:30:00'),
(8, 8, '2025-03-06 08:45:00'),
(4, 8, '2025-03-06 14:00:00'),

-- Suggestion 9
(4, 9, '2025-03-10 08:00:00'),
(5, 9, '2025-03-10 09:15:00'),
(7, 9, '2025-03-10 11:30:00'),
(8, 9, '2025-03-11 07:45:00'),

-- Suggestion 10
(4, 10, '2025-03-15 16:00:00'),
(5, 10, '2025-03-16 09:00:00'),
(6, 10, '2025-03-16 11:30:00'),
(8, 10, '2025-03-16 14:00:00'),

-- Suggestion 15
(4, 15, '2025-04-10 15:00:00'),
(5, 15, '2025-04-10 16:30:00'),
(6, 15, '2025-04-11 09:00:00'),
(7, 15, '2025-04-11 10:30:00'),
(8, 15, '2025-04-11 13:00:00');

-- =============================================
-- End of Database Schema
-- =============================================
