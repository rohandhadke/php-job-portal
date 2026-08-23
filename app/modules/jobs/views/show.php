<?php
$pageTitle = $pageTitle ?? $job['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Job Header -->
    <div class="bg-gradient-to-r from-gray-900 to-primary-900 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-start gap-5">
                <?php if (!empty($job['logo_path'])): ?>
                    <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-16 h-16 rounded-xl object-cover border-2 border-white/20 shrink-0">
                <?php else: ?>
                    <div class="w-16 h-16 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center shrink-0 border border-white/20">
                        <span class="text-2xl font-bold text-white"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                    </div>
                <?php endif; ?>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-white"><?= e($job['title']) ?></h1>
                            <p class="text-purple-200 mt-1 text-lg"><?= e($job['company_name'] ?? 'Company') ?></p>
                        </div>
                        <?php if (!empty($job['is_featured'])): ?>
                            <span class="shrink-0 px-3 py-1 text-sm font-semibold bg-amber-400 text-amber-900 rounded-full">⭐ Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <?php if (!empty($job['location'])): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-sm bg-white/10 text-white/90 rounded-full backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <?= e($job['location']) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($job['job_type'])): ?>
                        <span class="px-3 py-1 text-sm bg-primary-400/20 text-primary-200 rounded-full backdrop-blur-sm"><?= ucfirst(e($job['job_type'])) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($job['salary_range'])): ?>
                        <span class="px-3 py-1 text-sm bg-emerald-400/20 text-emerald-200 rounded-full backdrop-blur-sm"><?= e(formatSalary($job['salary_range'])) ?></span>
                        <?php endif; ?>
                        <span class="px-3 py-1 text-sm text-white/60 rounded-full">Posted <?= timeAgo($job['created_at']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Left: Job Details -->
            <div class="flex-1 space-y-6">
                <!-- Description -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 lg:p-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Job Description</h2>
                    <div class="prose prose-gray max-w-none text-sm leading-relaxed whitespace-pre-line text-gray-700">
                        <?= nl2br(e($job['description'])) ?>
                    </div>
                </div>

                <!-- Requirements -->
                <?php if (!empty($job['requirements'])): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 lg:p-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Requirements</h2>
                    <div class="prose prose-gray max-w-none text-sm leading-relaxed whitespace-pre-line text-gray-700">
                        <?= nl2br(e($job['requirements'])) ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Departments -->
                <?php if (!empty($departments)): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Relevant Streams</h2>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($departments as $dept): ?>
                        <span class="px-3 py-1 text-sm bg-primary-50 text-primary-700 rounded-full font-medium"><?= e($dept['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-80 shrink-0 space-y-6">
                <!-- Apply / Save Actions -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <?php if (!empty($job['external_apply_url'])): ?>
                        <?php if (Auth::check() && Auth::isStudent() && $hasApplied): ?>
                            <div class="flex items-center gap-2 px-4 py-3 bg-emerald-50 text-emerald-700 rounded-lg mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-medium">You've applied to this job</span>
                            </div>
                            <a href="<?= e($job['external_apply_url']) ?>" target="_blank" rel="noopener noreferrer"
                               class="w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg text-center shadow-sm transition-all mb-3 flex items-center justify-center gap-2">
                                Go to other site
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        <?php elseif (Auth::check() && Auth::isStudent()): ?>
                            <a href="<?= e($job['external_apply_url']) ?>" target="_blank" rel="noopener noreferrer"
                               onclick="trackExternalApply(event, <?= $job['id'] ?>, true)"
                               class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg text-center hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all mb-3 flex items-center justify-center gap-2">
                                Apply on other site
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        <?php else: ?>
                            <a href="/login"
                               onclick="trackExternalApply(event, <?= $job['id'] ?>, false)"
                               class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg text-center hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all mb-3 flex items-center justify-center gap-2">
                                Log in to Apply
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (Auth::check() && Auth::isStudent()): ?>
                            <form action="/jobs/<?= $job['id'] ?>/<?= $hasSaved ? 'unsave' : 'save' ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="w-full py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 <?= $hasSaved ? 'text-primary-500' : 'text-gray-400' ?>" fill="<?= $hasSaved ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                    <?= $hasSaved ? 'Saved' : 'Save Job' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if (Auth::check() && Auth::isStudent()): ?>
                            <?php if ($hasApplied): ?>
                                <div class="flex items-center gap-2 px-4 py-3 bg-emerald-50 text-emerald-700 rounded-lg mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-sm font-medium">You've applied to this job</span>
                                </div>
                            <?php else: ?>
                                <?php
                                $deadlinePassed = !empty($job['deadline']) && strtotime($job['deadline']) < time();
                                ?>
                                <?php if ($deadlinePassed): ?>
                                    <div class="px-4 py-3 bg-red-50 text-red-700 rounded-lg mb-4 text-sm">Deadline has passed</div>
                                <?php else: ?>
                                    <form action="/jobs/<?= $job['id'] ?>/apply" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" onclick="return confirm('Apply to this job?')"
                                                class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all mb-3">
                                            Apply Now
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>

                            <form action="/jobs/<?= $job['id'] ?>/<?= $hasSaved ? 'unsave' : 'save' ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="w-full py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 <?= $hasSaved ? 'text-primary-500' : 'text-gray-400' ?>" fill="<?= $hasSaved ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                    <?= $hasSaved ? 'Saved' : 'Save Job' ?>
                                </button>
                            </form>
                        <?php elseif (!Auth::check()): ?>
                            <a href="/login" class="block w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg text-center hover:from-primary-600 hover:to-purple-700 shadow-md transition-all mb-3">
                                Log in to Apply
                            </a>
                            <p class="text-xs text-gray-400 text-center">Don't have an account? <a href="/register" class="text-primary-600 font-medium">Sign up</a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Job Details Card -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Job Details</h3>
                    <dl class="space-y-3 text-sm">
                        <?php if (!empty($job['job_type'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Job Type</dt>
                            <dd class="font-medium text-gray-900 capitalize"><?= e($job['job_type']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($job['experience_required'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Experience</dt>
                            <dd class="font-medium text-gray-900"><?= e($job['experience_required']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($job['location'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Location</dt>
                            <dd class="font-medium text-gray-900"><?= e($job['location']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($job['salary_range'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Salary</dt>
                            <dd class="font-medium text-emerald-600"><?= e(formatSalary($job['salary_range'])) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($job['deadline'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Deadline</dt>
                            <dd class="font-medium <?= strtotime($job['deadline']) < time() ? 'text-red-600' : 'text-gray-900' ?>"><?= formatDate($job['deadline']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Posted</dt>
                            <dd class="font-medium text-gray-900"><?= formatDate($job['created_at']) ?></dd>
                        </div>
                    </dl>
                </div>

                <!-- Company Card -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">About the Company</h3>
                    <div class="flex items-center gap-3 mb-3">
                        <?php if (!empty($job['logo_path'])): ?>
                            <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-10 h-10 rounded-lg object-cover">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center">
                                <span class="text-lg font-bold text-primary-600"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>
                        <div>
                            <p class="text-sm font-semibold text-gray-900"><?= e($job['company_name']) ?></p>
                            <?php if (!empty($job['industry'])): ?>
                                <p class="text-xs text-gray-500"><?= e($job['industry']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($job['headquarters'])): ?>
                        <p class="text-xs text-gray-500 mb-1">📍 <?= e($job['headquarters']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($job['employee_count'])): ?>
                        <p class="text-xs text-gray-500 mb-1">👥 <?= e($job['employee_count']) ?> employees</p>
                    <?php endif; ?>
                    <?php if (!empty($job['company_website'])): ?>
                        <a href="<?= e($job['company_website']) ?>" target="_blank" rel="noopener noreferrer" class="mt-3 text-xs text-primary-600 font-semibold flex items-center gap-1 hover:underline">
                            Visit website ↗
                        </a>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</main>

<script>
function trackExternalApply(event, jobId, isStudent) {
    if (!isStudent) {
        event.preventDefault();
        alert('Please log in as a student to apply for this job.');
        window.location.href = '/login';
        return;
    }

    event.preventDefault();
    const url = event.currentTarget.href;
    
    // Disable button to prevent double clicks
    const btn = event.currentTarget;
    btn.style.pointerEvents = 'none';
    btn.style.opacity = '0.7';
    btn.innerText = 'Redirecting...';

    const formData = new FormData();
    formData.append('_csrf_token', '<?= csrf_token() ?>');

    fetch('/jobs/' + jobId + '/apply', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(() => {
        window.open(url, '_blank');
        // Reload page to show applied state
        setTimeout(() => {
            location.reload();
        }, 100);
    })
    .catch(() => {
        // Fallback: open link anyway if network request fails
        window.open(url, '_blank');
        location.reload();
    });
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
