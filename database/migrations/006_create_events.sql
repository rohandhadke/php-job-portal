-- Migration 006: Events
-- College/institute/employer-organized events with department targeting

CREATE TABLE IF NOT EXISTS `events` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `organizer_id` INT UNSIGNED NOT NULL,
    `organizer_type` ENUM('college', 'institute', 'employer') NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `event_type` VARCHAR(100) NULL COMMENT 'tech fest, seminar, webinar, workshop, placement drive, alumni meet, etc.',
    `mode` ENUM('online', 'offline') NOT NULL DEFAULT 'offline',
    `venue` VARCHAR(255) NULL,
    `meeting_link` VARCHAR(500) NULL,
    `start_at` DATETIME NOT NULL,
    `end_at` DATETIME NOT NULL,
    `registration_deadline` DATETIME NULL,
    `capacity` INT UNSIGNED NULL COMMENT 'NULL means unlimited',
    `banner_path` VARCHAR(500) NULL,
    `status` ENUM('pending', 'approved', 'rejected', 'active') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_events_organizer_id` (`organizer_id`),
    KEY `idx_events_status` (`status`),
    KEY `idx_events_start_at` (`start_at`),
    KEY `idx_events_organizer_type` (`organizer_type`),
    CONSTRAINT `fk_events_organizer_id` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `event_registrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `event_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_event_registrations_event_student` (`event_id`, `student_id`),
    KEY `idx_event_registrations_student_id` (`student_id`),
    CONSTRAINT `fk_event_registrations_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_event_registrations_student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Many-to-many: events <-> departments (targeting specific academic backgrounds)
CREATE TABLE IF NOT EXISTS `event_departments` (
    `event_id` INT UNSIGNED NOT NULL,
    `department_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`event_id`, `department_id`),
    KEY `idx_event_departments_department_id` (`department_id`),
    CONSTRAINT `fk_event_departments_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_event_departments_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
