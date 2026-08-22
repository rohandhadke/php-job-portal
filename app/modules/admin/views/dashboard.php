<?php
$pageTitle = $pageTitle ?? 'Admin Dashboard';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Admin Control Center</h1>
            <p class="text-sm text-gray-500 mt-1">Platform metrics, user activity, and pending actions</p>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-400 uppercase">Total Users</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1"><?= number_format($stats['total_users']) ?></p>
                <p class="text-xs text-gray-500 mt-1"><?= $stats['total_students'] ?> Students · <?= $stats['total_employers'] ?> Employers</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-400 uppercase">Active Jobs</p>
                <p class="text-3xl font-extrabold text-primary-600 mt-1"><?= number_format($stats['active_jobs']) ?></p>
                <p class="text-xs text-gray-500 mt-1">Out of <?= $stats['total_jobs'] ?> total postings</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-400 uppercase">Applications</p>
                <p class="text-3xl font-extrabold text-purple-600 mt-1"><?= number_format($stats['total_apps']) ?></p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-gray-400 uppercase">Paid Revenue</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1"><?= formatCurrency($stats['total_revenue']) ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Registrations -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-900">Recent User Registrations</h2>
                    <a href="/admin/users" class="text-xs font-semibold text-primary-600 hover:underline">Manage All &rarr;</a>
                </div>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($recentUsers as $u): ?>
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-gray-900"><?= e($u['name']) ?></p>
                            <p class="text-xs text-gray-500"><?= e($u['email']) ?></p>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-primary-50 text-primary-700">
                            <?= ucfirst(e($u['role_name'])) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pending Approvals Banner -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-bold text-gray-900 mb-2">Pending Approvals Queue</h2>
                    <p class="text-sm text-gray-600">Review pending job postings requiring administrative sign-off.</p>
                    <div class="mt-6 flex items-center gap-3">
                        <span class="text-4xl font-extrabold text-amber-500"><?= $pendingApprovalsCount ?></span>
                        <span class="text-sm text-gray-500">items pending approval</span>
                    </div>
                </div>
                <a href="/admin/approvals" class="mt-6 w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg text-center shadow-md">
                    Review Approvals Queue
                </a>
            </div>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
