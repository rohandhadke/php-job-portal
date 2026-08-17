<?php
$pageTitle = $pageTitle ?? 'My Courses';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_institute.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Courses</h1>
                <p class="text-sm text-gray-500 mt-1">Manage published courses and study resources</p>
            </div>
            <a href="/institute/courses/create" class="px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">+ Create Course</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <?php if (empty($courses)): ?>
                <div class="p-12 text-center text-gray-400 text-sm">No courses found. Click "+ Create Course" to add one.</div>
            <?php else: ?>
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase">
                            <th class="px-6 py-3 text-left">Course Title</th>
                            <th class="px-6 py-3 text-center">Duration</th>
                            <th class="px-6 py-3 text-center">Price</th>
                            <th class="px-6 py-3 text-center">Enrolled Students</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($courses as $c): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-900"><?= e($c['title']) ?></td>
                            <td class="px-6 py-4 text-center text-gray-500"><?= e($c['duration'] ?: 'N/A') ?></td>
                            <td class="px-6 py-4 text-center font-bold text-emerald-600"><?= $c['price'] > 0 ? formatCurrency($c['price']) : 'Free' ?></td>
                            <td class="px-6 py-4 text-center font-bold text-gray-900"><?= $c['student_count'] ?></td>
                            <td class="px-6 py-4 text-right">
                                <a href="/courses/<?= $c['id'] ?>" class="text-primary-600 font-medium hover:underline">View Page →</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
