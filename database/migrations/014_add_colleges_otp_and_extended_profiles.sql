-- Migration 014: AICTE Colleges, OTP Verification, Google Auth & Extended Career Profiles
-- Strictly additive - ensures full backward compatibility and zero data loss

-- 1. Master Colleges Directory (AICTE / UGC / National Indian Colleges)
CREATE TABLE IF NOT EXISTS `colleges` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `code` VARCHAR(50) NULL,
    `state` VARCHAR(100) NULL,
    `city` VARCHAR(100) NULL,
    `type` VARCHAR(50) NOT NULL DEFAULT 'Engineering',
    `is_verified` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_colleges_name` (`name`),
    KEY `idx_colleges_state` (`state`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Add columns to users table
ALTER TABLE `users`
    ADD COLUMN IF NOT EXISTS `phone` VARCHAR(20) NULL AFTER `email`,
    ADD COLUMN IF NOT EXISTS `is_email_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `phone`,
    ADD COLUMN IF NOT EXISTS `is_phone_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_email_verified`,
    ADD COLUMN IF NOT EXISTS `google_id` VARCHAR(255) NULL AFTER `is_phone_verified`,
    ADD COLUMN IF NOT EXISTS `avatar_url` VARCHAR(500) NULL AFTER `google_id`,
    ADD COLUMN IF NOT EXISTS `college_id` INT UNSIGNED NULL AFTER `avatar_url`,
    ADD COLUMN IF NOT EXISTS `college_name` VARCHAR(255) NULL AFTER `college_id`;

-- 3. OTP Verification System
CREATE TABLE IF NOT EXISTS `otp_verifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NULL,
    `type` ENUM('email', 'phone') NOT NULL,
    `target` VARCHAR(255) NOT NULL,
    `otp_code` VARCHAR(10) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `is_used` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_otp_target_code` (`target`, `otp_code`),
    KEY `idx_otp_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Extended Student Education Records
CREATE TABLE IF NOT EXISTS `student_educations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `degree` VARCHAR(100) NOT NULL,
    `field_of_study` VARCHAR(150) NOT NULL,
    `institution_name` VARCHAR(255) NOT NULL,
    `start_year` INT UNSIGNED NULL,
    `end_year` INT UNSIGNED NULL,
    `grade_or_cgpa` VARCHAR(50) NULL,
    `is_current` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_student_educations_student` (`student_id`),
    CONSTRAINT `fk_student_educations_user` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Extended Student Work Experience & Internships
CREATE TABLE IF NOT EXISTS `student_experiences` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `job_title` VARCHAR(150) NOT NULL,
    `company_name` VARCHAR(200) NOT NULL,
    `employment_type` ENUM('Full-time', 'Part-time', 'Internship', 'Freelance', 'Contract') NOT NULL DEFAULT 'Internship',
    `location` VARCHAR(150) NULL,
    `start_date` DATE NULL,
    `end_date` DATE NULL,
    `is_current` TINYINT(1) NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_student_experiences_student` (`student_id`),
    CONSTRAINT `fk_student_experiences_user` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Student Technical Projects
CREATE TABLE IF NOT EXISTS `student_projects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `tech_stack` VARCHAR(255) NULL,
    `project_url` VARCHAR(500) NULL,
    `github_url` VARCHAR(500) NULL,
    `description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_student_projects_student` (`student_id`),
    CONSTRAINT `fk_student_projects_user` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Student Certifications
CREATE TABLE IF NOT EXISTS `student_certifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `issuing_org` VARCHAR(200) NOT NULL,
    `issue_year` INT UNSIGNED NULL,
    `issue_date` DATE NULL,
    `credential_url` VARCHAR(500) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_student_certifications_student` (`student_id`),
    CONSTRAINT `fk_student_certifications_user` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Add extensions to student_profiles, employer_profiles, and college_profiles
ALTER TABLE `student_profiles`
    ADD COLUMN IF NOT EXISTS `headline` VARCHAR(255) NULL AFTER `user_id`,
    ADD COLUMN IF NOT EXISTS `github_url` VARCHAR(500) NULL AFTER `portfolio_url`,
    ADD COLUMN IF NOT EXISTS `linkedin_url` VARCHAR(500) NULL AFTER `github_url`,
    ADD COLUMN IF NOT EXISTS `bio` TEXT NULL AFTER `skills`,
    ADD COLUMN IF NOT EXISTS `cgpa` VARCHAR(20) NULL AFTER `education`,
    ADD COLUMN IF NOT EXISTS `graduation_year` INT UNSIGNED NULL AFTER `cgpa`,
    ADD COLUMN IF NOT EXISTS `onboarding_phase` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS `is_onboarded` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `employer_profiles`
    ADD COLUMN IF NOT EXISTS `cin_or_gstin` VARCHAR(50) NULL AFTER `company_name`,
    ADD COLUMN IF NOT EXISTS `founded_year` INT UNSIGNED NULL AFTER `employee_count`,
    ADD COLUMN IF NOT EXISTS `tech_stack` TEXT NULL AFTER `company_desc`,
    ADD COLUMN IF NOT EXISTS `hiring_contact_phone` VARCHAR(20) NULL AFTER `website`,
    ADD COLUMN IF NOT EXISTS `is_verified_company` TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE `college_profiles`
    ADD COLUMN IF NOT EXISTS `aicte_code` VARCHAR(50) NULL AFTER `college_name`,
    ADD COLUMN IF NOT EXISTS `affiliation_university` VARCHAR(255) NULL AFTER `aicte_code`,
    ADD COLUMN IF NOT EXISTS `tpo_name` VARCHAR(100) NULL AFTER `contact_person`,
    ADD COLUMN IF NOT EXISTS `tpo_email` VARCHAR(255) NULL AFTER `tpo_name`,
    ADD COLUMN IF NOT EXISTS `tpo_phone` VARCHAR(20) NULL AFTER `tpo_email`,
    ADD COLUMN IF NOT EXISTS `placement_record_summary` TEXT NULL;

-- 9. Seed AICTE / NIRF / National Top Colleges List
INSERT IGNORE INTO `colleges` (`name`, `code`, `state`, `city`, `type`) VALUES
('Indian Institute of Technology Bombay (IIT Bombay)', 'IITB', 'Maharashtra', 'Mumbai', 'IIT'),
('Indian Institute of Technology Delhi (IIT Delhi)', 'IITD', 'Delhi', 'New Delhi', 'IIT'),
('Indian Institute of Technology Madras (IIT Madras)', 'IITM', 'Tamil Nadu', 'Chennai', 'IIT'),
('Indian Institute of Technology Kharagpur (IIT Kharagpur)', 'IITKGP', 'West Bengal', 'Kharagpur', 'IIT'),
('Indian Institute of Technology Kanpur (IIT Kanpur)', 'IITK', 'Uttar Pradesh', 'Kanpur', 'IIT'),
('Indian Institute of Technology Roorkee (IIT Roorkee)', 'IITR', 'Uttarakhand', 'Roorkee', 'IIT'),
('Indian Institute of Technology Guwahati (IIT Guwahati)', 'IITG', 'Assam', 'Guwahati', 'IIT'),
('Indian Institute of Technology Hyderabad (IIT Hyderabad)', 'IITH', 'Telangana', 'Hyderabad', 'IIT'),
('National Institute of Technology Tiruchirappalli (NIT Trichy)', 'NITT', 'Tamil Nadu', 'Tiruchirappalli', 'NIT'),
('National Institute of Technology Karnataka (NIT Surathkal)', 'NITK', 'Karnataka', 'Surathkal', 'NIT'),
('National Institute of Technology Warangal (NIT Warangal)', 'NITW', 'Telangana', 'Warangal', 'NIT'),
('National Institute of Technology Calicut (NIT Calicut)', 'NITC', 'Kerala', 'Calicut', 'NIT'),
('National Institute of Technology Rourkela (NIT Rourkela)', 'NITRKL', 'Odisha', 'Rourkela', 'NIT'),
('Birla Institute of Technology and Science, Pilani (BITS Pilani)', 'BITS-P', 'Rajasthan', 'Pilani', 'Deemed/Private'),
('BITS Pilani - Goa Campus', 'BITS-G', 'Goa', 'Goa', 'Deemed/Private'),
('BITS Pilani - Hyderabad Campus', 'BITS-H', 'Telangana', 'Hyderabad', 'Deemed/Private'),
('Vellore Institute of Technology (VIT)', 'VIT-V', 'Tamil Nadu', 'Vellore', 'Deemed/Private'),
('College of Engineering Pune (COEP Technological University)', 'COEP', 'Maharashtra', 'Pune', 'Autonomous/Govt'),
('Veermata Jijabai Technological Institute (VJTI)', 'VJTI', 'Maharashtra', 'Mumbai', 'Autonomous/Govt'),
('Sardar Patel Institute of Technology (SPIT)', 'SPIT', 'Maharashtra', 'Mumbai', 'Autonomous'),
('Delhi Technological University (DTU)', 'DTU', 'Delhi', 'Delhi', 'State University'),
('Netaji Subhas University of Technology (NSUT)', 'NSUT', 'Delhi', 'Delhi', 'State University'),
('Indraprastha Institute of Information Technology Delhi (IIIT Delhi)', 'IIITD', 'Delhi', 'Delhi', 'State University'),
('International Institute of Information Technology Hyderabad (IIIT Hyderabad)', 'IIITH', 'Telangana', 'Hyderabad', 'Autonomous'),
('International Institute of Information Technology Bangalore (IIIT Bangalore)', 'IIITB', 'Karnataka', 'Bangalore', 'Autonomous'),
('RV College of Engineering (RVCE)', 'RVCE', 'Karnataka', 'Bangalore', 'Autonomous'),
('BMS College of Engineering (BMSCE)', 'BMSCE', 'Karnataka', 'Bangalore', 'Autonomous'),
('PES University', 'PESU', 'Karnataka', 'Bangalore', 'Private'),
('PSG College of Technology', 'PSGCT', 'Tamil Nadu', 'Coimbatore', 'Autonomous'),
('Thiagarajar College of Engineering', 'TCE', 'Tamil Nadu', 'Madurai', 'Autonomous'),
('College of Engineering, Guindy (Anna University)', 'CEG', 'Tamil Nadu', 'Chennai', 'University Dept'),
('Jadavpur University (Faculty of Engineering & Tech)', 'JU', 'West Bengal', 'Kolkata', 'State University'),
('Manipal Institute of Technology (MIT Manipal)', 'MIT-M', 'Karnataka', 'Manipal', 'Deemed/Private'),
('Thapar Institute of Engineering and Technology', 'TIET', 'Punjab', 'Patiala', 'Deemed/Private'),
('SRM Institute of Science and Technology', 'SRM', 'Tamil Nadu', 'Chennai', 'Deemed/Private'),
('Amity University', 'AMITY', 'Uttar Pradesh', 'Noida', 'Private'),
('Kalinga Institute of Industrial Technology (KIIT)', 'KIIT', 'Odisha', 'Bhubaneswar', 'Deemed/Private'),
('Siksha \'O\' Anusandhan (SOA)', 'SOA', 'Odisha', 'Bhubaneswar', 'Deemed/Private'),
('Vishwakarma Institute of Technology (VIT Pune)', 'VIT-P', 'Maharashtra', 'Pune', 'Autonomous'),
('Pimpri Chinchwad College of Engineering (PCCOE)', 'PCCOE', 'Maharashtra', 'Pune', 'Autonomous'),
('Government College of Engineering, Aurangabad', 'GECA', 'Maharashtra', 'Aurangabad', 'Govt'),
('Harcourt Butler Technical University (HBTU)', 'HBTU', 'Uttar Pradesh', 'Kanpur', 'State University'),
('Institute of Engineering and Technology (IET Lucknow)', 'IETL', 'Uttar Pradesh', 'Lucknow', 'Govt'),
('LD College of Engineering', 'LDCE', 'Gujarat', 'Ahmedabad', 'Govt'),
('Nirma University (Institute of Technology)', 'NIRMA', 'Gujarat', 'Ahmedabad', 'Private'),
('Punjab Engineering College (PEC)', 'PEC', 'Chandigarh', 'Chandigarh', 'Deemed/Govt'),
('National Institute of Industrial Engineering (IIM Mumbai)', 'IIM-M', 'Maharashtra', 'Mumbai', 'National'),
('Symbiosis Institute of Technology (SIT Pune)', 'SIT', 'Maharashtra', 'Pune', 'Deemed/Private'),
('MIT World Peace University (MIT-WPU)', 'MITWPU', 'Maharashtra', 'Pune', 'Private'),
('Shiv Nadar University', 'SNU', 'Uttar Pradesh', 'Greater Noida', 'Private'),
('Ashoka University', 'ASHOKA', 'Haryana', 'Sonipat', 'Private');
