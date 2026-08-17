<?php
/**
 * NotificationService — User-Facing Notifications (Section 8.5)
 * 
 * Manages the notifications table — the student/employer/college/institute
 * bell-icon notification inbox. Separate from admin_notifications.
 *
 * Usage:
 *   NotificationService::notify($userId, 'Application Update', 'Your application was shortlisted.', '/jobs/42');
 *   NotificationService::getUnreadCount($userId);
 *   NotificationService::getRecent($userId);
 *   NotificationService::markAsRead($notificationId);
 *   NotificationService::markAllAsRead($userId);
 */
class NotificationService
{
    // ─── Send Notifications ─────────────────────────────────

    /**
     * Send a notification to a single user.
     *
     * @param int         $userId  Recipient user ID
     * @param string      $title   Notification title (short)
     * @param string      $message Full notification message
     * @param string|null $link    Optional deep-link URL
     * @return string              The new notification ID
     */
    public static function notify(int $userId, string $title, string $message, ?string $link = null): string
    {
        return db()->insert('notifications', [
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
            'is_read' => 0,
        ]);
    }

    /**
     * Send the same notification to multiple users (batch insert).
     * Used for department-matched new postings, broadcast announcements, etc.
     *
     * @param array       $userIds  Array of user IDs
     * @param string      $title    Notification title
     * @param string      $message  Notification message
     * @param string|null $link     Optional deep-link URL
     */
    public static function notifyMany(array $userIds, string $title, string $message, ?string $link = null): void
    {
        if (empty($userIds)) return;

        $db = db();
        $db->beginTransaction();

        try {
            foreach ($userIds as $userId) {
                $db->insert('notifications', [
                    'user_id' => (int) $userId,
                    'title'   => $title,
                    'message' => $message,
                    'link'    => $link,
                    'is_read' => 0,
                ]);
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            error_log("NotificationService::notifyMany error: " . $e->getMessage());
        }
    }

    // ─── Read Notifications ─────────────────────────────────

    /**
     * Get the unread notification count for a user (for badge display).
     */
    public static function getUnreadCount(int $userId): int
    {
        return (int) db()->fetchColumn(
            "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
    }

    /**
     * Get recent notifications for a user (bell icon dropdown).
     */
    public static function getRecent(int $userId, int $limit = 10): array
    {
        return db()->fetchAll(
            "SELECT * FROM notifications
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get all notifications for a user (full inbox page), paginated.
     */
    public static function getAll(int $userId, int $page = 1, int $perPage = 20): array
    {
        return db()->paginate(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC",
            [$userId],
            $page,
            $perPage
        );
    }

    // ─── Mark as Read ───────────────────────────────────────

    /**
     * Mark a single notification as read.
     */
    public static function markAsRead(int $notificationId, int $userId): void
    {
        db()->update('notifications', ['is_read' => 1], 'id = ? AND user_id = ?', [$notificationId, $userId]);
    }

    /**
     * Mark all notifications as read for a user.
     */
    public static function markAllAsRead(int $userId): void
    {
        db()->update('notifications', ['is_read' => 1], 'user_id = ? AND is_read = 0', [$userId]);
    }

    // ─── Convenience: Common Notification Triggers ──────────

    /**
     * Notify a student when their application status changes.
     * Called from the employer's applicant management action.
     */
    public static function applicationStatusChanged(int $studentId, string $jobTitle, string $newStatus): void
    {
        $statusLabel = ucfirst($newStatus);
        self::notify(
            $studentId,
            'Application Update',
            "Your application for \"{$jobTitle}\" has been updated to: {$statusLabel}.",
            '/student/applications'
        );

        // Optionally send email for high-stakes statuses
        if (in_array($newStatus, ['shortlisted', 'offer'])) {
            $user = db()->fetch("SELECT email, name FROM users WHERE id = ?", [$studentId]);
            if ($user) {
                Mailer::sendNotification(
                    $user['email'],
                    "Application {$statusLabel}",
                    "Your application for \"{$jobTitle}\" has been {$statusLabel}. Log in to view details.",
                    $user['name']
                );
            }
        }
    }

    /**
     * Notify department-matched students about a new posting (job or event).
     * Batched to avoid write storms on popular postings.
     */
    public static function notifyDepartmentStudents(array $departmentIds, string $type, string $title, string $link): void
    {
        if (empty($departmentIds)) return;

        $placeholders = implode(',', array_fill(0, count($departmentIds), '?'));

        $students = db()->fetchAll(
            "SELECT u.id FROM users u
             JOIN student_profiles sp ON sp.user_id = u.id
             WHERE sp.department_id IN ({$placeholders})
               AND u.status = 'active'",
            $departmentIds
        );

        $studentIds = array_column($students, 'id');

        if (!empty($studentIds)) {
            self::notifyMany(
                $studentIds,
                "New {$type} in your department",
                "A new {$type} has been posted: \"{$title}\". Check it out!",
                $link
            );
        }
    }

    // ─── Admin Notifications (separate table) ───────────────

    /**
     * Get unread count for admin notification bell.
     */
    public static function getAdminUnreadCount(): int
    {
        return (int) db()->fetchColumn(
            "SELECT COUNT(*) FROM admin_notifications WHERE is_read = 0"
        );
    }

    /**
     * Get recent admin notifications.
     */
    public static function getAdminRecent(int $limit = 15): array
    {
        return db()->fetchAll(
            "SELECT an.*, u.name AS user_name
             FROM admin_notifications an
             LEFT JOIN users u ON u.id = an.user_id
             ORDER BY an.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Mark an admin notification as read.
     */
    public static function markAdminAsRead(int $notificationId): void
    {
        db()->update('admin_notifications', ['is_read' => 1], 'id = ?', [$notificationId]);
    }

    /**
     * Mark all admin notifications as read.
     */
    public static function markAllAdminAsRead(): void
    {
        db()->update('admin_notifications', ['is_read' => 1], 'is_read = 0');
    }

    // ─── AJAX Endpoints Data ────────────────────────────────

    /**
     * Get notification data formatted for the AJAX polling endpoint.
     * Returns both count and recent items for the bell icon.
     */
    public static function getBellData(int $userId): array
    {
        return [
            'unread_count'  => self::getUnreadCount($userId),
            'notifications' => self::getRecent($userId, 5),
        ];
    }

    /**
     * Get admin notification data for AJAX polling.
     */
    public static function getAdminBellData(): array
    {
        return [
            'unread_count'  => self::getAdminUnreadCount(),
            'notifications' => self::getAdminRecent(5),
        ];
    }
}
