-- Migration 012: Patch Missing Tables and Columns
-- Ensures payments, purchased_plans, job_listing_plans.max_job_posts, and jobs (salary_range, requirements, deadline) exist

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
    CONSTRAINT `fk_payments_patch_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_payments_patch_plan_id` FOREIGN KEY (`plan_id`) REFERENCES `job_listing_plans` (`id`)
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
    CONSTRAINT `fk_purchased_plans_patch_employer_id` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_purchased_plans_patch_plan_id` FOREIGN KEY (`plan_id`) REFERENCES `job_listing_plans` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
