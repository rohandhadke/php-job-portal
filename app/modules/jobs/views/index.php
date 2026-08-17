<?php
$pageTitle = $pageTitle ?? 'Browse Jobs';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Search Header -->
    <div class="bg-gradient-to-r from-gray-900 to-primary-900 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-white mb-6">Find Your Next Opportunity</h1>
            <form action="/jobs" method="GET" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Job title, keyword, or company"
                           class="w-full pl-10 pr-4 py-3 rounded-lg text-sm bg-white/10 backdrop-blur-sm text-white placeholder-gray-400 border border-white/20 focus:ring-2 focus:ring-primary-400 focus:border-transparent outline-none">
                </div>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <input type="text" name="location" value="<?= e($filters['location']) ?>" placeholder="Location"
                           class="w-full md:w-48 pl-10 pr-4 py-3 rounded-lg text-sm bg-white/10 backdrop-blur-sm text-white placeholder-gray-400 border border-white/20 focus:ring-2 focus:ring-primary-400 focus:border-transparent outline-none">
                </div>
                <button type="submit" class="px-6 py-3 bg-primary-500 text-white font-medium rounded-lg hover:bg-primary-600 transition-colors whitespace-nowrap">
                    Search Jobs
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <aside class="w-full lg:w-64 shrink-0">
                <form action="/jobs" method="GET" class="space-y-5">
                    <!-- Preserve search query -->
                    <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                    <input type="hidden" name="location" value="<?= e($filters['location']) ?>">

                    <!-- Job Type -->
                    <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Job Type</h3>
                        <select name="job_type" onchange="this.form.submit()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-primary-500 outline-none">
                            <option value="">All Types</option>
                            <?php foreach ($jobTypes as $type): ?>
                                <option value="<?= $type ?>" <?= $filters['job_type'] === $type ? 'selected' : '' ?>><?= ucfirst($type) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Department</h3>
                        <select name="department_id" onchange="this.form.submit()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-primary-500 outline-none">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= $filters['department_id'] == $dept['id'] ? 'selected' : '' ?>><?= e($dept['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Category -->
                    <?php if (!empty($categories)): ?>
                    <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Category</h3>
                        <select name="category_id" onchange="this.form.submit()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-primary-500 outline-none">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <!-- Clear Filters -->
                    <?php if (array_filter($filters)): ?>
                    <a href="/jobs" class="block text-center text-sm font-medium text-primary-600 hover:text-primary-700">Clear all filters</a>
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
                        <a href="/jobs/<?= $job['id'] ?>" class="block bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-primary-200 transition-all duration-200 group">
                            <div class="flex items-start gap-4">
                                <?php if (!empty($job['logo_path'])): ?>
                                    <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shrink-0">
                                <?php else: ?>
                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center shrink-0">
                                        <span class="text-xl font-bold text-primary-600"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="text-base font-semibold text-gray-900 group-hover:text-primary-600 transition-colors"><?= e($job['title']) ?></h3>
                                            <p class="text-sm text-gray-500 mt-0.5"><?= e($job['company_name'] ?? 'Company') ?></p>
                                        </div>
                                        <?php if (!empty($job['is_featured'])): ?>
                                            <span class="shrink-0 px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full">Featured</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <?php if (!empty($job['location'])): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                            <?= e($job['location']) ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php if (!empty($job['job_type'])): ?>
                                        <span class="px-2.5 py-1 text-xs bg-primary-50 text-primary-700 rounded-full font-medium"><?= ucfirst(e($job['job_type'])) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($job['salary_range'])): ?>
                                        <span class="px-2.5 py-1 text-xs bg-emerald-50 text-emerald-700 rounded-full font-medium"><?= e($job['salary_range']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-400">Posted <?= timeAgo($job['created_at']) ?></p>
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

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
