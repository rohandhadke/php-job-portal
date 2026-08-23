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

        <!-- Stats Cards (Positive & Constructive Metrics) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <?php
            $statCards = [
                ['label' => 'Total Applied', 'value' => $stats['total'],       'color' => 'primary', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'Under Review',  'value' => $stats['applied'],     'color' => 'blue',    'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Shortlisted',   'value' => $stats['shortlisted'], 'color' => 'amber',   'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                ['label' => 'Interviews',    'value' => $stats['interview'],   'color' => 'purple',  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['label' => 'Job Offers',    'value' => $stats['offers'],      'color' => 'emerald', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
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

        <?php
        $completenessData = StudentProfile::getCompleteness(Auth::id());
        $percent = $completenessData['percent'];
        ?>

        <!-- Profile Setup Callout Banner (if incomplete) -->
        <?php if ($percent < 100): ?>
        <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white rounded-3xl p-6 shadow-xl border border-purple-800/40 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="space-y-1 text-center sm:text-left">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-xs font-bold uppercase tracking-wider">
                    <span>🚀</span> Profile Strength: <?= $percent ?>%
                </div>
                <h2 class="text-lg font-black text-white">Complete Your Career Profile</h2>
                <p class="text-xs text-slate-300">Add your AICTE college, academic scores, coding projects, and resume to get discovered by recruiters.</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="/student/profile" class="px-6 py-3 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-lg transition-all">
                    Complete Profile &rarr;
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Profile Completeness + Recent Applications -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Your Profile</h2>
                    <a href="/student/profile" class="text-xs font-bold text-primary-600 hover:text-primary-700">Edit &rarr;</a>
                </div>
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

        <!-- Recommended Jobs (Internshala / Unstop Style - 2 Spotlight Jobs) -->
        <div class="mt-8 bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-7 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                        <span>🎯</span> Recommended Jobs For You
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Top spotlight openings tailored to your stream &amp; profile</p>
                </div>
                <a href="/jobs" class="text-xs font-bold text-primary-600 hover:text-primary-700">View all jobs &rarr;</a>
            </div>

            <?php if (!empty($recommendedJobs)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($recommendedJobs as $job): ?>
                <a href="/jobs/<?= $job['id'] ?>" class="block p-5 rounded-2xl border border-gray-100 hover:border-purple-300 hover:shadow-md transition-all group bg-gray-50/60">
                    <div class="flex items-start justify-between gap-3">
                        <div class="space-y-1 min-w-0">
                            <h3 class="text-sm font-bold text-gray-900 group-hover:text-primary-600 transition-colors truncate"><?= e($job['title']) ?></h3>
                            <p class="text-xs font-medium text-gray-600">🏢 <?= e($job['company_name'] ?? 'Hiring Partner') ?></p>
                        </div>
                        <?php if (!empty($job['logo_path'])): ?>
                            <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-10 h-10 rounded-xl object-cover border border-gray-100 shrink-0 shadow-sm">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 font-bold flex items-center justify-center shrink-0">
                                💼
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <div class="flex items-center gap-2">
                            <span>📍 <?= e($job['location'] ?? 'Remote') ?></span>
                            <?php if (!empty($job['salary_range'])): ?>
                                <span class="text-emerald-700 font-bold">&bull; <?= e(formatSalary($job['salary_range'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="font-bold text-primary-600 group-hover:underline">
                            <?= !empty($job['external_apply_url']) ? 'Apply on other site ↗' : 'Apply Now ↗' ?>
                        </span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Browse All Jobs Button -->
            <div class="pt-2 text-center">
                <a href="/jobs"
                   class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                    <span>🔍</span> Browse All Jobs &amp; Internships &rarr;
                </a>
            </div>
            <?php else: ?>
                <div class="text-center py-6">
                    <p class="text-sm text-gray-400">No active job recommendations found right now.</p>
                    <a href="/jobs" class="mt-3 inline-block px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs rounded-xl shadow">
                        Browse All Open Jobs &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Live Hackathons & Events Grid -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Live Hackathons -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-base">⚡</span>
                        <h2 class="text-base font-bold text-gray-900">Live Hackathons</h2>
                    </div>
                    <a href="/hackathons" class="text-xs font-bold text-purple-600 hover:text-purple-700">Explore all →</a>
                </div>
                <?php if (!empty($liveHackathons)): ?>
                <div class="space-y-3">
                    <?php foreach ($liveHackathons as $hack): ?>
                    <a href="/hackathons/<?= $hack['id'] ?>" class="block p-3 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50/30 transition-all">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-gray-900 truncate"><?= e($hack['title']) ?></h3>
                            <?php if (!empty($hack['prize_pool'])): ?>
                                <span class="px-2 py-0.5 text-[10px] font-bold text-amber-700 bg-amber-50 rounded-md">🏆 <?= e(formatSalary($hack['prize_pool'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-1 flex items-center justify-between text-[11px] text-gray-500">
                            <span>📅 Starts <?= formatDate($hack['start_date']) ?></span>
                            <span class="text-purple-600 font-semibold">Register &rarr;</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <p class="text-xs text-gray-400 py-4 text-center">No active hackathons at the moment.</p>
                <?php endif; ?>
            </div>

            <!-- Campus Events -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-base">🎤</span>
                        <h2 class="text-base font-bold text-gray-900">Campus Events &amp; Drives</h2>
                    </div>
                    <a href="/events" class="text-xs font-bold text-blue-600 hover:text-blue-700">Explore all →</a>
                </div>
                <?php if (!empty($upcomingEvents)): ?>
                <div class="space-y-3">
                    <?php foreach ($upcomingEvents as $evt): ?>
                    <a href="/events/<?= $evt['id'] ?>" class="block p-3 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/30 transition-all">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-gray-900 truncate"><?= e($evt['title']) ?></h3>
                            <span class="px-2 py-0.5 text-[10px] font-semibold text-blue-700 bg-blue-50 rounded-md"><?= ucfirst(e($evt['mode'])) ?></span>
                        </div>
                        <div class="mt-1 flex items-center justify-between text-[11px] text-gray-500">
                            <span>📅 <?= formatDate($evt['start_at']) ?></span>
                            <span class="text-blue-600 font-semibold">Join &rarr;</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <p class="text-xs text-gray-400 py-4 text-center">No upcoming campus events.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Explore Links -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="/jobs" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center group-hover:bg-primary-100 transition-colors">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Explore Jobs</p>
                    <p class="text-xs text-gray-500">Search &amp; 1-click apply</p>
                </div>
            </a>
            <a href="/hackathons" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-purple-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Hackathons</p>
                    <p class="text-xs text-gray-500">Compete &amp; win prizes</p>
                </div>
            </a>
            <a href="/courses" class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Upskill Courses</p>
                    <p class="text-xs text-gray-500">Get industry certified</p>
                </div>
            </a>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
