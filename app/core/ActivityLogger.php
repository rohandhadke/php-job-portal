<?php
/**
 * ActivityLogger — Interest Tracking Engine (Section 8)
 * 
 * Every significant user action passes through ActivityLogger::log().
 * This is the SINGLE hook for all interest tracking — never scatter
 * ad-hoc SQL inserts in controllers.
 *
 * On each call, log() does three things:
 *   1. Inserts a row into activity_logs (raw event trail)
 *   2. Increments user_interest_scores for that user+category
 *   3. Checks trigger_rules and fires admin_notifications if warranted
 *
 * Usage (inside controllers, after the action succeeds):
 *   ActivityLogger::log($userId, 'view', 'job', $jobId);
 *   ActivityLogger::log($userId, 'apply', 'job', $jobId, ['category' => 'Backend']);
 *   ActivityLogger::log($userId, 'enroll', 'course', $courseId);
 */
class ActivityLogger
{
    /**
     * Log a user action.
     *
     * @param int         $userId     The user who performed the action
     * @param string      $actionType e.g., 'view', 'apply', 'enroll', 'register', 'bookmark', 'search'
     * @param string      $entityType e.g., 'job', 'course', 'hackathon', 'event'
     * @param int|null    $entityId   ID of the entity acted upon (null for searches, page views)
     * @param array|null  $meta       Extra context: category name, search terms, referrer, etc.
     */
    public static function log(
        int $userId,
        string $actionType,
        string $entityType,
        ?int $entityId = null,
        ?array $meta = null
    ): void {
        $db = db();

        try {
            // ─── 1. Raw event trail ─────────────────────────
            $db->insert('activity_logs', [
                'user_id'     => $userId,
                'action_type' => $actionType,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'meta_json'   => $meta ? json_encode($meta) : null,
            ]);

            // ─── 2. Update interest scores ──────────────────
            $category = self::resolveCategory($entityType, $entityId, $meta);
            if ($category) {
                self::incrementScore($userId, $category);
            }

            // ─── 3. Check trigger rules & notify admin ─────
            self::evaluateTriggerRules($userId, $actionType, $entityType, $entityId, $meta);

        } catch (Throwable $e) {
            // Logging should never break the main request flow.
            // Log the error and move on silently.
            error_log("ActivityLogger error: " . $e->getMessage());
        }
    }

    // ─── Interest Score ─────────────────────────────────────

    /**
     * Resolve a human-readable interest category from the entity.
     * e.g., "Web Development Jobs", "Data Science Courses"
     */
    private static function resolveCategory(string $entityType, ?int $entityId, ?array $meta): ?string
    {
        // If meta explicitly provides a category, use it
        if (!empty($meta['category'])) {
            return $meta['category'];
        }

        // Try to derive from entity
        if ($entityId === null) {
            return ucfirst($entityType) . 's';  // Generic: "Jobs", "Courses"
        }

        $db = db();

        return match ($entityType) {
            'job' => self::resolveJobCategory($db, $entityId),
            'course' => self::resolveCourseCategory($db, $entityId),
            'hackathon' => 'Hackathons',
            'event' => 'Events',
            default => ucfirst($entityType) . 's',
        };
    }

    private static function resolveJobCategory(Database $db, int $jobId): string
    {
        $cat = $db->fetch(
            "SELECT jc.name FROM jobs j
             LEFT JOIN job_categories jc ON jc.id = j.category_id
             WHERE j.id = ?",
            [$jobId]
        );
        return $cat && $cat['name'] ? $cat['name'] . ' Jobs' : 'Jobs';
    }

    private static function resolveCourseCategory(Database $db, int $courseId): string
    {
        $cat = $db->fetch(
            "SELECT jc.name FROM courses c
             LEFT JOIN job_categories jc ON jc.id = c.category_id
             WHERE c.id = ?",
            [$courseId]
        );
        return $cat && $cat['name'] ? $cat['name'] . ' Courses' : 'Courses';
    }

    /**
     * Increment (or create) the interest score for a user+category.
     * Uses INSERT ... ON DUPLICATE KEY UPDATE for atomic upsert.
     */
    private static function incrementScore(int $userId, string $category): void
    {
        db()->query(
            "INSERT INTO user_interest_scores (user_id, category, score, last_updated)
             VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE score = score + 1, last_updated = NOW()",
            [$userId, $category]
        );
    }

    // ─── Trigger Rules Engine ───────────────────────────────

    /**
     * Evaluate trigger rules to decide if an admin notification should fire.
     */
    private static function evaluateTriggerRules(
        int $userId,
        string $actionType,
        string $entityType,
        ?int $entityId,
        ?array $meta
    ): void {
        $db = db();

        // Fetch matching active rules
        $rules = $db->fetchAll(
            "SELECT * FROM trigger_rules
             WHERE is_active = 1 AND notify_admin = 1
               AND event_type = ?
               AND (entity_type IS NULL OR entity_type = ?)",
            [$actionType, $entityType]
        );

        foreach ($rules as $rule) {
            $shouldNotify = false;

            if ($rule['time_window_hours'] !== null) {
                // Threshold-based: check if count within time window >= threshold
                $since = date('Y-m-d H:i:s', strtotime("-{$rule['time_window_hours']} hours"));
                $count = $db->fetchColumn(
                    "SELECT COUNT(*) FROM activity_logs
                     WHERE user_id = ? AND action_type = ? AND created_at >= ?",
                    [$userId, $actionType, $since]
                );
                $shouldNotify = ($count >= $rule['threshold']);
            } else {
                // Always-notify rule (threshold=1, no time window)
                $shouldNotify = true;
            }

            if ($shouldNotify) {
                self::createAdminNotification($userId, $actionType, $entityType, $entityId, $meta);
            }
        }
    }

    /**
     * Insert a notification into admin_notifications.
     */
    private static function createAdminNotification(
        int $userId,
        string $actionType,
        string $entityType,
        ?int $entityId,
        ?array $meta
    ): void {
        // Build a human-readable message
        $userName = db()->fetchColumn("SELECT name FROM users WHERE id = ?", [$userId]) ?? 'A user';
        $message  = self::buildNotificationMessage($userName, $actionType, $entityType, $entityId, $meta);

        // Determine notification type
        $type = match ($actionType) {
            'enroll'           => 'enrollment',
            'apply'            => 'application',
            'register'         => 'registration',
            'view'             => 'repeated_interest',
            'profile_complete' => 'milestone',
            default            => $actionType,
        };

        db()->insert('admin_notifications', [
            'type'        => $type,
            'user_id'     => $userId,
            'message'     => $message,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'is_read'     => 0,
        ]);
    }

    /**
     * Build a human-readable notification message.
     */
    private static function buildNotificationMessage(
        string $userName,
        string $actionType,
        string $entityType,
        ?int $entityId,
        ?array $meta
    ): string {
        $entityName = '';
        if ($entityId) {
            $entityName = self::resolveEntityName($entityType, $entityId);
        }

        return match ($actionType) {
            'enroll'   => "{$userName} enrolled in {$entityType}: {$entityName}",
            'apply'    => "{$userName} applied to {$entityType}: {$entityName}",
            'register' => "{$userName} registered for {$entityType}: {$entityName}",
            'view'     => "{$userName} is showing strong interest in " . ($meta['category'] ?? $entityType),
            'bookmark' => "{$userName} bookmarked {$entityType}: {$entityName}",
            'profile_complete' => "{$userName} completed their profile",
            default    => "{$userName} performed '{$actionType}' on {$entityType}" . ($entityName ? ": {$entityName}" : ''),
        };
    }

    /**
     * Look up the display name for an entity.
     */
    private static function resolveEntityName(string $entityType, int $entityId): string
    {
        $db = db();

        $title = match ($entityType) {
            'job'       => $db->fetchColumn("SELECT title FROM jobs WHERE id = ?", [$entityId]),
            'course'    => $db->fetchColumn("SELECT title FROM courses WHERE id = ?", [$entityId]),
            'hackathon' => $db->fetchColumn("SELECT title FROM hackathons WHERE id = ?", [$entityId]),
            'event'     => $db->fetchColumn("SELECT title FROM events WHERE id = ?", [$entityId]),
            default     => null,
        };

        return $title ?: "#{$entityId}";
    }

    // ─── Admin Dashboard Queries ────────────────────────────

    /**
     * Get the activity timeline for a specific user (admin drill-down).
     */
    public static function getUserTimeline(int $userId, int $limit = 50): array
    {
        return db()->fetchAll(
            "SELECT * FROM activity_logs
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get top interest categories across all users (heatmap data).
     */
    public static function getTopCategories(int $limit = 20): array
    {
        return db()->fetchAll(
            "SELECT category, SUM(score) AS total_score, COUNT(DISTINCT user_id) AS user_count
             FROM user_interest_scores
             GROUP BY category
             ORDER BY total_score DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get interest scores for a specific user.
     */
    public static function getUserInterests(int $userId): array
    {
        return db()->fetchAll(
            "SELECT category, score, last_updated
             FROM user_interest_scores
             WHERE user_id = ?
             ORDER BY score DESC",
            [$userId]
        );
    }

    /**
     * Get users interested in a specific category (for targeted announcements).
     */
    public static function getUsersByInterest(string $category, int $minScore = 1): array
    {
        return db()->fetchAll(
            "SELECT u.id, u.name, u.email, uis.score
             FROM user_interest_scores uis
             JOIN users u ON u.id = uis.user_id
             WHERE uis.category LIKE ? AND uis.score >= ?
             ORDER BY uis.score DESC",
            ["%{$category}%", $minScore]
        );
    }

    /**
     * Get recent admin notifications generated by triggers.
     */
    public static function getAdminRecent(int $limit = 10): array
    {
        return NotificationService::getAdminRecent($limit);
    }
}

