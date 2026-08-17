<?php
/**
 * PageController — Public pages (home, CMS page display)
 */
class PageController
{
    /**
     * GET / — Landing page
     */
    public function home(): void
    {
        // Featured jobs
        $featuredJobs = db()->fetchAll(
            "SELECT j.*, ep.company_name, ep.logo_path
             FROM jobs j
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE j.status = 'active'
             ORDER BY j.is_featured DESC, j.created_at DESC
             LIMIT 6"
        );

        // Stats for the hero section
        $stats = [
            'jobs'        => (int) db()->fetchColumn("SELECT COUNT(*) FROM jobs WHERE status = 'active'"),
            'companies'   => (int) db()->fetchColumn("SELECT COUNT(DISTINCT employer_id) FROM jobs WHERE status = 'active'"),
            'students'    => (int) db()->fetchColumn("SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'student' AND u.status = 'active'"),
            'hackathons'  => (int) db()->fetchColumn("SELECT COUNT(*) FROM hackathons WHERE status = 'active'"),
        ];

        view('pages/home', [
            'pageTitle'    => 'Home',
            'featuredJobs' => $featuredJobs,
            'stats'        => $stats,
        ]);
    }

    /**
     * GET /page/{slug} — Display a CMS page
     */
    public function show(string $slug): void
    {
        $page = db()->fetch(
            "SELECT * FROM cms_pages WHERE slug = ? AND status = 'published'",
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
