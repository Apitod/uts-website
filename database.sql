-- ================================================
-- Database: hotel_claro
-- Untuk UAS Pemrograman Web - Hotel Claro Makassar
-- ================================================

CREATE DATABASE IF NOT EXISTS hotel_claro;
USE hotel_claro;

-- ================================================
-- Tabel Users (untuk login)
-- ================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed: admin / admin123
INSERT INTO users (username, password) VALUES ('admin', 'admin123');

-- ================================================
-- Tabel Bookings (untuk CRUD reservasi)
-- ================================================
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(20) UNIQUE NOT NULL,
    guest_name VARCHAR(100) NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    notes TEXT,
    status ENUM('Confirmed', 'Pending', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

