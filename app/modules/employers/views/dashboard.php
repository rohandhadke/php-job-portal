<?php
$pageTitle = $pageTitle ?? 'Employer Dashboard';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <!-- Welcome -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome, <?= e($profile['company_name'] ?? $profile['name'] ?? 'Employer') ?></h1>
            <p class="text-sm text-gray-500 mt-1">Manage your job listings and review applicants</p>
        </div>

        <!-- Stats (Clickable Direct Links) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <?php
            $statCards = [
                ['label' => 'Total Jobs',      'value' => $stats['total_jobs'],  'color' => 'primary', 'url' => '/employer/jobs',                'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['label' => 'Active Jobs',     'value' => $stats['active_jobs'], 'color' => 'emerald', 'url' => '/employer/jobs?status=active', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Total Applicants','value' => $stats['total_apps'],  'color' => 'blue',    'url' => '/employer/candidates',         'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                ['label' => 'New Apps',        'value' => $stats['new_apps'],    'color' => 'amber',   'url' => '/employer/candidates?status=applied', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ['label' => 'Shortlisted',     'value' => $stats['shortlisted'], 'color' => 'purple',  'url' => '/employer/candidates?status=shortlisted', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
            ];
            foreach ($statCards as $card):
            ?>
            <a href="<?= $card['url'] ?>" class="block group bg-white rounded-2xl border border-gray-200 p-4 shadow-sm hover:shadow-md hover:border-purple-300 transform hover:-translate-y-0.5 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-<?= $card['color'] ?>-50 group-hover:scale-110 flex items-center justify-center shrink-0 transition-transform">
                        <svg class="w-5 h-5 text-<?= $card['color'] ?>-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $card['icon'] ?>"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-gray-900 group-hover:text-primary-600 transition-colors"><?= $card['value'] ?></p>
                        <p class="text-xs text-gray-500 font-medium"><?= $card['label'] ?> &rarr;</p>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Active Plan -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Listing Plan</h2>
                <?php if (!empty($activePlan)): ?>
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-emerald-50 flex items-center justify-center mb-3">
                            <span class="text-2xl font-bold text-emerald-600"><?= $activePlan['remaining_posts'] ?></span>
                        </div>
                        <p class="text-sm text-gray-600">posts remaining</p>
                        <p class="text-xs text-gray-400 mt-1"><?= e($activePlan['plan_name']) ?> plan</p>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm text-gray-400">No active plan</p>
                        <a href="/employer/jobs/create" class="mt-2 inline-block text-sm font-medium text-primary-600 hover:text-primary-700">Purchase a plan →</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Applicants -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Applicants</h2>
                    <a href="/employer/jobs" class="text-sm font-medium text-primary-600 hover:text-primary-700">View all jobs →</a>
                </div>
                <?php if (empty($recentApplicants)): ?>
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <p class="text-gray-400 text-sm">No applicants yet. Post a job to start receiving applications.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentApplicants as $app): ?>
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-purple-500 flex items-center justify-center shrink-0">
                                    <span class="text-sm font-semibold text-white"><?= strtoupper(substr($app['applicant_name'], 0, 1)) ?></span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate"><?= e($app['applicant_name']) ?></p>
                                    <p class="text-xs text-gray-500 truncate">Applied to: <?= e($app['job_title']) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <?php
                                $statusColors = [
                                    'applied'     => 'bg-blue-50 text-blue-700',
                                    'shortlisted' => 'bg-amber-50 text-amber-700',
                                    'interview'   => 'bg-purple-50 text-purple-700',
                                    'offer'       => 'bg-emerald-50 text-emerald-700',
                                    'rejected'    => 'bg-red-50 text-red-700',
                                ];
                                ?>
                                <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full <?= $statusColors[$app['status']] ?? 'bg-gray-100 text-gray-600' ?>">
                                    <?= ucfirst(e($app['status'])) ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="/employer/jobs/create" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center group-hover:bg-primary-100 transition-colors">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Post a New Job</p>
                    <p class="text-xs text-gray-500">Reach thousands of qualified candidates</p>
                </div>
            </a>
            <a href="/employer/profile" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-purple-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Company Profile</p>
                    <p class="text-xs text-gray-500">Update your company info and branding</p>
                </div>
            </a>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
