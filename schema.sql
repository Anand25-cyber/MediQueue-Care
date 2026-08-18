-- Smart Patient Queue & Medicine Reminder System
-- Database Schema SQL Script (Idempotent for Clean phpMyAdmin Import)

CREATE DATABASE IF NOT EXISTS `patient_queue_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `patient_queue_db`;

-- Drop existing tables to avoid Duplicate Entry #1062 errors on re-import
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `patient_visit_history`;
DROP TABLE IF EXISTS `reminder_logs`;
DROP TABLE IF EXISTS `medicine_reminders`;
DROP TABLE IF EXISTS `appointments`;
DROP TABLE IF EXISTS `doctors`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users Table (Patients and Doctors)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('patient', 'doctor') NOT NULL DEFAULT 'patient',
  `phone` VARCHAR(20) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Doctors Table (Additional Info for Doctors)
CREATE TABLE `doctors` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `doctor_name` VARCHAR(100) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `specialization` VARCHAR(150) NOT NULL,
  `room_number` VARCHAR(20) NOT NULL,
  `consultation_fee` DECIMAL(10,2) DEFAULT 50.00,
  `status` ENUM('available', 'busy', 'on_break') DEFAULT 'available',
  `avg_consult_time` INT DEFAULT 10, -- in minutes
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Appointments / Digital Queue Tokens Table
CREATE TABLE `appointments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `token_code` VARCHAR(30) NOT NULL UNIQUE,
  `queue_number` INT NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `symptoms` TEXT DEFAULT NULL,
  `status` ENUM('booked', 'checked_in', 'in_consultation', 'completed', 'cancelled') DEFAULT 'booked',
  `checkin_time` DATETIME DEFAULT NULL,
  `consult_start_time` DATETIME DEFAULT NULL,
  `consult_end_time` DATETIME DEFAULT NULL,
  `prescription_notes` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Medicine Reminders Table
CREATE TABLE `medicine_reminders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `medicine_name` VARCHAR(150) NOT NULL,
  `dosage` VARCHAR(50) NOT NULL,
  `frequency` VARCHAR(50) NOT NULL,
  `reminder_time` TIME NOT NULL,
  `meal_timing` ENUM('before_meal', 'after_meal', 'with_meal') DEFAULT 'after_meal',
  `start_date` DATE NOT NULL,
  `end_date` DATE DEFAULT NULL,
  `status` ENUM('active', 'paused', 'completed') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Reminder Compliance Logs Table
CREATE TABLE `reminder_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reminder_id` INT NOT NULL,
  `scheduled_date` DATE NOT NULL,
  `status` ENUM('taken', 'missed', 'snoozed') DEFAULT 'taken',
  `logged_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`reminder_id`) REFERENCES `medicine_reminders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Patient Completed Visit History Table
CREATE TABLE `patient_visit_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `appointment_id` INT DEFAULT NULL,
  `token_code` VARCHAR(30) NOT NULL,
  `visit_date` DATE NOT NULL,
  `symptoms` TEXT DEFAULT NULL,
  `prescription_notes` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- PRE-LOADED SAMPLE DATA FOR QUICK DEMO & HACKATHON
-- ========================================================

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`) VALUES
(1, 'Dr. Arthur Smith', 'dr.smith@hospital.org', '$2y$10$8.Bq27Qx2FkG4b3Jd.n8e.6vXhWq3P4Q5R6S7T8U9V0W1X2Y3Z4a5', 'doctor', '+1 555-0101'),
(2, 'Dr. Priya Patel', 'dr.patel@hospital.org', '$2y$10$8.Bq27Qx2FkG4b3Jd.n8e.6vXhWq3P4Q5R6S7T8U9V0W1X2Y3Z4a5', 'doctor', '+1 555-0102'),
(3, 'Dr. Robert Chen', 'dr.chen@hospital.org', '$2y$10$8.Bq27Qx2FkG4b3Jd.n8e.6vXhWq3P4Q5R6S7T8U9V0W1X2Y3Z4a5', 'doctor', '+1 555-0103');

INSERT INTO `doctors` (`id`, `user_id`, `doctor_name`, `department`, `specialization`, `room_number`, `consultation_fee`, `status`, `avg_consult_time`) VALUES
(1, 1, 'Dr. Arthur Smith', 'General Medicine', 'Internal Medicine Specialist', 'Room 101 - Block A', 40.00, 'available', 10),
(2, 2, 'Dr. Priya Patel', 'Cardiology', 'Consultant Cardiologist', 'Room 205 - Block B', 75.00, 'available', 15),
(3, 3, 'Dr. Robert Chen', 'Pediatrics', 'Child Healthcare & Neonatologist', 'Room 108 - Block C', 50.00, 'available', 12);

-- Dynamic Tables (appointments, medicine_reminders & reminder_logs populate dynamically when real patients register and book appointments)


