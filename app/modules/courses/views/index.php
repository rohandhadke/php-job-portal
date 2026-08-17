<?php
$pageTitle = $pageTitle ?? 'Explore Courses';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Header -->
    <div class="bg-gradient-to-r from-gray-900 to-emerald-900 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-white mb-6">Upskill with Certified Courses</h1>
            <form action="/courses" method="GET" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Search courses or topics..."
                           class="w-full px-4 py-3 rounded-lg text-sm bg-white/10 text-white placeholder-gray-400 border border-white/20 focus:ring-2 focus:ring-emerald-400 outline-none">
                </div>
                <select name="category_id" onchange="this.form.submit()"
                        class="px-4 py-3 rounded-lg text-sm bg-white/10 text-white border border-white/20 outline-none">
                    <option value="" class="text-gray-900">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?> class="text-gray-900"><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-6 py-3 bg-emerald-500 text-white font-medium rounded-lg hover:bg-emerald-600">Search</button>
            </form>
        </div>
    </div>

    <!-- Catalog -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <?php if (empty($courses)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <p class="text-gray-400 text-lg">No courses found matching your criteria</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($courses as $course): ?>
                <a href="/courses/<?= $course['id'] ?>" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold shrink-0">
                                📚
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 group-hover:text-emerald-600 transition-colors"><?= e($course['title']) ?></h3>
                                <p class="text-xs text-gray-500"><?= e($course['institute_name'] ?? 'Training Institute') ?></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4"><?= e(strip_tags($course['description'])) ?></p>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-lg font-extrabold text-emerald-600">
                            <?= $course['price'] > 0 ? formatCurrency($course['price']) : 'FREE' ?>
                        </span>
                        <span class="text-xs font-semibold text-primary-600 group-hover:underline">View Course &rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
