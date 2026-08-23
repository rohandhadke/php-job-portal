<?php
$pageTitle = $pageTitle ?? 'My Job Listings';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)] bg-gray-50/70">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-6xl space-y-6">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-gray-900 flex items-center gap-2">
                    <span>💼</span> My Job Listings
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">Manage your posted technical job openings and review candidate submissions</p>
            </div>
            <div class="flex items-center gap-3">
                <?php if (!empty($activePlan)): ?>
                    <span class="px-3 py-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-xl">
                        ⚡ <?= $activePlan['remaining_posts'] ?> Posts Left
                    </span>
                <?php endif; ?>
                <a href="/employer/jobs/create" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 text-white text-xs font-bold rounded-xl shadow transition-all flex items-center gap-1.5">
                    <span>+</span> Post a New Job
                </a>
            </div>
        </div>

        <!-- Filter Tabs & Sort Controls Bar -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <!-- Status Tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-bold">
                    <?php
                    $jobStatusTabs = [
                        null     => ['label' => 'All Jobs', 'count' => $counts['all'] ?? count($jobs)],
                        'active' => ['label' => 'Active',   'count' => $counts['active'] ?? 0],
                        'paused' => ['label' => 'Paused',   'count' => $counts['paused'] ?? 0],
                        'closed' => ['label' => 'Closed',   'count' => $counts['closed'] ?? 0],
                    ];
                    foreach ($jobStatusTabs as $stKey => $tab):
                        $isActive = ($currentStatus === $stKey) || ($stKey === null && empty($currentStatus));
                        $url = '/employer/jobs?' . http_build_query(array_filter([
                            'status' => $stKey,
                            'sort'   => $currentSort,
                        ]));
                    ?>
                    <a href="<?= $url ?>"
                       class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition-all flex items-center gap-1.5 <?= $isActive ? 'bg-purple-600 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                        <span><?= $tab['label'] ?></span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] <?= $isActive ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' ?>">
                            <?= $tab['count'] ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Sort Control -->
                <div class="flex items-center gap-2 shrink-0">
                    <label for="job-sort-select" class="text-xs font-bold text-gray-500 uppercase tracking-wider">Sort Listings:</label>
                    <select id="job-sort-select" onchange="window.location.href=this.value"
                            class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:ring-2 focus:ring-purple-500 outline-none">
                        <?php
                        $jobSortOptions = [
                            'newest'          => '📅 Recently Posted',
                            'oldest'          => '📅 Oldest First',
                            'applicants_desc' => '👥 Most Applicants First',
                            'title_asc'       => '🔤 Job Title (A - Z)',
                            'deadline_asc'    => '⏳ Deadline Soonest',
                        ];
                        foreach ($jobSortOptions as $optVal => $optLabel):
                            $optUrl = '/employer/jobs?' . http_build_query(array_filter([
                                'status' => $currentStatus,
                                'sort'   => $optVal,
                            ]));
                        ?>
                            <option value="<?= $optUrl ?>" <?= $currentSort === $optVal ? 'selected' : '' ?>>
                                <?= $optLabel ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
        </div>

        <?php if (empty($jobs)): ?>
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm text-center py-16 px-4">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-purple-50 flex items-center justify-center text-2xl text-purple-600 mb-3">
                    💼
                </div>
                <h3 class="text-lg font-bold text-gray-900">No Job Listings Found</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                    <?= !empty($currentStatus) ? 'No jobs currently matching "' . ucfirst($currentStatus) . '" status.' : 'Post your first opening to start discovering and reviewing top applicants.' ?>
                </p>
                <a href="/employer/jobs/create" class="mt-4 inline-block px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl shadow">
                    + Post a Job Now
                </a>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Job Title &amp; Details</th>
                            <th class="px-6 py-4 text-center hidden md:table-cell">Type</th>
                            <th class="px-6 py-4 text-center">Applicants</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        <?php foreach ($jobs as $job): ?>
                        <tr class="hover:bg-purple-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <a href="/employer/jobs/<?= $job['id'] ?>/applicants" class="text-sm font-bold text-gray-900 hover:text-purple-600 transition-colors block">
                                    <?= e($job['title']) ?>
                                </a>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    📍 <?= e($job['location'] ?? 'Remote') ?> &bull; 📅 Posted <?= timeAgo($job['created_at']) ?>
                                    <?php if (!empty($job['salary_min'])): ?>
                                        &bull; 💰 ₹<?= number_format($job['salary_min']) ?> - ₹<?= number_format($job['salary_max'] ?? $job['salary_min']) ?>
                                    <?php endif; ?>
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center hidden md:table-cell">
                                <span class="inline-block px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-lg">
                                    <?= ucfirst(e($job['job_type'] ?? 'Full-time')) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="/employer/jobs/<?= $job['id'] ?>/applicants"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200/60 rounded-xl font-bold transition-all shadow-sm">
                                    <span class="text-sm"><?= $job['applicant_count'] ?></span>
                                    <span>Applicants ↗</span>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                $jobStatusColors = [
                                    'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'draft'  => 'bg-gray-100 text-gray-600 border-gray-200',
                                    'closed' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'paused' => 'bg-amber-50 text-amber-700 border-amber-200',
                                ];
                                ?>
                                <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-lg border <?= $jobStatusColors[$job['status']] ?? 'bg-gray-100 text-gray-600' ?>">
                                    <?= ucfirst(e($job['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="/employer/jobs/<?= $job['id'] ?>/edit" class="font-bold text-gray-600 hover:text-purple-600 transition-colors">Edit</a>
                                <a href="/jobs/<?= $job['id'] ?>" target="_blank" class="font-bold text-gray-400 hover:text-gray-700 transition-colors">Preview ↗</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
