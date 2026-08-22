<?php
$pageTitle = $pageTitle ?? 'Edit Job';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php 
    if (Auth::isAdmin()) {
        include BASE_PATH . '/app/shared/layouts/sidebar_admin.php';
    } else {
        include BASE_PATH . '/app/shared/layouts/sidebar_employer.php';
    }
    ?>

    <main class="flex-1 p-6 lg:p-8 max-w-4xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Job Listing</h1>
                <p class="text-sm text-gray-500 mt-1">Update details for "<?= e($job['title']) ?>"</p>
            </div>
            <a href="/employer/jobs" class="text-sm font-medium text-gray-600 hover:text-gray-900">← Back to jobs</a>
        </div>

        <form action="/employer/jobs/<?= $job['id'] ?>/update" method="POST" class="space-y-6">
            <?= csrf_field() ?>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <!-- Title, Company Name (Admin) & Status -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div class="<?= Auth::isAdmin() ? 'md:col-span-2' : 'md:col-span-3' ?>">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Job Title *</label>
                        <input type="text" id="title" name="title" value="<?= e($job['title']) ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <?php if (Auth::isAdmin()): ?>
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1.5">Company Name *</label>
                        <input type="text" id="company_name" name="company_name" value="<?= e($job['company_name'] ?? '') ?>" required
                               placeholder="e.g. Google India, Tech Corp"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <?php endif; ?>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Listing Status</label>
                        <select id="status" name="status"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                            <option value="active" <?= $job['status'] === 'active' ? 'selected' : '' ?>>Active (Published)</option>
                            <option value="closed" <?= $job['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                            <option value="draft" <?= $job['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>
                </div>

                <!-- Type & Category & Location -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1.5">Job Type *</label>
                        <select id="job_type" name="job_type" required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                            <?php foreach ($jobTypes as $type): ?>
                                <option value="<?= $type ?>" <?= $job['job_type'] === $type ? 'selected' : '' ?>><?= ucfirst($type) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select id="category_id" name="category_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $job['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location *</label>
                        <input type="text" id="location" name="location" value="<?= e($job['location']) ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                </div>

                <!-- External URL & Admin Features -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="external_apply_url" class="block text-sm font-medium text-gray-700 mb-1.5">External Apply URL (Optional)</label>
                        <input type="url" id="external_apply_url" name="external_apply_url" value="<?= e($job['external_apply_url'] ?? '') ?>"
                               placeholder="e.g. https://company.com/careers/apply"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        <p class="text-xs text-gray-400 mt-1">If set, applicants will be redirected to this link in a new tab instead of applying locally.</p>
                    </div>
                    <?php if (Auth::isAdmin()): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Feature Job Listing</label>
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-sm">
                            <input type="checkbox" name="is_featured" value="1" <?= !empty($job['is_featured']) ? 'checked' : '' ?> class="rounded text-primary-600 focus:ring-primary-500">
                            <span class="text-gray-700 font-medium">Pin this job to the top (Featured)</span>
                        </label>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Salary & Deadline -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="salary_range" class="block text-sm font-medium text-gray-700 mb-1.5">Salary Display</label>
                        <input type="text" id="salary_range" name="salary_range" value="<?= e($job['salary_range']) ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-1.5">Min Salary (Annual ₹)</label>
                        <input type="number" id="salary_min" name="salary_min" value="<?= e($job['salary_min']) ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700 mb-1.5">Application Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="<?= e($job['deadline']) ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                </div>

                <!-- Target Departments -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-gray-700">Target Departments</label>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-primary-600 hover:text-primary-700 cursor-pointer">
                            <input type="checkbox" id="select-all-departments" class="rounded text-primary-600 focus:ring-primary-500 w-3.5 h-3.5">
                            Select All
                        </label>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <?php foreach ($departments as $dept): ?>
                            <?php $isChecked = in_array($dept['id'], $jobDeptIds); ?>
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-sm">
                                <input type="checkbox" name="department_ids[]" value="<?= $dept['id'] ?>" <?= $isChecked ? 'checked' : '' ?> class="dept-checkbox rounded text-primary-600 focus:ring-primary-500">
                                <span class="text-gray-700 font-medium"><?= e($dept['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Job Description *</label>
                    <textarea id="description" name="description" rows="6" required
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= e($job['description']) ?></textarea>
                </div>

                <!-- Requirements -->
                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700 mb-1.5">Requirements & Qualifications</label>
                    <textarea id="requirements" name="requirements" rows="4"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= e($job['requirements']) ?></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="/employer/jobs" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md">
                    Update Job
                </button>
            </div>
        </form>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all-departments');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function(e) {
            const isChecked = e.target.checked;
            document.querySelectorAll('.dept-checkbox').forEach(cb => {
                cb.checked = isChecked;
            });
        });
    }
});
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
