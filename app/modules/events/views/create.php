<?php
$pageTitle = $pageTitle ?? 'Post College Event';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_college.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Post College Event</h1>
            <p class="text-sm text-gray-500 mt-1">Publish campus seminars, workshops, and tech fests for students</p>
        </div>

        <form action="/college/events/store" method="POST" class="space-y-6">
            <?= csrf_field() ?>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Event Title *</label>
                    <input type="text" id="title" name="title" value="<?= old('title') ?>" required placeholder="e.g. Annual National Campus Tech Symposium 2026"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-gray-700 mb-1.5">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" value="<?= old('event_date') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location / Venue *</label>
                        <input type="text" id="location" name="location" value="<?= old('location') ?>" required placeholder="e.g. Main Auditorium / Online Zoom"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Event Description *</label>
                    <textarea id="description" name="description" rows="5" required
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none"><?= old('description') ?></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-medium text-sm rounded-lg shadow-md">
                    Publish Event
                </button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
