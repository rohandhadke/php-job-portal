<?php
$pageTitle = $pageTitle ?? 'Contact Form Submissions';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Contact Form Inquiries</h1>
            <p class="text-sm text-gray-500 mt-1">Review messages submitted through the public contact form</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <?php if (empty($messages)): ?>
                <div class="p-8 text-center text-gray-400 text-sm">No messages received yet.</div>
            <?php else: ?>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($messages as $msg): ?>
                        <div class="p-6 space-y-2 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-gray-900 text-sm"><?= e($msg['name']) ?> (<a href="mailto:<?= e($msg['email']) ?>" class="text-primary-600 underline"><?= e($msg['email']) ?></a>)</span>
                                <span class="text-gray-400"><?= formatDateTime($msg['created_at']) ?></span>
                            </div>
                            <p class="text-sm font-semibold text-gray-800">Subject: <?= e($msg['subject']) ?></p>
                            <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded border border-gray-100"><?= nl2br(e($msg['message'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
