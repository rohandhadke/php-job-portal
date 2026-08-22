-- Seeder 003: Default Job Listing Plans
-- Starting plans: Free (1 post), Standard (5 posts), Featured (15 posts)

INSERT INTO `job_listing_plans` (`name`, `description`, `price`, `currency`, `max_job_posts`, `duration_days`, `max_applicants`, `is_featured`, `is_active`) VALUES
    (
        'Free',
        'Basic listing for testing the platform and smaller/student-facing postings. Single location, limited applicants.',
        0.00,
        'INR',
        1,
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
        5,
        30,
        NULL,
        0,
        1
    ),
    (
        'Featured',
        'Priority placement in search/listings, "Featured" badge, and jobseeker contact visibility. 30-day listing with unlimited applicants.',
        1499.00,
        'INR',
        15,
        30,
        NULL,
        1,
        1
    );
