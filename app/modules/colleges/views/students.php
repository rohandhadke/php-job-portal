<?php
$pageTitle = $pageTitle ?? 'Registered Students Roster';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_college.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Roster & Bulk CSV Import</h1>
            <p class="text-sm text-gray-500 mt-1">Manage enrolled students and register students in bulk using CSV format</p>
        </div>

        <!-- CSV Bulk Import Form -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-8">
            <h2 class="text-base font-bold text-gray-900 mb-2">📥 Bulk Import Students via CSV</h2>
            <p class="text-xs text-gray-500 mb-4">
                Upload a CSV file containing student accounts. Columns expected in order:<br>
                <code class="bg-gray-100 px-1.5 py-0.5 rounded text-gray-800">name, email, password, department_code</code>
            </p>

            <form action="/college/students/import" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-4">
                <?= csrf_field() ?>
                <input type="file" name="student_csv" accept=".csv" required
                       class="text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-md whitespace-nowrap">
                    Upload & Process CSV
                </button>
            </form>
        </div>

        <!-- Registered Students Table -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-sm font-bold text-gray-900">Enrolled Students (<?= count($students) ?> total)</h3>
            </div>

            <?php if (empty($students)): ?>
                <div class="p-8 text-center text-gray-400 text-sm">No students registered under this college yet. Use the CSV import tool above to register students.</div>
            <?php else: ?>
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase">
                            <th class="px-6 py-3 text-left">Student Name</th>
                            <th class="px-6 py-3 text-left">Email Address</th>
                            <th class="px-6 py-3 text-left">Department</th>
                            <th class="px-6 py-3 text-left">Education</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($students as $st): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-900"><?= e($st['name']) ?></td>
                            <td class="px-6 py-4 text-gray-600"><?= e($st['email']) ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="px-2.5 py-0.5 bg-primary-50 text-primary-700 font-semibold text-xs rounded-full">
                                    <?= e($st['department_name'] ?: 'Unassigned') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs"><?= e($st['education'] ?: '—') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
