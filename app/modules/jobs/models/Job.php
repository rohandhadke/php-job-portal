<?php
/**
 * Job Model — CRUD, search, filters, application helpers
 */
class Job
{
    /**
     * Get a single job by ID with employer info.
     */
    public static function find(int $id): ?array
    {
        return db()->fetch(
            "SELECT j.id, j.employer_id, j.title, j.description, j.requirements, j.salary_range, j.salary_min, j.salary_max,
                    j.job_type, j.location, j.experience_required, j.external_apply_url, j.status, j.is_placement_drive, j.is_featured,
                    j.deadline, j.created_at, j.updated_at,
                    COALESCE(j.company_name, ep.company_name) AS company_name, ep.logo_path, ep.industry, ep.headquarters,
                    ep.website AS company_website, ep.employee_count,
                    u.name AS employer_name
             FROM jobs j
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             LEFT JOIN users u ON u.id = j.employer_id
             WHERE j.id = ?",
            [$id]
        );
    }

    /**
     * Search and filter jobs with pagination.
     */
    public static function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where  = ["j.status = 'active'"];
        $params = [];

        // Keyword search (title or description)
        if (!empty($filters['q'])) {
            $where[] = "(j.title LIKE ? OR j.description LIKE ?)";
            $params[] = "%{$filters['q']}%";
            $params[] = "%{$filters['q']}%";
        }

        // Location filter
        if (!empty($filters['location'])) {
            $where[] = "j.location LIKE ?";
            $params[] = "%{$filters['location']}%";
        }

        // Job type filter
        if (!empty($filters['job_type'])) {
            if (is_array($filters['job_type'])) {
                $placeholders = implode(',', array_fill(0, count($filters['job_type']), '?'));
                $where[] = "j.job_type IN ($placeholders)";
                foreach ($filters['job_type'] as $val) {
                    $params[] = $val;
                }
            } else {
                $where[] = "j.job_type = ?";
                $params[] = $filters['job_type'];
            }
        }

        // Department filter
        if (!empty($filters['department_id'])) {
            if (is_array($filters['department_id'])) {
                $ids = array_map('intval', $filters['department_id']);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $where[] = "j.id IN (SELECT job_id FROM job_departments WHERE department_id IN ($placeholders))";
                foreach ($ids as $id) {
                    $params[] = $id;
                }
            } else {
                $where[] = "j.id IN (SELECT job_id FROM job_departments WHERE department_id = ?)";
                $params[] = (int) $filters['department_id'];
            }
        }

        // Category filter
        if (!empty($filters['category_id'])) {
            if (is_array($filters['category_id'])) {
                $ids = array_map('intval', $filters['category_id']);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $where[] = "j.category_id IN ($placeholders)";
                foreach ($ids as $id) {
                    $params[] = $id;
                }
            } else {
                $where[] = "j.category_id = ?";
                $params[] = (int) $filters['category_id'];
            }
        }

        // Salary range
        if (!empty($filters['min_salary'])) {
            $where[] = "j.salary_min >= ?";
            $params[] = (int) $filters['min_salary'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT j.id, j.employer_id, j.title, j.description, j.requirements, j.salary_range, j.salary_min, j.salary_max,
                       j.job_type, j.location, j.experience_required, j.external_apply_url, j.status, j.is_placement_drive, j.is_featured,
                       j.deadline, j.created_at, j.updated_at,
                       COALESCE(j.company_name, ep.company_name) AS company_name, ep.logo_path
                FROM jobs j
                LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
                WHERE {$whereClause}
                ORDER BY j.is_featured DESC, j.created_at DESC";

        return db()->paginate($sql, $params, $page, $perPage);
    }

    /**
     * Create a new job listing. Returns the new job ID.
     */
    public static function create(array $data): string
    {
        return db()->insert('jobs', $data);
    }

    /**
     * Update a job listing.
     */
    public static function update(int $id, array $data): int
    {
        return db()->update('jobs', $data, 'id = ?', [$id]);
    }

    /**
     * Get departments associated with a job.
     */
    public static function getDepartments(int $jobId): array
    {
        return db()->fetchAll(
            "SELECT d.* FROM departments d
             JOIN job_departments jd ON jd.department_id = d.id
             WHERE jd.job_id = ?",
            [$jobId]
        );
    }

    /**
     * Sync departments for a job (replace existing).
     */
    public static function syncDepartments(int $jobId, array $departmentIds): void
    {
        $db = db();
        $db->delete('job_departments', 'job_id = ?', [$jobId]);

        foreach ($departmentIds as $deptId) {
            $db->insert('job_departments', [
                'job_id'        => $jobId,
                'department_id' => (int) $deptId,
            ]);
        }
    }

    /**
     * Check if a student has already applied.
     */
    public static function hasApplied(int $jobId, int $studentId): bool
    {
        return (bool) db()->fetchColumn(
            "SELECT COUNT(*) FROM job_applications WHERE job_id = ? AND student_id = ?",
            [$jobId, $studentId]
        );
    }

    /**
     * Check if a student has saved a job.
     */
    public static function hasSaved(int $jobId, int $studentId): bool
    {
        return (bool) db()->fetchColumn(
            "SELECT COUNT(*) FROM saved_jobs WHERE job_id = ? AND student_id = ?",
            [$jobId, $studentId]
        );
    }

    /**
     * Get available job types for filter dropdowns.
     */
    public static function getJobTypes(): array
    {
        return ['full-time', 'part-time', 'internship', 'contract', 'freelance'];
    }

    /**
     * Get all job categories.
     */
    public static function getCategories(): array
    {
        return db()->fetchAll("SELECT * FROM job_categories ORDER BY name");
    }

    /**
     * Get distinct locations for filter suggestions.
     */
    public static function getLocations(int $limit = 20): array
    {
        return db()->fetchAll(
            "SELECT DISTINCT location FROM jobs WHERE status = 'active' AND location IS NOT NULL AND location != '' ORDER BY location LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get applicants for a job with full candidate technical profile info and sorting.
     */
    public static function getApplicants(int $jobId, string $sort = 'newest', ?string $status = null): array
    {
        $sql = "SELECT ja.*, u.id AS student_user_id, u.name, u.email, u.phone, u.college_name, u.avatar_url, u.is_email_verified, u.is_phone_verified,
                       sp.headline, sp.education, sp.experience_years, sp.skills, sp.bio, sp.cgpa, sp.graduation_year,
                       sp.resume_path, sp.location AS student_location, sp.github_url, sp.linkedin_url, sp.portfolio_url,
                       d.name AS department_name
                FROM job_applications ja
                JOIN users u ON u.id = ja.student_id
                LEFT JOIN student_profiles sp ON sp.user_id = ja.student_id
                LEFT JOIN departments d ON d.id = sp.department_id
                WHERE ja.job_id = ?";

        $params = [$jobId];

        if (!empty($status)) {
            $sql .= " AND ja.status = ?";
            $params[] = $status;
        }

        switch ($sort) {
            case 'oldest':
                $sql .= " ORDER BY ja.applied_at ASC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY u.name ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY u.name DESC";
                break;
            case 'cgpa_desc':
                $sql .= " ORDER BY CAST(sp.cgpa AS DECIMAL(4,2)) DESC, ja.applied_at DESC";
                break;
            case 'batch_desc':
                $sql .= " ORDER BY sp.graduation_year DESC, ja.applied_at DESC";
                break;
            case 'status':
                $sql .= " ORDER BY FIELD(ja.status, 'applied', 'shortlisted', 'interview', 'offer', 'rejected')";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY ja.applied_at DESC";
                break;
        }

        return db()->fetchAll($sql, $params);
    }
}
