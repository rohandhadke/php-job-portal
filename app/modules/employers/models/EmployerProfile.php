<?php
/**
 * EmployerProfile Model
 */
class EmployerProfile
{
    /**
     * Get full employer profile (joins user + profile).
     */
    public static function getByUserId(int $userId): ?array
    {
        return db()->fetch(
            "SELECT u.id AS user_id, u.name, u.email, u.created_at AS member_since, ep.*
             FROM users u
             JOIN employer_profiles ep ON ep.user_id = u.id
             WHERE u.id = ?",
            [$userId]
        );
    }

    /**
     * Update employer profile.
     */
    public static function updateProfile(int $userId, array $data): void
    {
        db()->update('employer_profiles', $data, 'user_id = ?', [$userId]);
    }

    /**
     * Get dashboard stats.
     */
    public static function getDashboardStats(int $userId): array
    {
        $db = db();
        return [
            'total_jobs'     => (int) $db->fetchColumn("SELECT COUNT(*) FROM jobs WHERE employer_id = ?", [$userId]),
            'active_jobs'    => (int) $db->fetchColumn("SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND status = 'active'", [$userId]),
            'total_apps'     => (int) $db->fetchColumn("SELECT COUNT(*) FROM job_applications ja JOIN jobs j ON j.id = ja.job_id WHERE j.employer_id = ?", [$userId]),
            'new_apps'       => (int) $db->fetchColumn("SELECT COUNT(*) FROM job_applications ja JOIN jobs j ON j.id = ja.job_id WHERE j.employer_id = ? AND ja.status = 'applied'", [$userId]),
            'shortlisted'    => (int) $db->fetchColumn("SELECT COUNT(*) FROM job_applications ja JOIN jobs j ON j.id = ja.job_id WHERE j.employer_id = ? AND ja.status = 'shortlisted'", [$userId]),
        ];
    }

    /**
     * Get recent applicants across all employer's jobs.
     */
    public static function getRecentApplicants(int $userId, int $limit = 5): array
    {
        return db()->fetchAll(
            "SELECT ja.*, j.title AS job_title, u.name AS applicant_name, u.email AS applicant_email
             FROM job_applications ja
             JOIN jobs j ON j.id = ja.job_id
             JOIN users u ON u.id = ja.student_id
             WHERE j.employer_id = ?
             ORDER BY ja.applied_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get employer's jobs with application counts.
     */
    public static function getJobs(int $userId): array
    {
        return db()->fetchAll(
            "SELECT j.*, COUNT(ja.id) AS applicant_count
             FROM jobs j
             LEFT JOIN job_applications ja ON ja.job_id = j.id
             WHERE j.employer_id = ?
             GROUP BY j.id
             ORDER BY j.created_at DESC",
            [$userId]
        );
    }

    /**
     * Get remaining listing quota.
     */
    public static function getRemainingListings(int $userId): array
    {
        $plan = db()->fetch(
            "SELECT pp.*, p.name AS plan_name, p.max_job_posts, p.is_featured
             FROM purchased_plans pp
             JOIN job_listing_plans p ON p.id = pp.plan_id
             WHERE pp.employer_id = ? AND pp.status = 'active' AND pp.remaining_posts > 0
             ORDER BY pp.purchased_at DESC
             LIMIT 1",
            [$userId]
        );

        return $plan ?: [];
    }
}
