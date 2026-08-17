<?php
$pageTitle = $pageTitle ?? 'My Job Listings';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Job Listings</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your posted jobs and review applicants</p>
            </div>
            <div class="flex items-center gap-3">
                <?php if (!empty($activePlan)): ?>
                    <span class="text-sm text-gray-500"><?= $activePlan['remaining_posts'] ?> posts remaining</span>
                <?php endif; ?>
                <a href="/employer/jobs/create" class="px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Post a Job
                </a>
            </div>
        </div>

        <?php if (empty($jobs)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-400 text-lg">No job listings yet</p>
                <p class="text-gray-400 text-sm mt-1">Post your first job to start receiving applications</p>
                <a href="/employer/jobs/create" class="mt-4 inline-block px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">Post a Job</a>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Job Title</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Type</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Applicants</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($jobs as $job): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900"><?= e($job['title']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($job['location'] ?? '') ?> · Posted <?= timeAgo($job['created_at']) ?></p>
                            </td>
                            <td class="px-6 py-4 text-center hidden md:table-cell">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-full"><?= ucfirst(e($job['job_type'] ?? '')) ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="/employer/jobs/<?= $job['id'] ?>/applicants" class="inline-flex items-center gap-1 text-sm font-medium text-primary-600 hover:text-primary-700">
                                    <span class="text-lg font-bold"><?= $job['applicant_count'] ?></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                $jobStatusColors = [
                                    'active'   => 'bg-emerald-50 text-emerald-700',
                                    'draft'    => 'bg-gray-100 text-gray-600',
                                    'closed'   => 'bg-red-50 text-red-700',
                                    'pending'  => 'bg-amber-50 text-amber-700',
                                ];
                                ?>
                                <span class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded-full <?= $jobStatusColors[$job['status']] ?? 'bg-gray-100 text-gray-600' ?>">
                                    <?= ucfirst(e($job['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="/employer/jobs/<?= $job['id'] ?>/edit" class="text-sm font-medium text-primary-600 hover:text-primary-700 mr-3">Edit</a>
                                <a href="/employer/jobs/<?= $job['id'] ?>/applicants" class="text-sm font-medium text-gray-600 hover:text-gray-900">Applicants</a>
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
