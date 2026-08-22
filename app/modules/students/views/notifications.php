<?php
$pageTitle = $pageTitle ?? 'Notifications';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-3xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                <p class="text-sm text-gray-500 mt-1">Stay updated on your applications and announcements</p>
            </div>
            <?php if (!empty($notifications)): ?>
            <form action="/api/notifications/read-all" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="text-sm font-medium text-primary-600 hover:text-primary-700">Mark all as read</button>
            </form>
            <?php endif; ?>
        </div>

        <div class="space-y-3">
            <?php if (empty($notifications)): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-gray-400 text-lg">No notifications yet</p>
                    <p class="text-gray-400 text-sm mt-1">You'll see updates about your applications here</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $notif): ?>
                <a href="<?= $notif['link'] ?? '#' ?>"
                   class="block bg-white rounded-xl border shadow-sm p-4 hover:shadow-md transition-all <?= $notif['is_read'] ? 'border-gray-200' : 'border-primary-200 bg-primary-50/20' ?>">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg <?= $notif['is_read'] ? 'bg-gray-100' : 'bg-primary-100' ?> flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5 <?= $notif['is_read'] ? 'text-gray-400' : 'text-primary-500' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold <?= $notif['is_read'] ? 'text-gray-700' : 'text-gray-900' ?>"><?= e($notif['title']) ?></p>
                            <p class="text-sm text-gray-500 mt-0.5"><?= e($notif['message']) ?></p>
                            <p class="text-xs text-gray-400 mt-1"><?= timeAgo($notif['created_at']) ?></p>
                        </div>
                        <?php if (!$notif['is_read']): ?>
                        <span class="w-2 h-2 bg-primary-500 rounded-full shrink-0 mt-2"></span>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="flex items-center justify-between pt-4">
                    <p class="text-sm text-gray-500">Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?></p>
                    <div class="flex gap-2">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="?page=<?= $pagination['current_page'] - 1 ?>" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Previous</a>
                        <?php endif; ?>
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="?page=<?= $pagination['current_page'] + 1 ?>" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Next</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
