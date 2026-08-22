-- Migration 011: Notifications (user-facing) & Audit Logs
-- User-facing notification inbox + admin audit trail

-- User-facing notification bell (application status, new postings, reminders, announcements)
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `link` VARCHAR(500) NULL COMMENT 'Optional deep-link to related entity',
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user_read` (`user_id`, `is_read`),
    KEY `idx_notifications_created_at` (`created_at`),
    CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin action audit trail
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id` INT UNSIGNED NOT NULL,
    `action` VARCHAR(100) NOT NULL COMMENT 'approved_job, deleted_user, updated_plan, etc.',
    `target_table` VARCHAR(100) NULL,
    `target_id` INT UNSIGNED NULL,
    `details` TEXT NULL COMMENT 'Optional JSON or text with before/after or context',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_audit_logs_admin_id` (`admin_id`),
    KEY `idx_audit_logs_created_at` (`created_at`),
    KEY `idx_audit_logs_action` (`action`),
    CONSTRAINT `fk_audit_logs_admin_id` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
