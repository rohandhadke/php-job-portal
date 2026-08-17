<?php
$pageTitle = $pageTitle ?? 'CMS Pages Management';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">CMS Pages Management</h1>
            <p class="text-sm text-gray-500 mt-1">Edit core platform content pages (About Us, Contact, Privacy, Terms, Refund)</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase">
                        <th class="px-6 py-3 text-left">Page Title</th>
                        <th class="px-6 py-3 text-left">URL Slug</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($pages as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-900"><?= e($p['title']) ?></td>
                        <td class="px-6 py-4 text-xs text-gray-500 font-mono">/page/<?= e($p['slug']) ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700">
                                <?= ucfirst(e($p['status'])) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="/admin/pages/<?= $p['id'] ?>/edit" class="text-sm font-semibold text-primary-600 hover:underline">Edit Content &rarr;</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
