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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="aicte_code" class="block text-sm font-medium text-gray-700 mb-1.5">AICTE / UGC / DTE Code</label>
                        <input type="text" id="aicte_code" name="aicte_code" value="<?= e($profile['aicte_code'] ?? '') ?>"
                               placeholder="e.g. 1-1234567890 / DTE 6006"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label for="affiliation_university" class="block text-sm font-medium text-gray-700 mb-1.5">Affiliated University / Board</label>
                        <input type="text" id="affiliation_university" name="affiliation_university" value="<?= e($profile['affiliation_university'] ?? '') ?>"
                               placeholder="e.g. Savitribai Phule Pune University / Autonomous"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <!-- TPO Head Details -->
                <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 space-y-4">
                    <h3 class="text-xs font-bold text-blue-900 uppercase tracking-wider">Training &amp; Placement Cell (TPO) Head</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">TPO Officer Name</label>
                            <input type="text" name="tpo_name" value="<?= e($profile['tpo_name'] ?? '') ?>" placeholder="Prof. John Doe"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">TPO Official Email</label>
                            <input type="email" name="tpo_email" value="<?= e($profile['tpo_email'] ?? '') ?>" placeholder="tpo@college.edu"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">TPO Contact Phone</label>
                            <input type="tel" name="tpo_phone" value="<?= e($profile['tpo_phone'] ?? '') ?>" placeholder="+91 9876543210"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="placement_record_summary" class="block text-sm font-medium text-gray-700 mb-1.5">Campus Placement Highlights / Records</label>
                    <textarea id="placement_record_summary" name="placement_record_summary" rows="3"
                              placeholder="e.g. 94% placement rate in 2025-26 batch. Highest CTC: ₹45 LPA. Top recruiters: Google, Microsoft, TCS, Infosys..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none"><?= e($profile['placement_record_summary'] ?? '') ?></textarea>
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
