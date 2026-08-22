<?php
$pageTitle = $pageTitle ?? 'College Dashboard';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_college.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome, <?= e($profile['college_name'] ?? $profile['name']) ?></h1>
            <p class="text-sm text-gray-500 mt-1">Manage campus events and student registrations</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <p class="text-sm text-gray-500">Registered Students</p>
                <p class="text-3xl font-extrabold text-primary-600 mt-1"><?= $stats['total_students'] ?></p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                <p class="text-sm text-gray-500">Hosted Events</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1"><?= $stats['total_events'] ?></p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-900">Campus Quick Actions</h2>
            </div>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="/college/events/create" class="p-4 rounded-lg border border-gray-200 hover:border-amber-400 hover:shadow-md transition-all flex items-center gap-3">
                    <span class="text-2xl">🎤</span>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Post New Campus Event</p>
                        <p class="text-xs text-gray-400">Seminars, workshops & fests</p>
                    </div>
                </a>
                <a href="/college/students" class="p-4 rounded-lg border border-gray-200 hover:border-primary-400 hover:shadow-md transition-all flex items-center gap-3">
                    <span class="text-2xl">🎓</span>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Manage Student Roster</p>
                        <p class="text-xs text-gray-400">View roster & bulk CSV import</p>
                    </div>
                </a>
            </div>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
