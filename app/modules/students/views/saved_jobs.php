<?php
$pageTitle = $pageTitle ?? 'Saved Jobs';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Saved Jobs</h1>
            <p class="text-sm text-gray-500 mt-1">Jobs you've bookmarked for later</p>
        </div>

        <?php if (empty($jobs)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
                <p class="text-gray-400 text-lg">No saved jobs</p>
                <p class="text-gray-400 text-sm mt-1">Bookmark jobs you're interested in while browsing</p>
                <a href="/jobs" class="mt-4 inline-block px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">Browse Jobs</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($jobs as $job): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-primary-200 transition-all">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900"><?= e($job['title']) ?></h3>
                            <p class="text-xs text-gray-500 mt-0.5"><?= e($job['company_name'] ?? 'Company') ?></p>
                        </div>
                        <form action="/jobs/<?= $job['id'] ?>/unsave" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-400 hover:text-red-600 transition-colors" title="Unsave">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                            </button>
                        </form>
                    </div>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <?php if (!empty($job['location'])): ?>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <?= e($job['location']) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($job['job_type'])): ?>
                        <span class="px-2 py-0.5 text-xs bg-primary-50 text-primary-700 rounded-full"><?= ucfirst(e($job['job_type'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">Saved <?= timeAgo($job['saved_at']) ?></span>
                        <a href="/jobs/<?= $job['id'] ?>" class="text-sm font-medium text-primary-600 hover:text-primary-700">View →</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
