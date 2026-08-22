<?php
/**
 * StudentProfile Model
 */
class StudentProfile
{
    /**
     * Get the full profile for a student (joins user + profile + department).
     */
    public static function getByUserId(int $userId): ?array
    {
        return db()->fetch(
            "SELECT u.id AS user_id, u.name, u.email, u.created_at AS member_since,
                    sp.*, d.name AS department_name, d.code AS department_code
             FROM users u
             JOIN student_profiles sp ON sp.user_id = u.id
             LEFT JOIN departments d ON d.id = sp.department_id
             WHERE u.id = ?",
            [$userId]
        );
    }

    /**
     * Update student profile fields.
     */
    public static function updateProfile(int $userId, array $data): void
    {
        db()->update('student_profiles', $data, 'user_id = ?', [$userId]);
    }

    /**
     * Get application stats for the dashboard.
     */
    public static function getApplicationStats(int $userId): array
    {
        $stats = db()->fetch(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'applied' THEN 1 ELSE 0 END) AS applied,
                SUM(CASE WHEN status = 'shortlisted' THEN 1 ELSE 0 END) AS shortlisted,
                SUM(CASE WHEN status = 'interview' THEN 1 ELSE 0 END) AS interview,
                SUM(CASE WHEN status = 'offer' THEN 1 ELSE 0 END) AS offers,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
             FROM job_applications WHERE student_id = ?",
            [$userId]
        );
        return $stats ?: ['total' => 0, 'applied' => 0, 'shortlisted' => 0, 'interview' => 0, 'offers' => 0, 'rejected' => 0];
    }

    /**
     * Get recent applications for dashboard.
     */
    public static function getRecentApplications(int $userId, int $limit = 5): array
    {
        return db()->fetchAll(
            "SELECT ja.*, j.title AS job_title, j.location, j.job_type,
                    ep.company_name
             FROM job_applications ja
             JOIN jobs j ON j.id = ja.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE ja.student_id = ?
             ORDER BY ja.applied_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get saved jobs for a student.
     */
    public static function getSavedJobs(int $userId): array
    {
        return db()->fetchAll(
            "SELECT sj.saved_at, j.*, ep.company_name
             FROM saved_jobs sj
             JOIN jobs j ON j.id = sj.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE sj.student_id = ?
             ORDER BY sj.saved_at DESC",
            [$userId]
        );
    }
}
