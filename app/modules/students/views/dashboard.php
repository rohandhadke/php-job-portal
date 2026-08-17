<?php
$pageTitle = $pageTitle ?? 'Dashboard';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <!-- Welcome -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome back, <?= e($profile['name'] ?? 'Student') ?>!</h1>
            <p class="text-sm text-gray-500 mt-1">Here's a quick overview of your activity</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <?php
            $statCards = [
                ['label' => 'Total Applied',  'value' => $stats['total'],       'color' => 'primary', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'Applied',        'value' => $stats['applied'],     'color' => 'blue',    'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Shortlisted',    'value' => $stats['shortlisted'], 'color' => 'amber',   'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                ['label' => 'Interview',      'value' => $stats['interview'],   'color' => 'purple',  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['label' => 'Offers',         'value' => $stats['offers'],      'color' => 'emerald', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Rejected',       'value' => $stats['rejected'],    'color' => 'red',     'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
            foreach ($statCards as $card):
            ?>
            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-<?= $card['color'] ?>-50 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-<?= $card['color'] ?>-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $card['icon'] ?>"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900"><?= $card['value'] ?></p>
                        <p class="text-xs text-gray-500"><?= $card['label'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Profile Completeness + Recent Applications -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Your Profile</h2>
                <?php
                $profileFields = ['education', 'location', 'skills', 'resume_path', 'department_name'];
                $filled = 0;
                foreach ($profileFields as $f) { if (!empty($profile[$f])) $filled++; }
                $percent = round(($filled / count($profileFields)) * 100);
                ?>
                <div class="mb-4">
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">Profile completeness</span>
                        <span class="font-semibold text-<?= $percent >= 80 ? 'emerald' : ($percent >= 40 ? 'amber' : 'red') ?>-600"><?= $percent ?>%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-gradient-to-r from-primary-500 to-purple-500 h-2 rounded-full transition-all duration-500" style="width: <?= $percent ?>%"></div>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <?php if (!empty($profile['department_name'])): ?>
                        <p class="text-gray-600"><span class="font-medium text-gray-900">Department:</span> <?= e($profile['department_name']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($profile['location'])): ?>
                        <p class="text-gray-600"><span class="font-medium text-gray-900">Location:</span> <?= e($profile['location']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($profile['experience_years'])): ?>
                        <p class="text-gray-600"><span class="font-medium text-gray-900">Experience:</span> <?= $profile['experience_years'] ?> year(s)</p>
                    <?php endif; ?>
                </div>
                <a href="/student/profile" class="mt-4 inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-700">
                    <?= $percent < 100 ? 'Complete your profile' : 'Edit profile' ?>
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <!-- Recent Applications -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
                    <a href="/student/applications" class="text-sm font-medium text-primary-600 hover:text-primary-700">View all →</a>
                </div>
                <?php if (empty($recentApps)): ?>
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-400 text-sm">No applications yet</p>
                        <a href="/jobs" class="mt-2 inline-block text-sm font-medium text-primary-600 hover:text-primary-700">Browse jobs →</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentApps as $app): ?>
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate"><?= e($app['job_title']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($app['company_name'] ?? 'Unknown Company') ?> · <?= e($app['location'] ?? '') ?></p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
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
                                <span class="text-xs text-gray-400"><?= timeAgo($app['applied_at']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="/jobs" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center group-hover:bg-primary-100 transition-colors">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Find Jobs</p>
                    <p class="text-xs text-gray-500">Search & apply</p>
                </div>
            </a>
            <a href="/hackathons" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-purple-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Hackathons</p>
                    <p class="text-xs text-gray-500">Compete & learn</p>
                </div>
            </a>
            <a href="/courses" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Courses</p>
                    <p class="text-xs text-gray-500">Upskill yourself</p>
                </div>
            </a>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
