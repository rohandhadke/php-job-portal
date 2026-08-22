<?php
$pageTitle = $pageTitle ?? 'User Timeline';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Activity Audit Log</h1>
                <p class="text-sm text-gray-500 mt-1">Full engagement history for <span class="font-semibold text-gray-900"><?= e($user['name']) ?></span> (<?= e($user['email']) ?> — <?= ucfirst(e($user['role_name'])) ?>)</p>
            </div>
            <a href="/admin/tracking" class="text-sm font-medium text-gray-600 hover:text-gray-900">← Back to Heatmap</a>
        </div>

        <!-- User Top Interest Categories -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-8">
            <h2 class="text-base font-bold text-gray-900 mb-3">Calculated User Interest Scores</h2>
            <?php if (empty($interests)): ?>
                <p class="text-sm text-gray-400">No category scores accumulated for this user.</p>
            <?php else: ?>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($interests as $inst): ?>
                        <div class="px-3 py-1.5 bg-primary-50 border border-primary-200 rounded-lg text-xs font-semibold text-primary-800 flex items-center gap-2">
                            <span><?= e($inst['category']) ?></span>
                            <span class="bg-primary-600 text-white px-1.5 py-0.5 rounded-md text-[10px]"><?= $inst['score'] ?> pts</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Timeline Log -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-gray-900 mb-6">Activity Timeline</h2>

            <?php if (empty($timeline)): ?>
                <p class="text-sm text-gray-400 py-8 text-center">No logged events found for this user.</p>
            <?php else: ?>
                <div class="relative border-l-2 border-gray-200 ml-4 space-y-6">
                    <?php foreach ($timeline as $item): ?>
                    <div class="ml-6 relative">
                        <!-- Dot -->
                        <span class="absolute -left-[31px] top-1.5 w-3 h-3 rounded-full bg-primary-500 ring-4 ring-white"></span>
                        <div class="bg-gray-50 rounded-lg border border-gray-100 p-4">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-gray-900 uppercase tracking-wider text-[11px] px-2 py-0.5 bg-gray-200 rounded"><?= e($item['action_type']) ?></span>
                                <span class="text-gray-400"><?= formatDateTime($item['created_at']) ?></span>
                            </div>
                            <p class="text-sm text-gray-800 font-medium mt-1">
                                Entity: <span class="font-semibold text-primary-700"><?= e($item['entity_type']) ?></span>
                                <?php if ($item['entity_id']): ?> (ID: #<?= $item['entity_id'] ?>)<?php endif; ?>
                            </p>
                            <?php if (!empty($item['meta_json'])): ?>
                                <pre class="mt-2 text-xs bg-gray-900 text-gray-200 p-2 rounded overflow-x-auto"><?= e($item['meta_json']) ?></pre>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
