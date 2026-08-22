<?php
$pageTitle = $pageTitle ?? 'Applicants — ' . $job['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Applicants</h1>
                <p class="text-sm text-gray-500 mt-1">Reviewing candidates for <span class="font-semibold text-gray-800"><?= e($job['title']) ?></span> (<?= count($applicants) ?> total)</p>
            </div>
            <a href="/employer/jobs" class="text-sm font-medium text-gray-600 hover:text-gray-900">← Back to jobs</a>
        </div>

        <?php if (empty($applicants)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <p class="text-gray-400 text-lg">No applicants yet</p>
                <p class="text-gray-400 text-sm mt-1">Applications submitted by students will appear here</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($applicants as $app): ?>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 hover:shadow-md transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <!-- Candidate Info -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary-400 to-purple-500 flex items-center justify-center shrink-0">
                                <span class="text-lg font-bold text-white"><?= strtoupper(substr($app['name'], 0, 1)) ?></span>
                            </div>
                            <div>
                                <div class="flex items-center gap-3">
                                    <h3 class="text-base font-semibold text-gray-900"><?= e($app['name']) ?></h3>
                                    <span class="text-xs text-gray-400">Applied <?= timeAgo($app['applied_at']) ?></span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5"><?= e($app['email']) ?>
                                    <?php if (!empty($app['student_location'])): ?> · 📍 <?= e($app['student_location']) ?><?php endif; ?>
                                    <?php if (!empty($app['department_name'])): ?> · 🎓 <?= e($app['department_name']) ?><?php endif; ?>
                                </p>

                                <?php if (!empty($app['education'])): ?>
                                    <p class="text-xs text-gray-600 mt-2 font-medium">Education: <span class="font-normal text-gray-500"><?= e($app['education']) ?></span></p>
                                <?php endif; ?>

                                <?php if (!empty($app['skills'])): ?>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        <?php foreach (array_map('trim', explode(',', $app['skills'])) as $skill): ?>
                                            <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-700 rounded-md"><?= e($skill) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Actions & Status Changer -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-gray-100">
                            <?php if (!empty($app['resume_path'])): ?>
                                <a href="<?= upload_url($app['resume_path']) ?>" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-primary-700 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    View Resume
                                </a>
                            <?php endif; ?>

                            <!-- Status Dropdown Form -->
                            <form action="/employer/applications/<?= $app['id'] ?>/status" method="POST" class="inline">
                                <?= csrf_field() ?>
                                <select name="status" onchange="this.form.submit()"
                                        class="px-3 py-2 border border-gray-300 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                                    <?php
                                    $statuses = ['applied', 'shortlisted', 'interview', 'offer', 'rejected'];
                                    foreach ($statuses as $st):
                                    ?>
                                        <option value="<?= $st ?>" <?= $app['status'] === $st ? 'selected' : '' ?>>
                                            Status: <?= ucfirst($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
