/**
 * Job Portal — Main JavaScript
 *
 * Extracted from inline scripts in footer.php.
 * Handles: dropdowns, notifications, flash messages,
 * scroll-to-top, form protection, and utilities.
 *
 * Expects:
 *   - <body data-csrf="...">       CSRF token for AJAX POSTs
 *   - <body data-authenticated="1"> if user is logged in
 */

(function () {
    'use strict';

    // ─── Read Config from <body> Attributes ─────────────────
    const body      = document.body;
    const csrfToken = body.dataset.csrf || '';
    const isAuth    = body.dataset.authenticated === '1';

    // ─── Dropdown Toggle ────────────────────────────────────
    // Used by user menu, mobile menu, and notification bell.
    window.toggleDropdown = function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        const isHidden = el.classList.contains('hidden');

        // Close all other dropdowns first
        document.querySelectorAll('.fade-in').forEach(function (d) {
            if (d.id !== id) d.classList.add('hidden');
        });

        el.classList.toggle('hidden', !isHidden);
    };

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        var dropdowns = ['user-dropdown', 'mobile-menu', 'notification-dropdown'];
        var buttons   = ['user-menu-btn', 'mobile-menu-btn', 'notification-bell-btn'];

        dropdowns.forEach(function (id, i) {
            var dropdown = document.getElementById(id);
            var button   = document.getElementById(buttons[i]);
            if (dropdown && button && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });

    // ─── Flash Message Auto-Dismiss ─────────────────────────
    setTimeout(function () {
        ['flash-success', 'flash-error'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 500);
            }
        });
    }, 5000);

    // ─── Notification Polling (Authenticated Users) ─────────
    if (isAuth) {
        (function pollNotifications() {
            var bellCount = document.getElementById('notification-count');
            if (!bellCount) return;

            function fetchNotifications() {
                fetch('/api/notifications', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function (res) {
                    if (!res.ok) throw new Error('Network');
                    return res.json();
                })
                .then(function (data) {
                    // Update badge count
                    if (data.unread_count > 0) {
                        bellCount.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
                        bellCount.classList.remove('hidden');
                    } else {
                        bellCount.classList.add('hidden');
                    }

                    // Update dropdown list
                    var list = document.getElementById('notification-list');
                    if (list && data.notifications) {
                        if (data.notifications.length === 0) {
                            list.innerHTML = '<div class="px-4 py-6 text-center text-sm text-gray-400">No notifications yet</div>';
                        } else {
                            list.innerHTML = data.notifications.map(function (n) {
                                return '<a href="' + (n.link || '#') + '" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 ' + (n.is_read ? '' : 'bg-primary-50/30') + '" onclick="markNotificationRead(' + n.id + ')">'
                                    + '<p class="text-sm font-medium text-gray-900">' + escapeHtml(n.title) + '</p>'
                                    + '<p class="text-xs text-gray-500 mt-0.5 line-clamp-2">' + escapeHtml(n.message) + '</p>'
                                    + '<p class="text-xs text-gray-400 mt-1">' + timeAgo(n.created_at) + '</p>'
                                    + '</a>';
                            }).join('');
                        }
                    }
                })
                .catch(function () { /* silent fail — best-effort polling */ });
            }

            fetchNotifications();
            setInterval(fetchNotifications, 30000);
        })();
    }

    // ─── Notification Actions (global) ──────────────────────

    window.markNotificationRead = function (id) {
        fetch('/api/notifications/' + id + '/read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
    };

    window.markAllNotificationsRead = function () {
        fetch('/api/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function () {
            var bellCount = document.getElementById('notification-count');
            if (bellCount) bellCount.classList.add('hidden');
        });
    };

    // ─── Scroll-to-Top Button ───────────────────────────────

    var scrollBtn = document.createElement('button');
    scrollBtn.className = 'scroll-top-btn';
    scrollBtn.setAttribute('aria-label', 'Scroll to top');
    scrollBtn.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>';
    document.body.appendChild(scrollBtn);

    window.addEventListener('scroll', function () {
        if (window.scrollY > 400) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    });

    scrollBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // ─── Form Double-Submit Protection ──────────────────────

    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (btn && !btn.classList.contains('btn-loading')) {
                btn.classList.add('btn-loading');
                // Re-enable after 5s as a safety net
                setTimeout(function () {
                    btn.classList.remove('btn-loading');
                }, 5000);
            }
        });
    });

    // ─── Utility: Escape HTML ───────────────────────────────

    window.escapeHtml = function (text) {
        var div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    };

    // ─── Utility: Time Ago ──────────────────────────────────

    window.timeAgo = function (dateStr) {
        var diff = Math.floor((Date.now() - new Date(dateStr).getTime()) / 1000);
        if (diff < 60)    return 'just now';
        if (diff < 3600)  return Math.floor(diff / 60) + 'm ago';
        if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
        if (diff < 604800) return Math.floor(diff / 86400) + 'd ago';
        return new Date(dateStr).toLocaleDateString();
    };

})();
