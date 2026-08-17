-- Migration 005: Hackathons
-- Hackathon listings and participant registrations/submissions

CREATE TABLE IF NOT EXISTS `hackathons` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `organizer_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `registration_deadline` DATE NULL,
    `prize_pool` VARCHAR(255) NULL,
    `team_size_min` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `team_size_max` TINYINT UNSIGNED NULL,
    `rules` TEXT NULL,
    `status` ENUM('draft', 'pending', 'approved', 'rejected', 'active', 'completed') NOT NULL DEFAULT 'draft',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_hackathons_organizer_id` (`organizer_id`),
    KEY `idx_hackathons_status` (`status`),
    KEY `idx_hackathons_start_date` (`start_date`),
    CONSTRAINT `fk_hackathons_organizer_id` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hackathon_participants` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `hackathon_id` INT UNSIGNED NOT NULL,
    `student_id` INT UNSIGNED NOT NULL,
    `team_name` VARCHAR(255) NULL,
    `submission_link` VARCHAR(500) NULL,
    `score` DECIMAL(5,2) NULL,
    `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_hackathon_participants_hack_student` (`hackathon_id`, `student_id`),
    KEY `idx_hackathon_participants_student_id` (`student_id`),
    CONSTRAINT `fk_hackathon_participants_hackathon_id` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathons` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_hackathon_participants_student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
