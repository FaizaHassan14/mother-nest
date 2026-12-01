-- =====================================================
-- Mother Nest - Database Schema (PHP version)
-- Maternal Health Appointment Management System (Kenya)
-- Roles: mother, doctor, admin
-- Import this file FIRST, then database/seed.sql
-- No change was needed for MariaDB/XAMPP: there are no
-- CHECK clauses in this schema, so it imports as it is.
-- =====================================================

CREATE DATABASE IF NOT EXISTS mother_nest
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mother_nest;

-- -----------------------------------------------------
-- 1. Facilities (clinics / hospitals)
-- -----------------------------------------------------
CREATE TABLE facilities (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  location      VARCHAR(200) NOT NULL,
  phone         VARCHAR(20),
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 2. Users (all three roles share this table)
-- role: 'mother' | 'doctor' | 'admin'
-- -----------------------------------------------------
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  phone         VARCHAR(20)  NOT NULL UNIQUE,          -- primary login for mothers
  email         VARCHAR(120) UNIQUE,                   -- optional / used by staff
  password_hash VARCHAR(255) NOT NULL,                 -- bcrypt hashes only, never plain text
  role          ENUM('mother','doctor','admin') NOT NULL,
  facility_id   INT UNSIGNED NULL,                     -- doctors & admins linked to a facility
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  last_login    TIMESTAMP NULL,
  FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 3. Mother profile (extra details)
-- -----------------------------------------------------
CREATE TABLE mother_profiles (
  user_id               INT UNSIGNED PRIMARY KEY,
  expected_delivery     DATE NULL,
  sms_reminders         TINYINT(1) NOT NULL DEFAULT 1,
  blood_group           VARCHAR(5) NULL,
  emergency_contact     VARCHAR(20) NULL,
  notes                 TEXT NULL,                      -- internal admin notes
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 4. Appointments (ANC visits)
-- -----------------------------------------------------
CREATE TABLE appointments (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mother_id     INT UNSIGNED NOT NULL,
  facility_id   INT UNSIGNED NOT NULL,
  doctor_id     INT UNSIGNED NULL,                     -- assigned doctor (optional)
  visit_date    DATE NOT NULL,
  visit_time    TIME NOT NULL DEFAULT '09:00:00',
  visit_type    VARCHAR(40) DEFAULT 'ANC',             -- ANC 1, ANC 2, ANC 3, etc.
  status        ENUM('scheduled','attended','missed','cancelled','rescheduled')
                NOT NULL DEFAULT 'scheduled',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (mother_id)   REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (facility_id) REFERENCES facilities(id),
  FOREIGN KEY (doctor_id)   REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_mother_date (mother_id, visit_date),
  INDEX idx_facility_status (facility_id, status)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 5. Notes from mother to doctor
-- -----------------------------------------------------
CREATE TABLE mother_notes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mother_id     INT UNSIGNED NOT NULL,
  doctor_id     INT UNSIGNED NULL,                     -- null = any doctor at her facility
  appointment_id INT UNSIGNED NULL,                    -- optional link to a visit
  message       TEXT NOT NULL,
  is_emergency  TINYINT(1) NOT NULL DEFAULT 0,         -- 1 = pain / emergency alert
  is_read       TINYINT(1) NOT NULL DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  read_at       TIMESTAMP NULL,
  FOREIGN KEY (mother_id)      REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id)      REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
  INDEX idx_unread_emergency (is_read, is_emergency)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 6. Doctor notes after a visit
-- -----------------------------------------------------
CREATE TABLE doctor_notes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT UNSIGNED NOT NULL,
  doctor_id     INT UNSIGNED NOT NULL,
  note          TEXT NOT NULL,
  next_visit_advice VARCHAR(255) NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id)      REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 7. Educational videos (preparation for baby)
-- -----------------------------------------------------
CREATE TABLE educational_videos (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(150) NOT NULL,
  description   TEXT,
  youtube_id    VARCHAR(20) NOT NULL,                  -- YouTube video ID, e.g. mB8viTE4RHM
  category      VARCHAR(60) DEFAULT 'General',         -- Nutrition, Labour, Newborn care...
  duration_min  SMALLINT UNSIGNED NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  sort_order    INT NOT NULL DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 8. SMS reminder log (for future live SMS)
-- -----------------------------------------------------
CREATE TABLE sms_logs (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mother_id     INT UNSIGNED NOT NULL,
  appointment_id INT UNSIGNED NULL,
  phone         VARCHAR(20) NOT NULL,
  message       VARCHAR(320) NOT NULL,
  status        ENUM('queued','sent','failed') DEFAULT 'queued',
  sent_at       TIMESTAMP NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (mother_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Useful views for dashboards
-- -----------------------------------------------------
CREATE OR REPLACE VIEW v_missed_visits AS
SELECT
  a.id AS appointment_id,
  u.full_name AS mother_name,
  u.phone,
  a.visit_date,
  a.visit_time,
  a.visit_type,
  f.name AS facility_name,
  DATEDIFF(CURDATE(), a.visit_date) AS days_overdue
FROM appointments a
JOIN users u ON u.id = a.mother_id
JOIN facilities f ON f.id = a.facility_id
WHERE a.status = 'missed'
ORDER BY a.visit_date ASC;

CREATE OR REPLACE VIEW v_unread_emergency_notes AS
SELECT
  n.id,
  u.full_name AS mother_name,
  u.phone,
  n.message,
  n.created_at,
  f.name AS facility_name
FROM mother_notes n
JOIN users u ON u.id = n.mother_id
LEFT JOIN users d ON d.id = n.doctor_id
LEFT JOIN facilities f ON f.id = d.facility_id
WHERE n.is_emergency = 1 AND n.is_read = 0
ORDER BY n.created_at DESC;
