<?php
$pageTitle = $pageTitle ?? 'College Profile';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_college.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">College Profile</h1>
            <p class="text-sm text-gray-500 mt-1">Manage institutional details and campus information</p>
        </div>

        <form action="/college/profile" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Representative Name</label>
                        <input type="text" id="name" name="name" value="<?= e($profile['name']) ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label for="college_name" class="block text-sm font-medium text-gray-700 mb-1.5">College Name</label>
                        <input type="text" id="college_name" name="college_name" value="<?= e($profile['college_name']) ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location / Campus</label>
                        <input type="text" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 mb-1.5">Official Website URL</label>
                        <input type="url" id="website" name="website" value="<?= e($profile['website'] ?? '') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">College Logo / Crest</label>
                    <input type="file" name="logo" accept="image/*" class="text-sm text-gray-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-medium text-sm rounded-lg">
                    Save Profile
                </button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
