<?php
$pageTitle = $pageTitle ?? 'Create New Course';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_institute.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create New Course</h1>
            <p class="text-sm text-gray-500 mt-1">Publish a course and attach PDF/document study materials for students</p>
        </div>

        <form action="/institute/courses/store" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Course Title *</label>
                    <input type="text" id="title" name="title" value="<?= old('title') ?>" required placeholder="e.g. Master React & Node.js Development"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select id="category_id" name="category_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-700 mb-1.5">Duration</label>
                        <input type="text" id="duration" name="duration" value="<?= old('duration') ?>" placeholder="e.g. 6 Weeks / 40 Hours"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">Price (₹, 0 for free)</label>
                        <input type="number" step="0.01" id="price" name="price" value="<?= old('price', '0') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Course Overview & Syllabus *</label>
                    <textarea id="description" name="description" rows="5" required
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none"><?= old('description') ?></textarea>
                </div>

                <!-- Initial Study Material Upload -->
                <div class="pt-4 border-t border-gray-100 space-y-3">
                    <h3 class="text-sm font-bold text-gray-900">Attach Initial Study Material (PDF/Doc)</h3>
                    <div>
                        <label for="material_title" class="block text-xs font-medium text-gray-600 mb-1">Document Title</label>
                        <input type="text" id="material_title" name="material_title" placeholder="e.g. Module 1 Notes & Syllabus PDF"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <input type="file" id="study_material" name="study_material" accept=".pdf,.doc,.docx,.ppt,.pptx"
                               class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="/institute/courses" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium text-sm rounded-lg">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-medium text-sm rounded-lg shadow-md">
                    Publish Course
                </button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
