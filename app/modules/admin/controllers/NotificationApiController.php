<?php
/**
 * Admin NotificationApiController — AJAX endpoints for admin notification polling
 */
class NotificationApiController
{
    /**
     * GET /api/admin/notifications — admin bell data (AJAX polling)
     */
    public function adminBell(): void
    {
        jsonResponse(NotificationService::getAdminBellData());
    }

    /**
     * POST /api/admin/notifications/read-all
     */
    public function markAllRead(): void
    {
        NotificationService::markAllAdminAsRead();
        jsonResponse(['success' => true]);
    }
}
