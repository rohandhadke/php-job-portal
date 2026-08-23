<?php
$pageTitle = $pageTitle ?? ('Applicants — ' . ($job['title'] ?? 'Job'));
include BASE_PATH . '/app/shared/layouts/header.php';
$jobId = $job['id'];
?>

<div class="flex min-h-[calc(100vh-4rem)] bg-gray-50/70">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-6xl space-y-6">

        <!-- Top Header & Breadcrumb -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="/employer/jobs" class="text-xs font-bold text-gray-500 hover:text-gray-900 transition-colors inline-flex items-center gap-1 mb-1">
                    &larr; Back to Job Listings
                </a>
                <h1 class="text-2xl font-black text-gray-900 flex items-center gap-2">
                    <span>👥</span> Candidate Applicants
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Reviewing candidate profiles for <strong class="text-gray-900 font-bold"><?= e($job['title']) ?></strong> &bull; <?= $counts['all'] ?> total applications
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="/jobs/<?= $jobId ?>" target="_blank" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                    <span>👁️</span> View Job Post ↗
                </a>
            </div>
        </div>

        <!-- Filter Tabs & Sort Controls Bar -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <!-- Status Filter Pills -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-bold">
                    <?php
                    $statusTabs = [
                        null          => ['label' => 'All',         'count' => $counts['all'],         'color' => 'gray'],
                        'applied'     => ['label' => 'New Apps',    'count' => $counts['applied'],     'color' => 'blue'],
                        'shortlisted' => ['label' => 'Shortlisted', 'count' => $counts['shortlisted'], 'color' => 'amber'],
                        'interview'   => ['label' => 'Interview',   'count' => $counts['interview'],   'color' => 'purple'],
                        'offer'       => ['label' => 'Offered',     'count' => $counts['offer'],       'color' => 'emerald'],
                        'rejected'    => ['label' => 'Rejected',    'count' => $counts['rejected'],    'color' => 'rose'],
                    ];
                    foreach ($statusTabs as $stKey => $tab):
                        $isActive = ($currentStatus === $stKey) || ($stKey === null && empty($currentStatus));
                        $url = '/employer/jobs/' . $jobId . '/applicants?' . http_build_query(array_filter([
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
                    <label for="sort-select" class="text-xs font-bold text-gray-500 uppercase tracking-wider">Sort Candidates:</label>
                    <select id="sort-select" onchange="window.location.href=this.value"
                            class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:ring-2 focus:ring-purple-500 outline-none">
                        <?php
                        $sortOptions = [
                            'newest'     => '📅 Recently Applied',
                            'oldest'     => '📅 Oldest First',
                            'cgpa_desc'  => '⭐ Highest CGPA / Score',
                            'batch_desc' => '🎓 Graduation Year (Newest)',
                            'name_asc'   => '🔤 Candidate Name (A - Z)',
                            'status'     => '📊 By Application Status',
                        ];
                        foreach ($sortOptions as $optVal => $optLabel):
                            $optUrl = '/employer/jobs/' . $jobId . '/applicants?' . http_build_query(array_filter([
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

        <!-- Applicants List -->
        <?php if (empty($applicants)): ?>
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm text-center py-16 px-4">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-purple-50 flex items-center justify-center text-2xl text-purple-600 mb-3">
                    👥
                </div>
                <h3 class="text-lg font-bold text-gray-900">No Applicants Found</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                    <?= !empty($currentStatus) ? 'No candidates matching the status "' . ucfirst($currentStatus) . '".' : 'No candidates have submitted applications for this position yet.' ?>
                </p>
                <?php if (!empty($currentStatus)): ?>
                    <a href="/employer/jobs/<?= $jobId ?>/applicants" class="mt-4 inline-block px-4 py-2 bg-purple-100 text-purple-700 rounded-xl text-xs font-bold hover:bg-purple-200">
                        View All Applicants &rarr;
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($applicants as $app): ?>
                <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-7 hover:shadow-md transition-shadow space-y-5">
                    
                    <!-- Top Row: Candidate Identity, Institute & Quick Actions -->
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary-600 to-purple-600 text-white font-black text-xl flex items-center justify-center shadow shrink-0">
                                <?= strtoupper(substr($app['name'], 0, 1)) ?>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="/profile/<?= $app['student_id'] ?>" target="_blank" class="text-base sm:text-lg font-black text-gray-900 hover:text-purple-600 transition-colors">
                                        <?= e($app['name']) ?> ↗
                                    </a>
                                    <?php if (!empty($app['is_email_verified'])): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                                            ✓ Email Verified
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-xs text-gray-400 font-medium">
                                        &bull; Applied <?= timeAgo($app['applied_at']) ?>
                                    </span>
                                </div>

                                <?php if (!empty($app['headline'])): ?>
                                    <p class="text-xs font-semibold text-gray-700"><?= e($app['headline']) ?></p>
                                <?php endif; ?>

                                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500 font-medium pt-0.5">
                                    <span>📧 <?= e($app['email']) ?></span>
                                    <?php if (!empty($app['phone'])): ?>
                                        <span>📱 <?= e($app['phone']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($app['college_name'])): ?>
                                        <span>🏛️ <?= e($app['college_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($app['department_name'])): ?>
                                        <span>📚 <?= e($app['department_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($app['graduation_year'])): ?>
                                        <span>🎓 Batch <?= e($app['graduation_year']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($app['cgpa'])): ?>
                                        <span class="font-bold text-emerald-700">⭐ Score: <?= e($app['cgpa']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Status Changer Pill Form -->
                        <div class="shrink-0 flex items-center gap-2">
                            <form action="/employer/applications/<?= $app['id'] ?>/status" method="POST" class="inline-flex items-center gap-1.5">
                                <?= csrf_field() ?>
                                <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status:</label>
                                <select name="status" onchange="this.form.submit()"
                                        class="px-3 py-1.5 font-bold text-xs rounded-xl border outline-none cursor-pointer transition-all <?php
                                        switch($app['status']) {
                                            case 'shortlisted': echo 'bg-amber-50 text-amber-800 border-amber-300'; break;
                                            case 'interview':   echo 'bg-purple-50 text-purple-800 border-purple-300'; break;
                                            case 'offer':       echo 'bg-emerald-50 text-emerald-800 border-emerald-300'; break;
                                            case 'rejected':    echo 'bg-rose-50 text-rose-800 border-rose-300'; break;
                                            default:            echo 'bg-blue-50 text-blue-800 border-blue-300'; break;
                                        }
                                        ?>">
                                    <option value="applied" <?= $app['status'] === 'applied' ? 'selected' : '' ?>>Applied</option>
                                    <option value="shortlisted" <?= $app['status'] === 'shortlisted' ? 'selected' : '' ?>>Shortlisted</option>
                                    <option value="interview" <?= $app['status'] === 'interview' ? 'selected' : '' ?>>Interview</option>
                                    <option value="offer" <?= $app['status'] === 'offer' ? 'selected' : '' ?>>Job Offer</option>
                                    <option value="rejected" <?= $app['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Skills Chips -->
                    <?php if (!empty($app['skills'])): ?>
                    <div>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach (array_map('trim', explode(',', $app['skills'])) as $sk): if (!empty($sk)): ?>
                                <span class="px-2.5 py-0.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold"><?= e($sk) ?></span>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Cover Note (if provided) -->
                    <?php if (!empty($app['cover_letter'])): ?>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 text-xs text-gray-600">
                        <strong class="text-gray-800 font-semibold block mb-1">Candidate Note / Cover Letter:</strong>
                        <p class="italic"><?= nl2br(e($app['cover_letter'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Technical Links & Action Buttons Bar -->
                    <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2 flex-wrap">
                            <?php if (!empty($app['github_url'])): ?>
                                <a href="<?= e($app['github_url']) ?>" target="_blank"
                                   class="px-3 py-1.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-black transition-colors flex items-center gap-1.5 shadow-sm">
                                    <span>🐙</span> GitHub Profile ↗
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($app['linkedin_url'])): ?>
                                <a href="<?= e($app['linkedin_url']) ?>" target="_blank"
                                   class="px-3 py-1.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors flex items-center gap-1.5 shadow-sm">
                                    <span>💼</span> LinkedIn Profile ↗
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($app['portfolio_url'])): ?>
                                <a href="<?= e($app['portfolio_url']) ?>" target="_blank"
                                   class="px-3 py-1.5 bg-purple-600 text-white font-bold rounded-xl hover:bg-purple-700 transition-colors flex items-center gap-1.5 shadow-sm">
                                    <span>🌐</span> Portfolio ↗
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($app['resume_path'])): ?>
                                <a href="<?= upload_url($app['resume_path']) ?>" target="_blank"
                                   class="px-3 py-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold rounded-xl hover:bg-emerald-100 transition-colors flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Download PDF Resume
                                </a>
                            <?php endif; ?>
                        </div>

                        <a href="/profile/<?= $app['student_id'] ?>" target="_blank"
                           class="px-4 py-2 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold rounded-xl shadow transition-all flex items-center gap-1">
                            Review Full Profile &amp; Credentials &rarr;
                        </a>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
