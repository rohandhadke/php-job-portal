-- Migration 004: Jobs
-- Core job module: categories, skills, jobs, junction tables, applications, saved jobs

CREATE TABLE IF NOT EXISTS `job_categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_job_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `skills` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_skills_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `employer_id` INT UNSIGNED NOT NULL,
    `company_name` VARCHAR(255) NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `requirements` TEXT NULL,
    `category_id` INT UNSIGNED NULL,
    `job_type` ENUM('full-time', 'part-time', 'internship', 'remote', 'contract', 'freelance') NOT NULL DEFAULT 'full-time',
    `salary_range` VARCHAR(100) NULL,
    `salary_min` DECIMAL(12,2) NULL,
    `salary_max` DECIMAL(12,2) NULL,
    `location` VARCHAR(255) NULL,
    `experience_required` VARCHAR(100) NULL,
    `external_apply_url` TEXT NULL,
    `status` ENUM('draft', 'pending', 'active', 'closed', 'expired') NOT NULL DEFAULT 'draft',
    `is_placement_drive` TINYINT(1) NOT NULL DEFAULT 0,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `deadline` DATE NULL,
    `posted_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_jobs_employer_id` (`employer_id`),
    KEY `idx_jobs_status_category` (`status`, `category_id`),
    KEY `idx_jobs_expires_at` (`expires_at`),
    FULLTEXT KEY `ft_jobs_title_description` (`title`, `description`),
    CONSTRAINT `fk_jobs_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_jobs_category_id` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Many-to-many: jobs <-> skills
CREATE TABLE IF NOT EXISTS `job_skills` (
    `job_id` INT UNSIGNED NOT NULL,
    `skill_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`job_id`, `skill_id`),
    KEY `idx_job_skills_skill_id` (`skill_id`),
    CONSTRAINT `fk_job_skills_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_job_skills_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Many-to-many: jobs <-> departments (targeting specific academic backgrounds)
CREATE TABLE IF NOT EXISTS `job_departments` (
    `job_id` INT UNSIGNED NOT NULL,
    `department_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`job_id`, `department_id`),
    KEY `idx_job_departments_department_id` (`department_id`),
    CONSTRAINT `fk_job_departments_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_job_departments_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Job applications with status tracking (Applied → Shortlisted → Interview → Offer/Rejected)
CREATE TABLE IF NOT EXISTS `job_applications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `job_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `resume_path` VARCHAR(500) NULL,
    `cover_note` TEXT NULL,
    `status` ENUM('applied', 'shortlisted', 'interview', 'offer', 'rejected') NOT NULL DEFAULT 'applied',
    `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_job_applications_job_student` (`job_id`, `student_id`),
    KEY `idx_job_applications_student_id` (`student_id`),
    KEY `idx_job_applications_status` (`status`),
    CONSTRAINT `fk_job_applications_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_job_applications_student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Saved/bookmarked jobs (Section 6 feature, added per user confirmation)
CREATE TABLE IF NOT EXISTS `saved_jobs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `job_id` INT UNSIGNED NOT NULL,
    `saved_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_saved_jobs_student_job` (`student_id`, `job_id`),
    KEY `idx_saved_jobs_job_id` (`job_id`),
    CONSTRAINT `fk_saved_jobs_student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_saved_jobs_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
