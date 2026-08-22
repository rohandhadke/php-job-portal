-- Seeder 005: Default Trigger Rules
-- Configurable notification triggers from Section 8.2
-- Admin can adjust thresholds without code changes

INSERT INTO `trigger_rules` (`event_type`, `entity_type`, `threshold`, `time_window_hours`, `notify_admin`, `is_active`, `description`) VALUES
    (
        'enroll',
        'course',
        1,
        NULL,
        1,
        1,
        'Always notify admin when a student enrolls in a course'
    ),
    (
        'apply',
        'job',
        1,
        NULL,
        0,
        1,
        'Job applications — optional notification (can be noisy). Disabled by default, aggregated in reports instead.'
    ),
    (
        'register',
        'hackathon',
        1,
        NULL,
        1,
        1,
        'Always notify admin when a student registers for a hackathon'
    ),
    (
        'register',
        'event',
        1,
        NULL,
        1,
        1,
        'Always notify admin when a student registers for an event'
    ),
    (
        'view',
        NULL,
        3,
        24,
        1,
        1,
        'Notify admin when a user views the same category 3+ times in 24 hours — signals strong interest'
    ),
    (
        'profile_complete',
        NULL,
        1,
        NULL,
        1,
        1,
        'Notify admin on profile completion milestone — useful for follow-up/sales outreach'
    );
