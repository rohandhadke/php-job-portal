<?php
$pageTitle = $pageTitle ?? 'User Segments';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">User Interest Segments</h1>
            <p class="text-sm text-gray-500 mt-1">Filter candidates and students by calculated category interest scores</p>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-8">
            <form action="/admin/tracking/segments" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <label for="category" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Select Interest Category</label>
                    <select id="category" name="category" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-primary-500 outline-none">
                        <option value="">— Choose Category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat['category']) ?>" <?= $selectedCategory === $cat['category'] ? 'selected' : '' ?>>
                                <?= e($cat['category']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-full sm:w-36">
                    <label for="min_score" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Min Score</label>
                    <input type="number" id="min_score" name="min_score" min="1" value="<?= $minScore ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium text-sm rounded-lg transition-colors">
                        Filter Segment
                    </button>
                </div>
            </form>
        </div>

        <!-- Segment Results Table -->
        <?php if ($selectedCategory !== ''): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-sm font-bold text-gray-900">
                        Interested Users: "<?= e($selectedCategory) ?>" (<?= count($users) ?> candidate(s))
                    </h3>
                </div>

                <?php if (empty($users)): ?>
                    <div class="p-8 text-center text-sm text-gray-400">No users found with score &ge; <?= $minScore ?> in this category.</div>
                <?php else: ?>
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Interest Score</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($users as $u): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= e($u['name']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?= e($u['email']) ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 bg-primary-50 text-primary-700 font-bold text-xs rounded-full">
                                        <?= $u['score'] ?> pts
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/admin/tracking/user/<?= $u['id'] ?>" class="text-sm font-medium text-primary-600 hover:underline">Timeline →</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
