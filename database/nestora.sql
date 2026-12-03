-- database/nestora.sql
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin -> Import).
-- It creates the database, the tables and some sample data.
-- WARNING: importing again deletes the old data and starts fresh.

CREATE DATABASE IF NOT EXISTS nestora;
USE nestora;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

-- Students and the admin
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    phone      VARCHAR(20),
    password   VARCHAR(255) NOT NULL,
    role       ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hostel rooms
CREATE TABLE rooms (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    hostel_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20)  NOT NULL,
    room_type   ENUM('single','bedsitter','one-bedroom','two-bedroom') NOT NULL,
    location    VARCHAR(100) NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    description TEXT,
    status      ENUM('available','booked') NOT NULL DEFAULT 'available',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings made by students
CREATE TABLE bookings (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    room_id        INT NOT NULL,
    move_in_date   DATE NOT NULL,
    months         INT NOT NULL,
    total_amount   DECIMAL(10,2) NOT NULL,
    status         ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
    payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Complaints from students
CREATE TABLE complaints (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    subject    VARCHAR(150) NOT NULL,
    message    TEXT NOT NULL,
    status     ENUM('open','resolved') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Messages from the Contact page
CREATE TABLE messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    phone      VARCHAR(20),
    subject    VARCHAR(100) NOT NULL,
    message    TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- SAMPLE DATA ----------
-- Admin login:   admin@nestora.com   / admin123
-- Student login: student@nestora.com / student123
INSERT INTO users (full_name, email, phone, password, role) VALUES
('NESTORA Admin', 'admin@nestora.com',   '0700000000', '$2y$10$tfbnjTBTyF.zMduJQzs5IuuvwsSAkCrgsuGWGAMSCj4arj2Rc8Di6', 'admin'),
('Demo Student',  'student@nestora.com', '0711111111', '$2y$10$Ti428KJOok1NTtQh/aZRy.XESHR2lYYSOotEmEENaElgwvL20CRZC',  'student');

INSERT INTO rooms (hostel_name, room_number, room_type, location, price, description) VALUES
('Sunrise Hostel', 'A1', 'single',      'Kibabii Main', 3500,  'Private room for one student with a bed, table and shared bathroom.'),
('Sunrise Hostel', 'A2', 'single',      'Kibabii Main', 3800,  'Private room with a window and good lighting. Shared bathroom.'),
('Sunrise Hostel', 'B1', 'bedsitter',   'Kibabii Main', 5000,  'Self-contained room with a sleeping area, small kitchen corner and own bathroom.'),
('Green Court',    'B4', 'bedsitter',   'Kibabii Town', 5500,  'Self-contained bedsitter with tiled floor and 24-hour water.'),
('Green Court',    'C1', 'one-bedroom', 'Kibabii Town', 7500,  'Separate bedroom, living room and kitchen. Good for one or two students.'),
('Green Court',    'C2', 'one-bedroom', 'Kibabii Town', 8000,  'Spacious one-bedroom with a balcony and secure parking.'),
('Palm View',      'D1', 'two-bedroom', 'Kibabii Main', 11000, 'Two bedrooms, living room, kitchen and bathroom. Ideal for sharing.'),
('Palm View',      'D2', 'two-bedroom', 'Kibabii Main', 12000, 'Large two-bedroom apartment with Wi-Fi ready and security guard.');
