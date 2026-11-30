-- =============================================================
-- CertiArchive Database Schema
-- Database: certiarchive_db
-- Engine: InnoDB | Charset: utf8mb4
-- =============================================================

CREATE DATABASE IF NOT EXISTS `certiarchive_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `certiarchive_db`;

-- ----------------------------------------------------------------
-- Table: users
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name`     VARCHAR(150) NOT NULL,
    `email`         VARCHAR(191) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role`          ENUM('admin','participant') NOT NULL DEFAULT 'participant',
    `is_active`     TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` DATETIME NULL DEFAULT NULL,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- Table: participants
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `participants` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`          INT UNSIGNED NOT NULL,
    `participant_code` VARCHAR(50)  NOT NULL,
    `phone`            VARCHAR(30)  NULL,
    `organization`     VARCHAR(200) NULL,
    `deleted_at`       DATETIME     NULL DEFAULT NULL,
    `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_participants_user_id`          (`user_id`),
    UNIQUE KEY `uq_participants_participant_code` (`participant_code`),
    KEY `idx_participants_deleted_at` (`deleted_at`),
    CONSTRAINT `fk_participants_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- Table: courses
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `courses` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_code` VARCHAR(50)  NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `description` TEXT         NULL,
    `start_date`  DATE         NOT NULL,
    `end_date`    DATE         NOT NULL,
    `status`      ENUM('upcoming','active','completed','cancelled') NOT NULL DEFAULT 'upcoming',
    `deleted_at`  DATETIME     NULL DEFAULT NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_courses_course_code` (`course_code`),
    KEY `idx_courses_status`     (`status`),
    KEY `idx_courses_deleted_at` (`deleted_at`),
    KEY `idx_courses_start_date` (`start_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- Table: enrollments
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `enrollments` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `participant_id` INT UNSIGNED NOT NULL,
    `course_id`      INT UNSIGNED NOT NULL,
    `status`         ENUM('registered','in_progress','completed','cancelled') NOT NULL DEFAULT 'registered',
    `enrolled_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `completed_at`   DATETIME     NULL DEFAULT NULL,
    `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_enrollments_participant_course` (`participant_id`, `course_id`),
    KEY `idx_enrollments_status`         (`status`),
    KEY `idx_enrollments_course_id`      (`course_id`),
    KEY `idx_enrollments_participant_id` (`participant_id`),
    CONSTRAINT `fk_enrollments_participant_id`
        FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_enrollments_course_id`
        FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- Table: certificates
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `certificates` (
    `id`                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `enrollment_id`      INT UNSIGNED NOT NULL,
    `certificate_number` VARCHAR(50)  NOT NULL,
    `completion_date`    DATE         NOT NULL,
    `issued_at`          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status`             ENUM('valid','revoked') NOT NULL DEFAULT 'valid',
    `archived_at`        DATETIME     NULL DEFAULT NULL,
    `pdf_path`           VARCHAR(500) NULL,
    `created_by`         INT UNSIGNED NOT NULL,
    `created_at`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_certificates_enrollment_id`      (`enrollment_id`),
    UNIQUE KEY `uq_certificates_certificate_number` (`certificate_number`),
    KEY `idx_certificates_status`      (`status`),
    KEY `idx_certificates_archived_at` (`archived_at`),
    KEY `idx_certificates_issued_at`   (`issued_at`),
    CONSTRAINT `fk_certificates_enrollment_id`
        FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_certificates_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- Table: activity_logs
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED NULL,
    `action`      VARCHAR(100) NOT NULL,
    `entity_type` VARCHAR(100) NULL,
    `entity_id`   INT UNSIGNED NULL,
    `description` TEXT         NULL,
    `ip_address`  VARCHAR(45)  NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_logs_user_id`     (`user_id`),
    KEY `idx_activity_logs_entity_type` (`entity_type`),
    KEY `idx_activity_logs_created_at`  (`created_at`),
    CONSTRAINT `fk_activity_logs_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
