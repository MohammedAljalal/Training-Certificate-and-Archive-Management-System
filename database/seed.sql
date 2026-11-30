-- =============================================================
-- CertiArchive Demo Seed Data
-- Run AFTER schema.sql
-- =============================================================

USE `certiarchive_db`;

-- ----------------------------------------------------------------
-- Users  (passwords are verified bcrypt hashes)
-- admin@certiarchive.test   → Admin@2026
-- participant passwords      → Pass@2026
-- ----------------------------------------------------------------
INSERT INTO `users` (`full_name`, `email`, `password_hash`, `role`, `is_active`) VALUES
('System Administrator',  'admin@certiarchive.test',    '$2y$12$rJWkXOuQOaFuGQt1thK9beiR.bU7fjjTZcat1fm2VvfTGlRBdQnge', 'admin',       1),
('Ahmed Al-Rashidi',      'ahmed.rashidi@example.com',  '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant',  1),
('Sara Al-Zahrani',       'sara.zahrani@example.com',   '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant',  1),
('Mohammed Al-Otaibi',    'mohammed.otaibi@example.com','$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant',  1),
('Fatima Al-Ghamdi',      'fatima.ghamdi@example.com',  '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant',  1),
('Khalid Al-Harbi',       'khalid.harbi@example.com',   '$2y$12$C1j/eCaYrug9a9O6kfMEZu45aU7EcCC.pE1a8Aul3j/1vf9Tj1Dx6', 'participant',  1);

-- ----------------------------------------------------------------
-- Participants
-- ----------------------------------------------------------------
INSERT INTO `participants` (`user_id`, `participant_code`, `phone`, `organization`) VALUES
(2, 'PART-2026-0001', '+966-55-100-0001', 'Ministry of Education'),
(3, 'PART-2026-0002', '+966-55-100-0002', 'University of Tabuk'),
(4, 'PART-2026-0003', '+966-55-100-0003', 'Saudi Aramco'),
(5, 'PART-2026-0004', '+966-55-100-0004', 'Ministry of Health'),
(6, 'PART-2026-0005', '+966-55-100-0005', 'KACST');

-- ----------------------------------------------------------------
-- Courses
-- ----------------------------------------------------------------
INSERT INTO `courses` (`course_code`, `title`, `description`, `start_date`, `end_date`, `status`) VALUES
('CRS-2026-001', 'Advanced Web Technology',
 'Comprehensive course covering modern PHP, MySQL, JavaScript, and security best practices for building enterprise-grade web applications.',
 '2026-09-01', '2026-11-30', 'completed'),

('CRS-2026-002', 'Database Design and Administration',
 'In-depth study of relational database design, normalization, indexing, query optimization, and database administration with MySQL.',
 '2026-10-01', '2026-12-15', 'active'),

('CRS-2026-003', 'Cybersecurity Fundamentals',
 'Introduction to information security principles, threat modeling, vulnerability assessment, and secure coding practices.',
 '2026-11-01', '2027-01-31', 'active'),

('CRS-2026-004', 'Project Management Professional',
 'Covering PMI methodologies, agile frameworks, risk management, and effective project leadership for technology projects.',
 '2027-01-15', '2027-03-15', 'upcoming'),

('CRS-2026-005', 'Data Analysis with Python',
 'Practical data analysis using Python, pandas, matplotlib, and statistical methods for business intelligence.',
 '2026-08-01', '2026-10-31', 'completed');

-- ----------------------------------------------------------------
-- Enrollments
-- ----------------------------------------------------------------
INSERT INTO `enrollments` (`participant_id`, `course_id`, `status`, `enrolled_at`, `completed_at`) VALUES
(1, 1, 'completed', '2026-09-01 08:00:00', '2026-11-30 17:00:00'),
(2, 1, 'completed', '2026-09-01 08:00:00', '2026-11-30 17:00:00'),
(3, 1, 'completed', '2026-09-02 09:00:00', '2026-11-30 17:00:00'),
(4, 1, 'in_progress','2026-09-05 10:00:00', NULL),
(5, 1, 'registered', '2026-09-10 11:00:00', NULL),
(1, 2, 'in_progress','2026-10-01 08:00:00', NULL),
(2, 2, 'registered', '2026-10-05 09:00:00', NULL),
(3, 3, 'registered', '2026-11-01 08:00:00', NULL),
(1, 5, 'completed', '2026-08-01 08:00:00', '2026-10-31 17:00:00'),
(4, 5, 'completed', '2026-08-02 09:00:00', '2026-10-31 17:00:00');

-- ----------------------------------------------------------------
-- Certificates  (for completed enrollments only)
-- ----------------------------------------------------------------
INSERT INTO `certificates`
    (`enrollment_id`, `certificate_number`, `completion_date`, `issued_at`, `status`, `pdf_path`, `created_by`)
VALUES
(1,  'CERT-2026-A1B2C3', '2026-11-30', '2026-11-30 18:00:00', 'valid',    NULL, 1),
(2,  'CERT-2026-D4E5F6', '2026-11-30', '2026-11-30 18:05:00', 'valid',    NULL, 1),
(3,  'CERT-2026-G7H8I9', '2026-11-30', '2026-11-30 18:10:00', 'valid',    NULL, 1),
(9,  'CERT-2026-J0K1L2', '2026-10-31', '2026-10-31 18:00:00', 'valid',    NULL, 1),
(10, 'CERT-2026-M3N4O5', '2026-10-31', '2026-10-31 18:05:00', 'revoked',  NULL, 1);

-- Archive the revoked certificate for demonstration
UPDATE `certificates` SET `archived_at` = '2026-11-15 10:00:00' WHERE `certificate_number` = 'CERT-2026-M3N4O5';

-- ----------------------------------------------------------------
-- Activity Logs
-- ----------------------------------------------------------------
INSERT INTO `activity_logs` (`user_id`, `action`, `entity_type`, `entity_id`, `description`) VALUES
(1, 'login',               'user',        1,  'Administrator logged in'),
(1, 'create',              'course',      1,  'Created course: Advanced Web Technology'),
(1, 'create',              'course',      2,  'Created course: Database Design and Administration'),
(1, 'create',              'participant', 1,  'Registered participant: Ahmed Al-Rashidi'),
(1, 'create',              'enrollment',  1,  'Enrolled Ahmed Al-Rashidi in Advanced Web Technology'),
(1, 'update',              'enrollment',  1,  'Marked enrollment #1 as completed'),
(1, 'generate_certificate','certificate', 1,  'Generated certificate CERT-2026-A1B2C3'),
(1, 'generate_certificate','certificate', 2,  'Generated certificate CERT-2026-D4E5F6'),
(1, 'revoke',              'certificate', 5,  'Revoked certificate CERT-2026-M3N4O5'),
(1, 'archive',             'certificate', 5,  'Archived certificate CERT-2026-M3N4O5');
