<?php
$pageTitle = $pageTitle ?? 'Pricing Plans';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Job Listing Pricing Plans</h1>
                <p class="text-sm text-gray-500 mt-1">Configure packages available for employers</p>
            </div>
            <a href="/admin/plans/create" class="px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">+ Create Plan</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($plans as $plan): ?>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-gray-900 text-lg"><?= e($plan['name']) ?></h3>
                            <span class="px-2 py-0.5 text-xs font-bold rounded-full <?= $plan['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' ?>">
                                <?= $plan['is_active'] ? 'Active' : 'Disabled' ?>
                            </span>
                        </div>
                        <p class="text-2xl font-extrabold text-gray-900 mb-2">₹<?= number_format($plan['price'], 0) ?></p>
                        <p class="text-xs text-gray-500">Max Job Posts: <strong><?= $plan['max_job_posts'] ?></strong></p>
                        <?php if ($plan['is_featured']): ?>
                            <p class="text-xs font-bold text-amber-600 mt-2">⭐ Includes Featured Badge</p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <form action="/admin/plans/<?= $plan['id'] ?>/toggle" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-xs font-semibold text-gray-600 hover:underline">
                                <?= $plan['is_active'] ? 'Disable' : 'Enable' ?>
                            </button>
                        </form>
                        <a href="/admin/plans/<?= $plan['id'] ?>/edit" class="text-xs font-semibold text-primary-600 hover:underline">Edit Plan &rarr;</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
