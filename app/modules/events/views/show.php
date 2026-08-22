<?php
$pageTitle = $pageTitle ?? $event['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <div class="bg-gradient-to-r from-gray-900 to-amber-950 py-10 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="px-3 py-1 bg-amber-500/20 text-amber-200 rounded-full text-xs font-bold uppercase tracking-wider">Campus Event</span>
            <h1 class="text-3xl font-bold mt-2"><?= e($event['title']) ?></h1>
            <p class="text-amber-200 mt-1">Hosted by <?= e($event['college_name'] ?? 'College') ?></p>
            <div class="mt-4 flex flex-wrap gap-4 text-sm">
                <span>📅 Date: <?= formatDate($event['event_date']) ?></span>
                <span>📍 Location: <?= e($event['location']) ?></span>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Event Details</h2>
                    <div class="prose text-sm text-gray-700 leading-relaxed"><?= $event['description'] ?></div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-center">
                    <?php if (Auth::check() && Auth::isStudent()): ?>
                        <?php if ($isRegistered): ?>
                            <div class="p-3 bg-emerald-50 text-emerald-700 font-semibold text-sm rounded-lg">
                                ✓ You are registered for this event
                            </div>
                        <?php else: ?>
                            <form action="/events/<?= $event['id'] ?>/register" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-lg shadow-md">
                                    Register for Event
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php elseif (!Auth::check()): ?>
                        <a href="/login" class="block w-full py-3 bg-amber-600 text-white font-semibold rounded-lg">Log in to Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
