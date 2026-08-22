<?php
/**
 * Event Model
 */
class Event
{
    public static function find(int $id): ?array
    {
        return db()->fetch(
            "SELECT e.*, cp.college_name, u.name AS organizer_name,
                    COALESCE(e.venue, '') AS location, e.start_at AS event_date
             FROM events e
             LEFT JOIN users u ON u.id = e.organizer_id
             LEFT JOIN college_profiles cp ON cp.user_id = e.organizer_id
             WHERE e.id = ?",
            [$id]
        );
    }

    public static function search(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = ["e.status = 'active'"];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(e.title LIKE ? OR e.description LIKE ?)";
            $params[] = "%{$filters['q']}%";
            $params[] = "%{$filters['q']}%";
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT e.*, cp.college_name, u.name AS organizer_name,
                       COALESCE(e.venue, '') AS location, e.start_at AS event_date,
                       COUNT(er.id) AS attendee_count
                FROM events e
                LEFT JOIN users u ON u.id = e.organizer_id
                LEFT JOIN college_profiles cp ON cp.user_id = e.organizer_id
                LEFT JOIN event_registrations er ON er.event_id = e.id
                WHERE {$whereClause}
                GROUP BY e.id
                ORDER BY e.start_at ASC";

        return db()->paginate($sql, $params, $page, $perPage);
    }

    public static function create(array $data): string
    {
        return db()->insert('events', $data);
    }

    public static function isRegistered(int $eventId, int $studentId): bool
    {
        return (bool) db()->fetchColumn(
            "SELECT COUNT(*) FROM event_registrations WHERE event_id = ? AND student_id = ?",
            [$eventId, $studentId]
        );
    }

    public static function register(int $eventId, int $studentId): void
    {
        db()->insert('event_registrations', [
            'event_id'      => $eventId,
            'student_id'    => $studentId,
            'registered_at' => date('Y-m-d H:i:s'),
        ]);
    }
}

