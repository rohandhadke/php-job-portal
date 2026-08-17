<?php
$pageTitle = $pageTitle ?? 'My Applications';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Applications</h1>
                <p class="text-sm text-gray-500 mt-1">Track all your job applications</p>
            </div>
            <a href="/jobs" class="px-4 py-2 text-sm font-medium bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">Browse Jobs</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <?php if (empty($applications)): ?>
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-400 text-lg">No applications yet</p>
                    <p class="text-gray-400 text-sm mt-1">Start applying to jobs to see them here</p>
                    <a href="/jobs" class="mt-4 inline-block px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">Find Jobs</a>
                </div>
            <?php else: ?>
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Job</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Company</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Type</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Applied</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($applications as $app): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900"><?= e($app['job_title']) ?></p>
                                <p class="text-xs text-gray-500 md:hidden"><?= e($app['company_name'] ?? '') ?></p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 hidden md:table-cell"><?= e($app['company_name'] ?? '—') ?></td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-full"><?= ucfirst(e($app['job_type'] ?? '')) ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                $statusColors = [
                                    'applied'     => 'bg-blue-50 text-blue-700',
                                    'shortlisted' => 'bg-amber-50 text-amber-700',
                                    'interview'   => 'bg-purple-50 text-purple-700',
                                    'offer'       => 'bg-emerald-50 text-emerald-700',
                                    'rejected'    => 'bg-red-50 text-red-700',
                                ];
                                ?>
                                <span class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded-full <?= $statusColors[$app['status']] ?? 'bg-gray-100 text-gray-600' ?>">
                                    <?= ucfirst(e($app['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-xs text-gray-400"><?= timeAgo($app['applied_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Showing <?= ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 ?> 
                        to <?= min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) ?> 
                        of <?= $pagination['total'] ?>
                    </p>
                    <div class="flex gap-2">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="?page=<?= $pagination['current_page'] - 1 ?>" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Previous</a>
                        <?php endif; ?>
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="?page=<?= $pagination['current_page'] + 1 ?>" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Next</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
