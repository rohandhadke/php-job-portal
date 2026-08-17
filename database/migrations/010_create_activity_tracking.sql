-- Migration 010: Activity Tracking & Interest Engine
-- Raw activity logs, aggregated interest scores, admin notifications, and trigger rules (Section 8)

-- Raw event trail — grows fast; consider partitioning by month once large
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `action_type` VARCHAR(50) NOT NULL COMMENT 'view, apply, enroll, register, search, bookmark, etc.',
    `entity_type` VARCHAR(50) NOT NULL COMMENT 'job, course, hackathon, event, etc.',
    `entity_id` INT UNSIGNED NULL,
    `meta_json` JSON NULL COMMENT 'Flexible payload: search terms, referrer, category name, etc.',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_logs_user_created` (`user_id`, `created_at`),
    KEY `idx_activity_logs_action_entity` (`action_type`, `entity_type`),
    KEY `idx_activity_logs_created_at` (`created_at`),
    CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Aggregated interest scores per user+category — fast summary without scanning raw logs
CREATE TABLE IF NOT EXISTS `user_interest_scores` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `category` VARCHAR(100) NOT NULL COMMENT 'Category label, e.g., "Web Development Courses", "Backend Jobs"',
    `score` INT NOT NULL DEFAULT 0,
    `last_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_interest_scores_user_category` (`user_id`, `category`),
    KEY `idx_user_interest_scores_score` (`score`),
    CONSTRAINT `fk_user_interest_scores_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin-facing notifications for tracking-worthy events
CREATE TABLE IF NOT EXISTS `admin_notifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type` VARCHAR(50) NOT NULL COMMENT 'enrollment, application, registration, repeated_interest, milestone, etc.',
    `user_id` INT UNSIGNED NULL COMMENT 'The user who triggered the event',
    `message` TEXT NOT NULL,
    `entity_type` VARCHAR(50) NULL,
    `entity_id` INT UNSIGNED NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_admin_notifications_is_read` (`is_read`),
    KEY `idx_admin_notifications_type` (`type`),
    KEY `idx_admin_notifications_created_at` (`created_at`),
    KEY `idx_admin_notifications_user_id` (`user_id`),
    CONSTRAINT `fk_admin_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Configurable rules for which events trigger admin notifications (Section 8.2)
-- Non-devs/admin can adjust thresholds without code changes
CREATE TABLE IF NOT EXISTS `trigger_rules` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `event_type` VARCHAR(50) NOT NULL COMMENT 'Maps to action_type in activity_logs: enroll, apply, register, view, etc.',
    `entity_type` VARCHAR(50) NULL COMMENT 'Optional: restrict rule to specific entity types (course, job, etc.)',
    `threshold` INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Number of occurrences required to trigger',
    `time_window_hours` INT UNSIGNED NULL COMMENT 'Time window for threshold (NULL = always notify, e.g., 24 = 3 views in 24h)',
    `notify_admin` TINYINT(1) NOT NULL DEFAULT 1,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `description` TEXT NULL COMMENT 'Human-readable description of what this rule does',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_trigger_rules_event_entity` (`event_type`, `entity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
