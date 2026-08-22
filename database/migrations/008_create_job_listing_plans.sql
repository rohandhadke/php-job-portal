-- Migration 008: Job Listing Plans, Payments & Purchased Plans
-- Monetization: admin-configurable pricing plans with price-locked purchases & quotas

CREATE TABLE IF NOT EXISTS `job_listing_plans` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `currency` VARCHAR(3) NOT NULL DEFAULT 'INR',
    `max_job_posts` INT UNSIGNED NOT NULL DEFAULT 1,
    `duration_days` INT UNSIGNED NOT NULL DEFAULT 30,
    `max_applicants` INT UNSIGNED NULL COMMENT 'NULL means unlimited applicants',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Soft-disable without deleting',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `employer_id` INT UNSIGNED NOT NULL,
    `plan_id` INT UNSIGNED NOT NULL,
    `razorpay_order_id` VARCHAR(255) NULL,
    `razorpay_payment_id` VARCHAR(255) NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `currency` VARCHAR(3) NOT NULL DEFAULT 'INR',
    `status` ENUM('created', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'created',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `paid_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `idx_payments_employer_id` (`employer_id`),
    KEY `idx_payments_plan_id` (`plan_id`),
    KEY `idx_payments_order_id` (`razorpay_order_id`),
    CONSTRAINT `fk_payments_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_payments_plan_id` FOREIGN KEY (`plan_id`) REFERENCES `job_listing_plans` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `purchased_plans` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `employer_id` INT UNSIGNED NOT NULL,
    `plan_id` INT UNSIGNED NOT NULL,
    `payment_id` INT UNSIGNED NULL,
    `remaining_posts` INT NOT NULL DEFAULT 0,
    `status` ENUM('active', 'exhausted', 'expired') NOT NULL DEFAULT 'active',
    `purchased_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `idx_purchased_plans_employer_id` (`employer_id`),
    KEY `idx_purchased_plans_plan_id` (`plan_id`),
    KEY `idx_purchased_plans_status` (`status`),
    CONSTRAINT `fk_purchased_plans_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_purchased_plans_plan_id` FOREIGN KEY (`plan_id`) REFERENCES `job_listing_plans` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
