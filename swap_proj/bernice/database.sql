-- ========================================
-- DATABASE
-- ========================================
CREATE DATABASE IF NOT EXISTS bookings_db;
USE bookings_db;

-- ========================================
-- BOOKINGS TABLE (FINAL VERSION)
-- ========================================
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Who made the booking (from login session)
    requester_name VARCHAR(100) NOT NULL,
    requester_role ENUM('student','supervisor','admin') NOT NULL,

    -- What was requested
    facility_id INT NOT NULL,
    facility_location VARCHAR(120) NOT NULL,

    purpose VARCHAR(255) NOT NULL,
    purpose_tag ENUM('normal','urgent') NOT NULL DEFAULT 'normal',

    -- When
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,

    -- Workflow & priority
    priority_score INT NOT NULL DEFAULT 0,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',

    -- Audit / tracking
    original_submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    decided_at DATETIME NULL,
    decided_by VARCHAR(100) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
