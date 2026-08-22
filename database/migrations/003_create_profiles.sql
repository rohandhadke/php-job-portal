-- Migration 003: User Profiles
-- 1:1 extension tables keyed to users, keeps the users table lean.
-- college_departments is the M:M linking colleges to departments they offer.

CREATE TABLE IF NOT EXISTS `college_profiles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `college_name` VARCHAR(255) NOT NULL,
    `address` TEXT NULL,
    `location` VARCHAR(255) NULL,
    `website` VARCHAR(500) NULL,
    `logo_path` VARCHAR(500) NULL,
    `contact_person` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_college_profiles_user_id` (`user_id`),
    CONSTRAINT `fk_college_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `student_profiles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `college_id` INT UNSIGNED NULL,
    `department_id` INT UNSIGNED NULL,
    `resume_path` VARCHAR(500) NULL,
    `dob` DATE NULL,
    `education` TEXT NULL,
    `experience_years` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `location` VARCHAR(255) NULL,
    `skills` TEXT NULL,
    `portfolio_url` VARCHAR(500) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_student_profiles_user_id` (`user_id`),
    KEY `idx_student_profiles_department_id` (`department_id`),
    KEY `idx_student_profiles_college_id` (`college_id`),
    CONSTRAINT `fk_student_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_student_profiles_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_student_profiles_college_id` FOREIGN KEY (`college_id`) REFERENCES `college_profiles` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employer_profiles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `company_name` VARCHAR(255) NOT NULL,
    `logo_path` VARCHAR(500) NULL,
    `website` VARCHAR(500) NULL,
    `industry` VARCHAR(255) NULL,
    `company_desc` TEXT NULL,
    `headquarters` VARCHAR(255) NULL,
    `employee_count` VARCHAR(50) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_employer_profiles_user_id` (`user_id`),
    CONSTRAINT `fk_employer_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `institute_profiles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `institute_name` VARCHAR(255) NOT NULL,
    `address` TEXT NULL,
    `location` VARCHAR(255) NULL,
    `website` VARCHAR(500) NULL,
    `logo_path` VARCHAR(500) NULL,
    `description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_institute_profiles_user_id` (`user_id`),
    CONSTRAINT `fk_institute_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Which departments a college offers (M:M)
CREATE TABLE IF NOT EXISTS `college_departments` (
    `college_id` INT UNSIGNED NOT NULL,
    `department_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`college_id`, `department_id`),
    KEY `idx_college_departments_department_id` (`department_id`),
    CONSTRAINT `fk_college_departments_college_id` FOREIGN KEY (`college_id`) REFERENCES `college_profiles` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_college_departments_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
