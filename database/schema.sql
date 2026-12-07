CREATE DATABASE IF NOT EXISTS explore_saudi
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE explore_saudi;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

-- Each tour record represents one scheduled departure.
CREATE TABLE IF NOT EXISTS tours (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    starts_at DATETIME NOT NULL,
    duration_minutes SMALLINT UNSIGNED NOT NULL,
    price_sar DECIMAL(10,2) NOT NULL,
    capacity SMALLINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tours_starts_at (starts_at),
    CONSTRAINT chk_tours_duration CHECK (duration_minutes > 0),
    CONSTRAINT chk_tours_price CHECK (price_sar >= 0),
    CONSTRAINT chk_tours_capacity CHECK (capacity > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    tour_id INT UNSIGNED NOT NULL,
    guest_count SMALLINT UNSIGNED NOT NULL,
    status ENUM('confirmed', 'cancelled') NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_bookings_user (user_id),
    INDEX idx_bookings_tour_status (tour_id, status),
    CONSTRAINT chk_bookings_guest_count CHECK (guest_count > 0),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_tour FOREIGN KEY (tour_id)
        REFERENCES tours (id) ON DELETE RESTRICT
) ENGINE=InnoDB;
