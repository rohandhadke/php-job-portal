<?php
/**
 * Shared Component — Notification Bell
 * 
 * Bell icon with unread count badge and dropdown.
 * Rendered in the header for all logged-in users.
 * Data is populated/refreshed via AJAX polling in footer.php JS.
 */
$unreadCount = NotificationService::getUnreadCount(Auth::id());
?>
<div class="relative" id="notification-container">
    <button onclick="toggleDropdown('notification-dropdown')" id="notification-bell-btn"
            class="relative p-2 rounded-lg text-gray-500 hover:text-primary-600 hover:bg-gray-100 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <!-- Unread badge -->
        <span id="notification-count" 
              class="<?= $unreadCount > 0 ? '' : 'hidden' ?> notification-dot absolute -top-0.5 -right-0.5 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
            <?= $unreadCount > 9 ? '9+' : $unreadCount ?>
        </span>
    </button>

    <!-- Dropdown -->
    <div id="notification-dropdown" class="hidden fade-in absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl ring-1 ring-black/5 z-50 overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
            <button onclick="markAllNotificationsRead()" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Mark all read</button>
        </div>
        <div id="notification-list" class="max-h-80 overflow-y-auto">
            <div class="px-4 py-6 text-center text-sm text-gray-400">Loading...</div>
        </div>
        <a href="<?= Auth::isAdmin() ? '/admin/dashboard' : '/student/notifications' ?>" 
           class="block text-center px-4 py-2.5 text-sm font-medium text-primary-600 hover:bg-primary-50 border-t border-gray-100">
            View all notifications
        </a>
    </div>
</div>
