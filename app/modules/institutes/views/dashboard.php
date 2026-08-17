<?php
$pageTitle = $pageTitle ?? 'Institute Dashboard';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_institute.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome, <?= e($profile['institute_name'] ?? $profile['name']) ?></h1>
            <p class="text-sm text-gray-500 mt-1">Manage your training courses and student enrollments</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Courses</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1"><?= $stats['total_courses'] ?></p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Active Courses</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1"><?= $stats['active_courses'] ?></p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Enrolled Students</p>
                <p class="text-3xl font-extrabold text-primary-600 mt-1"><?= $stats['total_students'] ?></p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">My Courses</h2>
                <a href="/institute/courses/create" class="px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">+ Post New Course</a>
            </div>

            <?php if (empty($recentCourses)): ?>
                <p class="text-sm text-gray-400 py-6 text-center">No courses published yet.</p>
            <?php else: ?>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($recentCourses as $c): ?>
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-900 text-sm"><?= e($c['title']) ?></p>
                                <p class="text-xs text-gray-400"><?= $c['student_count'] ?> student(s) enrolled · <?= formatCurrency($c['price']) ?></p>
                            </div>
                            <a href="/courses/<?= $c['id'] ?>" class="text-xs font-semibold text-primary-600 hover:underline">View →</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
