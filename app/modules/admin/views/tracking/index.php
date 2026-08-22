<?php
$pageTitle = $pageTitle ?? 'Interest Tracking Heatmap';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Interest Tracking Engine</h1>
                <p class="text-sm text-gray-500 mt-1">Real-time aggregate interest heatmaps and user action logs</p>
            </div>
            <div class="flex gap-3">
                <a href="/admin/tracking/segments" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Target Segments</a>
                <a href="/admin/trigger-rules" class="px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">Trigger Rules</a>
            </div>
        </div>

        <!-- Interest Heatmap Cards -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span>🔥</span> Top Category Interest Heatmap
            </h2>
            <?php if (empty($topCategories)): ?>
                <p class="text-sm text-gray-400">No interest scores accumulated yet.</p>
            <?php else: ?>
                <?php
                $maxScore = max(array_column($topCategories, 'total_score')) ?: 1;
                ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($topCategories as $cat): ?>
                        <?php $percentage = min(100, round(($cat['total_score'] / $maxScore) * 100)); ?>
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100">
                            <div class="flex justify-between text-sm font-semibold text-gray-900 mb-1">
                                <span><?= e($cat['category']) ?></span>
                                <span class="text-primary-600"><?= number_format($cat['total_score']) ?> pts</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 my-2">
                                <div class="bg-gradient-to-r from-primary-500 to-purple-600 h-2 rounded-full" style="width: <?= $percentage ?>%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500">
                                <span><?= number_format($cat['user_count']) ?> distinct user(s)</span>
                                <a href="/admin/tracking/segments?category=<?= urlencode($cat['category']) ?>" class="text-primary-600 font-medium hover:underline">View users →</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Real-time Activity Stream & Rule Triggers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Raw Log Stream -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Live User Activity Feed</h2>
                <?php if (empty($recentActivities)): ?>
                    <p class="text-sm text-gray-400">No recent activity recorded.</p>
                <?php else: ?>
                    <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                        <?php foreach ($recentActivities as $act): ?>
                        <div class="py-3 flex items-center justify-between text-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary-50 text-primary-600 font-bold text-xs flex items-center justify-center">
                                    <?= strtoupper(substr($act['user_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">
                                        <a href="/admin/tracking/user/<?= $act['user_id'] ?>" class="hover:text-primary-600 hover:underline"><?= e($act['user_name']) ?></a>
                                        <span class="font-normal text-gray-500">performed</span>
                                        <span class="font-semibold text-primary-700"><?= e($act['action_type']) ?></span>
                                        <span class="font-normal text-gray-500">on <?= e($act['entity_type']) ?></span>
                                    </p>
                                    <p class="text-xs text-gray-400"><?= e($act['user_email']) ?> (<?= e($act['role_name']) ?>)</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500 whitespace-nowrap"><?= formatDateTime($act['created_at']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Trigger Rule Notifications -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Rule Triggers Log</h2>
                <?php if (empty($recentTriggers)): ?>
                    <p class="text-sm text-gray-400">No rule triggers fired recently.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentTriggers as $trig): ?>
                            <div class="p-3 rounded-lg bg-amber-50 border border-amber-100 text-xs">
                                <p class="font-semibold text-amber-900"><?= e($trig['type']) ?></p>
                                <p class="text-amber-800 mt-1"><?= e($trig['message']) ?></p>
                                <p class="text-amber-600 mt-1 text-[10px]"><?= formatDateTime($trig['created_at']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
