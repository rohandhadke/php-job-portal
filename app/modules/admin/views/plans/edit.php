<?php
$pageTitle = $pageTitle ?? 'Edit Pricing Plan';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Pricing Plan</h1>
        </div>

        <form action="/admin/plans/<?= $plan['id'] ?>/update" method="POST" class="space-y-5 bg-white p-6 rounded-xl border shadow-sm">
            <?= csrf_field() ?>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plan Name *</label>
                <input type="text" name="name" value="<?= e($plan['name']) ?>" required class="w-full px-4 py-2 border rounded-lg text-sm outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₹) *</label>
                    <input type="number" step="0.01" name="price" value="<?= $plan['price'] ?>" required class="w-full px-4 py-2 border rounded-lg text-sm outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Job Posts *</label>
                    <input type="number" name="max_job_posts" value="<?= $plan['max_job_posts'] ?>" required min="1" class="w-full px-4 py-2 border rounded-lg text-sm outline-none">
                </div>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" <?= $plan['is_featured'] ? 'checked' : '' ?> class="rounded text-primary-600">
                    <span>Featured Listings</span>
                </label>
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" <?= $plan['is_active'] ? 'checked' : '' ?> class="rounded text-primary-600">
                    <span>Active Plan</span>
                </label>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white font-medium text-sm rounded-lg">Update Plan</button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
