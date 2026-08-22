<?php
$pageTitle = $pageTitle ?? 'Approvals Queue';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Approvals Queue</h1>
            <p class="text-sm text-gray-500 mt-1">Review pending job postings requiring administrative sign-off</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-sm font-bold text-gray-900">Pending Job Postings (<?= count($pendingJobs) ?>)</h3>
            </div>

            <?php if (empty($pendingJobs)): ?>
                <div class="p-8 text-center text-gray-400 text-sm">All clear! No pending job postings in queue.</div>
            <?php else: ?>
                <div class="divide-y divide-gray-100">
                    <?php foreach ($pendingJobs as $j): ?>
                        <div class="p-4 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-gray-900 text-sm"><?= e($j['title']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($j['company_name'] ?? 'Employer') ?> · <?= e($j['location']) ?></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="/admin/approvals/job/<?= $j['id'] ?>/approve" method="POST">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">Approve</button>
                                </form>
                                <form action="/admin/approvals/job/<?= $j['id'] ?>/reject" method="POST">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg">Reject</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
