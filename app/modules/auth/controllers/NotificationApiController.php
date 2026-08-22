<?php
/**
 * NotificationApiController — AJAX endpoints for notification polling
 * 
 * Used by the notification bell JS in footer.php.
 * Returns JSON for both user-facing and admin notification streams.
 */
class NotificationApiController
{
    /**
     * GET /api/notifications — user bell data (AJAX polling)
     */
    public function userBell(): void
    {
        jsonResponse(NotificationService::getBellData(Auth::id()));
    }

    /**
     * POST /api/notifications/{id}/read
     */
    public function markRead(string $id): void
    {
        NotificationService::markAsRead((int) $id, Auth::id());
        jsonResponse(['success' => true]);
    }

    /**
     * POST /api/notifications/read-all
     */
    public function markAllRead(): void
    {
        NotificationService::markAllAsRead(Auth::id());
        jsonResponse(['success' => true]);
    }
}
