-- Migration 007: Courses, Enrollments, Certificates, Study Materials
-- Institute-posted courses with enrollment tracking and certificate generation

CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `institute_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT '0.00 = free course',
    `category_id` INT UNSIGNED NULL,
    `duration` VARCHAR(100) NULL COMMENT 'e.g., "8 weeks", "3 months"',
    `status` ENUM('draft', 'pending', 'approved', 'rejected', 'active', 'archived') NOT NULL DEFAULT 'draft',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_courses_institute_id` (`institute_id`),
    KEY `idx_courses_category_id` (`category_id`),
    KEY `idx_courses_status` (`status`),
    CONSTRAINT `fk_courses_institute_id` FOREIGN KEY (`institute_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_courses_category_id` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_enrollments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `progress_percent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `completed_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_course_enrollments_course_student` (`course_id`, `student_id`),
    KEY `idx_course_enrollments_student_id` (`student_id`),
    CONSTRAINT `fk_course_enrollments_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_course_enrollments_student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `certificates` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `enrollment_id` INT UNSIGNED NOT NULL,
    `certificate_path` VARCHAR(500) NOT NULL,
    `issued_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_certificates_enrollment_id` (`enrollment_id`),
    CONSTRAINT `fk_certificates_enrollment_id` FOREIGN KEY (`enrollment_id`) REFERENCES `course_enrollments` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Study materials: notes, PYQs, video links (Section 6 feature, added per user confirmation)
CREATE TABLE IF NOT EXISTS `study_materials` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `course_id` INT UNSIGNED NULL COMMENT 'NULL for standalone materials not tied to a specific course',
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `material_type` ENUM('notes', 'pyq', 'video', 'document', 'link') NOT NULL DEFAULT 'notes',
    `file_path` VARCHAR(500) NULL,
    `external_url` VARCHAR(500) NULL,
    `uploaded_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_study_materials_course_id` (`course_id`),
    KEY `idx_study_materials_uploaded_by` (`uploaded_by`),
    KEY `idx_study_materials_material_type` (`material_type`),
    CONSTRAINT `fk_study_materials_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_study_materials_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
