<?php
$pageTitle = $pageTitle ?? 'Hackathons & Coding Competitions';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <div class="bg-gradient-to-r from-gray-900 to-purple-950 py-12 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold mb-3">⚡ Hackathons & Coding Competitions</h1>
            <p class="text-purple-200 max-w-2xl mx-auto text-sm">Build projects, solve challenges, collaborate in teams, and win prizes!</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <?php if (empty($hackathons)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <p class="text-gray-400 text-lg">No active hackathons at the moment. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($hackathons as $hack): ?>
                <a href="/hackathons/<?= $hack['id'] ?>" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-2.5 py-0.5 text-xs font-bold bg-purple-50 text-purple-700 rounded-full">HACKATHON</span>
                            <span class="text-xs text-gray-400"><?= $hack['participant_count'] ?> Registered</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-purple-600 transition-colors mb-2"><?= e($hack['title']) ?></h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4"><?= e(strip_tags($hack['description'])) ?></p>
                    </div>

                    <div class="pt-4 border-t border-gray-100 space-y-2 text-xs text-gray-500">
                        <div class="flex justify-between">
                            <span>📅 Starts:</span>
                            <span class="font-medium text-gray-800"><?= formatDate($hack['start_date']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>🏁 Ends:</span>
                            <span class="font-medium text-gray-800"><?= formatDate($hack['end_date']) ?></span>
                        </div>
                        <?php if (!empty($hack['prize_pool'])): ?>
                            <div class="flex justify-between font-bold text-purple-700 pt-1">
                                <span>🏆 Prize Pool:</span>
                                <span><?= e($hack['prize_pool']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
