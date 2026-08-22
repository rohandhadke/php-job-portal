<?php
$pageTitle = $pageTitle ?? 'Edit Page: ' . $page['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-4xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Page: <?= e($page['title']) ?></h1>
                <p class="text-sm text-gray-500 mt-1">Slug: <code class="bg-gray-100 px-1 rounded">/page/<?= e($page['slug']) ?></code></p>
            </div>
            <a href="/admin/pages" class="text-sm font-medium text-gray-600 hover:text-gray-900">← Back to pages</a>
        </div>

        <form action="/admin/pages/<?= $page['id'] ?>/update" method="POST" class="space-y-6">
            <?= csrf_field() ?>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Page Title *</label>
                    <input type="text" name="title" value="<?= e($page['title']) ?>" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">HTML Content * (Purified on Save)</label>
                    <textarea name="content" rows="16" required
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-mono outline-none"><?= e($page['content']) ?></textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm rounded-lg shadow-md">
                    Save Page Content
                </button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
