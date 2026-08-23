<?php
$pageTitle = $pageTitle ?? 'Browse Jobs';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Search Header -->
    <div class="bg-gradient-to-r from-gray-900 to-primary-950 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left">
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Find Your Dream Career</h1>
            <p class="text-gray-300 mt-2 text-sm md:text-base">Browse premium opportunities matching your skills and preferences.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <aside class="w-full lg:w-72 shrink-0">
                <form action="/jobs" method="GET" id="filters-form" class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <h2 class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Filters
                        </h2>
                        <?php
                        $hasActiveFilters = !empty($filters['q']) || !empty($filters['location']) || !empty($filters['job_type']) || !empty($filters['department_id']) || !empty($filters['category_id']);
                        ?>
                        <?php if ($hasActiveFilters): ?>
                            <a href="/jobs" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Clear all</a>
                        <?php endif; ?>
                    </div>

                    <!-- Profile (Query) -->
                    <div>
                        <label for="profile_q" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Profile</label>
                        <input type="text" id="profile_q" name="q" value="<?= e($filters['q']) ?>" placeholder="e.g. SDE, Marketing, Writer"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="loc" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Location</label>
                        <input type="text" id="loc" name="location" value="<?= e($filters['location']) ?>" placeholder="e.g. Pune, Remote"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
                    </div>

                    <!-- Job Type -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2.5">Job Type</label>
                        <div class="space-y-2">
                            <?php foreach ($jobTypes as $type): ?>
                                <?php
                                $isChecked = false;
                                if (is_array($filters['job_type'])) {
                                    $isChecked = in_array($type, $filters['job_type']);
                                } else {
                                    $isChecked = ($filters['job_type'] === $type);
                                }
                                ?>
                                <label class="flex items-center gap-2.5 text-sm text-gray-600 hover:text-gray-900 cursor-pointer">
                                    <input type="checkbox" name="job_type[]" value="<?= $type ?>" <?= $isChecked ? 'checked' : '' ?>
                                           onchange="this.form.submit()"
                                           class="rounded text-primary-600 focus:ring-primary-500 border-gray-300 w-4 h-4">
                                    <?= ucfirst(e($type)) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2.5">Department</label>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-1 custom-scrollbar">
                            <?php foreach ($departments as $dept): ?>
                                <?php
                                $isChecked = false;
                                if (is_array($filters['department_id'])) {
                                    $isChecked = in_array($dept['id'], $filters['department_id']);
                                } else {
                                    $isChecked = ($filters['department_id'] == $dept['id']);
                                }
                                ?>
                                <label class="flex items-center gap-2.5 text-sm text-gray-600 hover:text-gray-900 cursor-pointer">
                                    <input type="checkbox" name="department_id[]" value="<?= $dept['id'] ?>" <?= $isChecked ? 'checked' : '' ?>
                                           onchange="this.form.submit()"
                                           class="rounded text-primary-600 focus:ring-primary-500 border-gray-300 w-4 h-4">
                                    <?= e($dept['name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Category -->
                    <?php if (!empty($categories)): ?>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2.5">Category</label>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-1 custom-scrollbar">
                            <?php foreach ($categories as $cat): ?>
                                <?php
                                $isChecked = false;
                                if (is_array($filters['category_id'])) {
                                    $isChecked = in_array($cat['id'], $filters['category_id']);
                                } else {
                                    $isChecked = ($filters['category_id'] == $cat['id']);
                                }
                                ?>
                                <label class="flex items-center gap-2.5 text-sm text-gray-600 hover:text-gray-900 cursor-pointer">
                                    <input type="checkbox" name="category_id[]" value="<?= $cat['id'] ?>" <?= $isChecked ? 'checked' : '' ?>
                                           onchange="this.form.submit()"
                                           class="rounded text-primary-600 focus:ring-primary-500 border-gray-300 w-4 h-4">
                                    <?= e($cat['name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </form>
            </aside>

            <!-- Job Listings -->
            <div class="flex-1">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm text-gray-500"><?= $pagination['total'] ?> job(s) found</p>
                </div>

                <?php if (empty($jobs)): ?>
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <p class="text-gray-400 text-lg">No jobs match your criteria</p>
                        <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or search terms</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($jobs as $job): ?>
                        <a href="/jobs/<?= $job['id'] ?>" class="block bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-lg hover:border-primary-200 transition-all duration-200 group">
                            <!-- Title & Company info -->
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-600 transition-colors"><?= e($job['title']) ?></h3>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-sm font-semibold text-gray-500"><?= e($job['company_name'] ?? 'Company') ?></span>
                                        <?php if ($job['status'] === 'active'): ?>
                                            <span class="px-2 py-0.5 text-xs font-semibold text-blue-600 bg-blue-50 border border-blue-100 rounded-md">Actively hiring</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if (!empty($job['logo_path'])): ?>
                                    <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-10 h-10 rounded-lg object-cover border border-gray-100 shrink-0">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center shrink-0">
                                        <span class="text-sm font-bold text-primary-600"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Details Row (Location, Salary, Experience) -->
                            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-500 font-medium">
                                <?php if (!empty($job['location'])): ?>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                        <?= e($job['location']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($job['salary_range'])): ?>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <?= e(formatSalary($job['salary_range'])) ?>
                                    </span>
                                <?php endif; ?>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <?= !empty($job['experience_required']) ? e($job['experience_required']) : 'Fresher / No experience required' ?>
                                </span>
                            </div>

                            <!-- Job Description Snippet -->
                            <?php if (!empty($job['description'])): ?>
                                <div class="mt-4 flex items-start gap-1.5 text-xs text-gray-500 leading-relaxed">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <div class="line-clamp-2"><?= e(strip_tags($job['description'])) ?></div>
                                </div>
                            <?php endif; ?>

                            <!-- Card Footer Tags & Action -->
                            <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <!-- Post date pill in green -->
                                    <span class="px-2.5 py-1 text-xs font-semibold text-green-700 bg-green-50 rounded-full flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <?= timeAgo($job['created_at']) ?>
                                    </span>
                                    <span class="px-2.5 py-1 text-xs font-semibold text-gray-600 bg-gray-50 rounded-full border border-gray-200"><?= ucfirst(e($job['job_type'])) ?></span>
                                    <?php if (!empty($job['is_featured'])): ?>
                                        <span class="px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 rounded-full border border-amber-200">Featured</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:text-primary-700">
                                    <?= !empty($job['external_apply_url']) ? 'Apply on other site' : 'Apply Now' ?>
                                    <svg class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($pagination['total_pages'] > 1): ?>
                    <div class="mt-8 flex items-center justify-center gap-2">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1])) ?>"
                               class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">← Previous</a>
                        <?php endif; ?>

                        <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                            <a href="?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>"
                               class="px-4 py-2 text-sm rounded-lg <?= $i == $pagination['current_page'] ? 'bg-primary-600 text-white' : 'border border-gray-300 hover:bg-gray-50' ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1])) ?>"
                               class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Next →</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('#filters-form input[type="text"]');
    inputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    });
});
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
