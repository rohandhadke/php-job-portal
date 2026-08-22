<?php
/**
 * Course Model — Courses and Study Materials
 */
class Course
{
    public static function find(int $id): ?array
    {
        return db()->fetch(
            "SELECT c.*, ip.institute_name, ip.logo_path AS institute_logo, u.name AS instructor_name,
                    jc.name AS category_name
             FROM courses c
             LEFT JOIN institute_profiles ip ON ip.user_id = c.institute_id
             LEFT JOIN users u ON u.id = c.institute_id
             LEFT JOIN job_categories jc ON jc.id = c.category_id
             WHERE c.id = ?",
            [$id]
        );
    }

    public static function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = ["c.status = 'active'"];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(c.title LIKE ? OR c.description LIKE ?)";
            $params[] = "%{$filters['q']}%";
            $params[] = "%{$filters['q']}%";
        }

        if (!empty($filters['category_id'])) {
            $where[] = "c.category_id = ?";
            $params[] = (int) $filters['category_id'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT c.*, ip.institute_name, ip.logo_path AS institute_logo
                FROM courses c
                LEFT JOIN institute_profiles ip ON ip.user_id = c.institute_id
                WHERE {$whereClause}
                ORDER BY c.created_at DESC";

        return db()->paginate($sql, $params, $page, $perPage);
    }

    public static function create(array $data): string
    {
        return db()->insert('courses', $data);
    }

    public static function isEnrolled(int $courseId, int $studentId): bool
    {
        return (bool) db()->fetchColumn(
            "SELECT COUNT(*) FROM course_enrollments WHERE course_id = ? AND student_id = ?",
            [$courseId, $studentId]
        );
    }

    public static function enroll(int $courseId, int $studentId): void
    {
        db()->insert('course_enrollments', [
            'course_id'   => $courseId,
            'student_id'  => $studentId,
            'enrolled_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function getStudyMaterials(int $courseId): array
    {
        return db()->fetchAll(
            "SELECT * FROM study_materials WHERE course_id = ? ORDER BY created_at DESC",
            [$courseId]
        );
    }

    public static function addStudyMaterial(int $courseId, string $title, string $filePath, ?string $materialType = 'document', ?int $uploadedBy = null): string
    {
        $validTypes = ['notes', 'pyq', 'video', 'document', 'link'];
        $type = in_array($materialType, $validTypes) ? $materialType : 'document';

        return db()->insert('study_materials', [
            'course_id'     => $courseId,
            'title'         => $title,
            'file_path'     => $filePath,
            'material_type' => $type,
            'uploaded_by'   => $uploadedBy ?: (Auth::check() ? Auth::id() : 1),
        ]);
    }
}

