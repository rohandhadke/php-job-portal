-- Seeder 003: Default Job Listing Plans
-- v1 starting plans from Section 10.2 — admin can tune these once real usage data comes in

INSERT INTO `job_listing_plans` (`name`, `description`, `price`, `currency`, `duration_days`, `max_applicants`, `is_featured`, `is_active`) VALUES
    (
        'Free',
        'Basic listing for testing the platform and smaller/student-facing postings. Single location, limited applicants.',
        0.00,
        'INR',
        15,
        20,
        0,
        1
    ),
    (
        'Standard',
        'Core paid tier — 30-day listing with unlimited applicants. Most employers land here.',
        499.00,
        'INR',
        30,
        NULL,
        0,
        1
    ),
    (
        'Featured',
        'Priority placement in search/listings, \"Featured\" badge, and jobseeker contact visibility. 30-day listing with unlimited applicants.',
        1499.00,
        'INR',
        30,
        NULL,
        1,
        1
    );
