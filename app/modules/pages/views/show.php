<?php
$pageTitle = $pageTitle ?? $page['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-primary-600 to-purple-700 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-white"><?= e($page['title']) ?></h1>
            <?php if (!empty($page['updated_at'])): ?>
            <p class="text-sm text-purple-200 mt-2">Last updated: <?= date('F j, Y', strtotime($page['updated_at'])) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Page Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 lg:p-12">
            <div class="prose prose-gray max-w-none prose-headings:text-gray-900 prose-a:text-primary-600 prose-a:no-underline hover:prose-a:text-primary-700">
                <?= $page['content'] ?>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
