<?php
/**
 * PageController — Public pages (home, CMS page display)
 */
class PageController
{
    /**
     * GET / — Landing page
     */
    /**
     * GET / — Unstop / Internshala / Naukri Inspired Opportunity Hub
     */
    public function home(): void
    {
        // If logged in as non-student, redirect directly to their operational dashboard
        if (Auth::check() && !Auth::isStudent()) {
            redirect(Auth::dashboardUrl());
        }

        // Live Jobs & Internships
        $jobs = db()->fetchAll(
            "SELECT j.id, j.employer_id, j.title, j.description, j.requirements, j.salary_range, j.salary_min, j.salary_max,
                    j.job_type, j.location, j.experience_required, j.external_apply_url, j.status, j.is_placement_drive, j.is_featured,
                    j.deadline, j.created_at,
                    COALESCE(j.company_name, ep.company_name) AS company_name, ep.logo_path
             FROM jobs j
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE j.status = 'active'
             ORDER BY j.is_featured DESC, j.created_at DESC
             LIMIT 8"
        );

        // Live Hackathons & Competitions
        $hackathons = db()->fetchAll(
            "SELECT h.*, u.name AS organizer_name,
                    (SELECT COUNT(*) FROM hackathon_participants hp WHERE hp.hackathon_id = h.id) AS participant_count
             FROM hackathons h
             JOIN users u ON u.id = h.organizer_id
             WHERE h.status IN ('active', 'approved')
             ORDER BY h.start_date ASC
             LIMIT 6"
        );

        // Upcoming Campus Events & Webinars
        $events = db()->fetchAll(
            "SELECT e.*, u.name AS organizer_name,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS registration_count
             FROM events e
             JOIN users u ON u.id = e.organizer_id
             WHERE e.status IN ('active', 'approved')
             ORDER BY e.start_at ASC
             LIMIT 6"
        );

        // Upskilling Courses
        $courses = db()->fetchAll(
            "SELECT c.*, u.name AS institute_name,
                    (SELECT COUNT(*) FROM course_enrollments ce WHERE ce.course_id = c.id) AS enrollment_count
             FROM courses c
             JOIN users u ON u.id = c.institute_id
             WHERE c.status IN ('active', 'approved')
             ORDER BY c.created_at DESC
             LIMIT 6"
        );

        // Ensure universal tech streams exist
        try {
            db()->query("INSERT IGNORE INTO `departments` (`name`, `code`) VALUES
                ('Software Engineering', 'SWE'),
                ('Full Stack Web Development', 'FSWD'),
                ('Data Science & AI', 'DSAI'),
                ('Cloud & DevOps', 'DEVOPS'),
                ('Cybersecurity & InfoSec', 'CYBER'),
                ('Mobile App Development', 'MOB'),
                ('UI/UX & Product Design', 'UIUX'),
                ('QA & Automation Testing', 'QA'),
                ('Product & Tech Management', 'PM'),
                ('Data Analytics & BI', 'DABI'),
                ('Blockchain & Web3', 'WEB3'),
                ('Embedded Systems & IoT', 'IOT'),
                ('Computer Engineering', 'CE'),
                ('Information Technology', 'IT')");
        } catch (Throwable $e) {
            // Ignore if already seeded
        }

        // Quick Category/Department Chips
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name LIMIT 14");

        // Opportunities Counts
        $counts = [
            'jobs'       => (int) db()->fetchColumn("SELECT COUNT(*) FROM jobs WHERE status = 'active'"),
            'hackathons' => (int) db()->fetchColumn("SELECT COUNT(*) FROM hackathons WHERE status IN ('active', 'approved')"),
            'events'     => (int) db()->fetchColumn("SELECT COUNT(*) FROM events WHERE status IN ('active', 'approved')"),
            'courses'    => (int) db()->fetchColumn("SELECT COUNT(*) FROM courses WHERE status IN ('active', 'approved')"),
        ];

        // If logged in as student, fetch personal summary
        $studentSummary = null;
        if (Auth::check() && Auth::isStudent()) {
            require_once BASE_PATH . '/app/modules/students/models/StudentProfile.php';
            $studentSummary = [
                'profile' => StudentProfile::getByUserId(Auth::id()),
                'stats'   => StudentProfile::getApplicationStats(Auth::id()),
            ];
        }

        view('pages/home', [
            'pageTitle'      => 'Opportunity Hub — Jobs, Hackathons & Events',
            'jobs'           => $jobs,
            'hackathons'     => $hackathons,
            'events'         => $events,
            'courses'        => $courses,
            'departments'    => $departments,
            'counts'         => $counts,
            'studentSummary' => $studentSummary,
        ]);
    }

    /**
     * GET /page/{slug} — Display a CMS page
     */
    public function show(string $slug): void
    {
        $page = db()->fetch(
            "SELECT * FROM cms_pages WHERE slug = ?",
            [$slug]
        );

        if (!$page) {
            http_response_code(404);
            require BASE_PATH . '/app/shared/errors/404.php';
            exit;
        }

        view('pages/show', [
            'pageTitle'       => $page['title'],
            'pageDescription' => substr(strip_tags($page['content']), 0, 160),
            'page'            => $page,
        ]);
    }
}
