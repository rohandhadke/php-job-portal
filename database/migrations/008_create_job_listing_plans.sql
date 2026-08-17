-- Migration 008: Job Listing Plans & Purchases
-- Monetization: admin-configurable pricing plans with price-locked purchases (Section 10)

CREATE TABLE IF NOT EXISTS `job_listing_plans` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `currency` VARCHAR(3) NOT NULL DEFAULT 'INR',
    `duration_days` INT UNSIGNED NOT NULL DEFAULT 30,
    `max_applicants` INT UNSIGNED NULL COMMENT 'NULL means unlimited applicants',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Soft-disable without deleting; historical purchases still reference it',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_listing_purchases` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `job_id` INT UNSIGNED NOT NULL,
    `employer_id` INT UNSIGNED NOT NULL,
    `plan_id` INT UNSIGNED NOT NULL,
    `price_paid` DECIMAL(10,2) NOT NULL COMMENT 'Locked at purchase time — never recalculated from live plan',
    `currency` VARCHAR(3) NOT NULL DEFAULT 'INR',
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    `gateway_order_id` VARCHAR(255) NULL COMMENT 'Razorpay order_id',
    `gateway_payment_id` VARCHAR(255) NULL COMMENT 'Razorpay payment_id',
    `gateway_signature` VARCHAR(255) NULL COMMENT 'Razorpay signature for verification',
    `transaction_id` VARCHAR(255) NULL,
    `purchased_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `idx_job_listing_purchases_job_id` (`job_id`),
    KEY `idx_job_listing_purchases_employer_id` (`employer_id`),
    KEY `idx_job_listing_purchases_plan_id` (`plan_id`),
    KEY `idx_job_listing_purchases_payment_status` (`payment_status`),
    CONSTRAINT `fk_job_listing_purchases_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_job_listing_purchases_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_job_listing_purchases_plan_id` FOREIGN KEY (`plan_id`) REFERENCES `job_listing_plans` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
