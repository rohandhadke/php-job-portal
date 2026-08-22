<?php
/**
 * Hackathon Model
 */
class Hackathon
{
    public static function find(int $id): ?array
    {
        return db()->fetch(
            "SELECT h.*, u.name AS organizer_name
             FROM hackathons h
             LEFT JOIN users u ON u.id = h.organizer_id
             WHERE h.id = ?",
            [$id]
        );
    }

    public static function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = ["h.status = 'active'"];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(h.title LIKE ? OR h.description LIKE ?)";
            $params[] = "%{$filters['q']}%";
            $params[] = "%{$filters['q']}%";
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT h.*, COUNT(hp.id) AS participant_count
                FROM hackathons h
                LEFT JOIN hackathon_participants hp ON hp.hackathon_id = h.id
                WHERE {$whereClause}
                GROUP BY h.id
                ORDER BY h.start_date ASC";

        return db()->paginate($sql, $params, $page, $perPage);
    }

    public static function isRegistered(int $hackathonId, int $studentId): bool
    {
        return (bool) db()->fetchColumn(
            "SELECT COUNT(*) FROM hackathon_participants WHERE hackathon_id = ? AND student_id = ?",
            [$hackathonId, $studentId]
        );
    }

    public static function register(int $hackathonId, int $studentId, ?string $teamName = null): void
    {
        db()->insert('hackathon_participants', [
            'hackathon_id'  => $hackathonId,
            'student_id'    => $studentId,
            'team_name'     => $teamName,
            'registered_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function getSubmission(int $hackathonId, int $studentId): ?array
    {
        $row = db()->fetch(
            "SELECT * FROM hackathon_participants WHERE hackathon_id = ? AND student_id = ? AND submission_link IS NOT NULL",
            [$hackathonId, $studentId]
        );

        if (!$row) {
            return null;
        }

        return [
            'title'        => $row['team_name'] ?: 'Project Submission',
            'repo_url'     => $row['submission_link'],
            'submitted_at' => $row['registered_at'],
        ];
    }

    public static function submitProject(int $hackathonId, int $studentId, string $title, string $repoUrl, ?string $demoUrl = null, ?string $description = null): void
    {
        db()->update(
            'hackathon_participants',
            [
                'submission_link' => $repoUrl,
                'team_name'       => $title,
            ],
            'hackathon_id = ? AND student_id = ?',
            [$hackathonId, $studentId]
        );
    }
}

