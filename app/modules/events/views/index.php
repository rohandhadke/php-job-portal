<?php
$pageTitle = $pageTitle ?? 'College Events & Seminars';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <div class="bg-gradient-to-r from-gray-900 to-amber-950 py-12 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold mb-3">🎤 College Events & Seminars</h1>
            <p class="text-amber-200 max-w-2xl mx-auto text-sm">Attend workshops, tech fests, and guest lectures hosted by colleges</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <?php if (empty($events)): ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm text-center py-16">
                <p class="text-gray-400 text-lg">No upcoming campus events listed.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($events as $event): ?>
                <a href="/events/<?= $event['id'] ?>" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-2.5 py-0.5 text-xs font-bold bg-amber-50 text-amber-700 rounded-full">CAMPUS EVENT</span>
                            <span class="text-xs text-gray-400"><?= $event['attendee_count'] ?> Attending</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-amber-600 transition-colors mb-2"><?= e($event['title']) ?></h3>
                        <p class="text-xs text-gray-500 mb-3"><?= e($event['college_name'] ?? 'College') ?> · 📍 <?= e($event['location']) ?></p>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4"><?= e(strip_tags($event['description'])) ?></p>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>📅 Date: <strong class="text-gray-800"><?= formatDate($event['event_date']) ?></strong></span>
                        <span class="text-primary-600 font-semibold group-hover:underline">View Event &rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
