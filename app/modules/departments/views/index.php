<?php
$pageTitle = $pageTitle ?? 'Manage Departments';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Departments</h1>
                <p class="text-sm text-gray-500 mt-1">Manage academic departments — used to tag students, jobs, and events</p>
            </div>
        </div>

        <!-- Add New Department -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Add New Department</h2>
            <form action="/admin/departments/store" method="POST" class="flex flex-col sm:flex-row gap-3">
                <?= csrf_field() ?>
                <input type="text" name="name" required placeholder="Department name (e.g. Computer Engineering)"
                       class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                <input type="text" name="code" required placeholder="Code (e.g. COMP)" maxlength="20"
                       class="w-full sm:w-32 px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none uppercase">
                <button type="submit"
                        class="px-6 py-2.5 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors whitespace-nowrap">
                    Add Department
                </button>
            </form>
        </div>

        <!-- Departments List -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Code</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Students</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Jobs</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($departments)): ?>
                        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">No departments yet. Add one above.</td></tr>
                    <?php else: ?>
                        <?php foreach ($departments as $dept): ?>
                        <tr class="hover:bg-gray-50 transition-colors" id="dept-row-<?= $dept['id'] ?>">
                            <!-- View Mode -->
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dept-view-<?= $dept['id'] ?>"><?= e($dept['name']) ?></td>
                            <td class="px-6 py-4 dept-view-<?= $dept['id'] ?>">
                                <span class="inline-block px-2.5 py-0.5 text-xs font-semibold bg-gray-100 text-gray-700 rounded-full"><?= e($dept['code']) ?></span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500 dept-view-<?= $dept['id'] ?>"><?= $dept['student_count'] ?></td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500 dept-view-<?= $dept['id'] ?>"><?= $dept['job_count'] ?></td>
                            <td class="px-6 py-4 text-right dept-view-<?= $dept['id'] ?>">
                                <button onclick="toggleEdit(<?= $dept['id'] ?>)" class="text-primary-600 hover:text-primary-700 text-sm font-medium mr-3">Edit</button>
                                <?php if ($dept['student_count'] == 0 && $dept['job_count'] == 0): ?>
                                <form action="/admin/departments/<?= $dept['id'] ?>/delete" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this department?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                                </form>
                                <?php endif; ?>
                            </td>

                            <!-- Edit Mode (hidden by default) -->
                            <td colspan="5" class="px-6 py-4 hidden dept-edit-<?= $dept['id'] ?>">
                                <form action="/admin/departments/<?= $dept['id'] ?>/update" method="POST" class="flex items-center gap-3">
                                    <?= csrf_field() ?>
                                    <input type="text" name="name" value="<?= e($dept['name']) ?>" required
                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                                    <input type="text" name="code" value="<?= e($dept['code']) ?>" required maxlength="20"
                                           class="w-28 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none uppercase">
                                    <button type="submit" class="px-4 py-2 bg-primary-600 text-white text-sm rounded-lg hover:bg-primary-700">Save</button>
                                    <button type="button" onclick="toggleEdit(<?= $dept['id'] ?>)" class="px-4 py-2 text-gray-600 text-sm rounded-lg hover:bg-gray-100">Cancel</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
function toggleEdit(id) {
    document.querySelectorAll('.dept-view-' + id).forEach(el => el.classList.toggle('hidden'));
    document.querySelectorAll('.dept-edit-' + id).forEach(el => el.classList.toggle('hidden'));
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
