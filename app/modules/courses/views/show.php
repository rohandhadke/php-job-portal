<?php
$pageTitle = $pageTitle ?? $course['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <div class="bg-gradient-to-r from-gray-900 to-emerald-900 py-10 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold"><?= e($course['title']) ?></h1>
            <p class="text-emerald-200 mt-2 text-lg">Offered by <?= e($course['institute_name'] ?? 'Training Institute') ?></p>
            <div class="mt-4 flex flex-wrap gap-4 text-sm">
                <?php if (!empty($course['duration'])): ?>
                    <span class="px-3 py-1 bg-white/10 rounded-full">⏱️ <?= e($course['duration']) ?></span>
                <?php endif; ?>
                <span class="px-3 py-1 bg-emerald-400/20 text-emerald-200 rounded-full font-bold">
                    <?= $course['price'] > 0 ? formatCurrency($course['price']) : 'FREE' ?>
                </span>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <!-- Description -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">About This Course</h2>
                    <div class="prose text-sm text-gray-700 leading-relaxed"><?= $course['description'] ?></div>
                </div>

                <!-- Study Materials Section (Gated for Enrolled Students or Institute Owner) -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Course Study Materials</h2>

                    <?php if ($isEnrolled || (Auth::check() && Auth::id() == $course['institute_id'])): ?>
                        <?php if (empty($studyMaterials)): ?>
                            <p class="text-sm text-gray-400">No study materials uploaded yet.</p>
                        <?php else: ?>
                            <div class="space-y-3">
                                <?php foreach ($studyMaterials as $mat): ?>
                                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 bg-gray-50">
                                        <div class="flex items-center gap-3">
                                            <span class="text-xl">📄</span>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900"><?= e($mat['title']) ?></p>
                                                <p class="text-xs text-gray-400">Uploaded <?= timeAgo($mat['created_at']) ?></p>
                                            </div>
                                        </div>
                                        <a href="<?= upload_url($mat['file_path']) ?>" download target="_blank"
                                           class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                            Download
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center">
                            <p class="text-sm text-gray-600">Enroll in this course to access downloadable study materials and PDFs.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-center">
                    <p class="text-3xl font-extrabold text-emerald-600 mb-4">
                        <?= $course['price'] > 0 ? formatCurrency($course['price']) : 'FREE' ?>
                    </p>

                    <?php if (Auth::check() && Auth::isStudent()): ?>
                        <?php if ($isEnrolled): ?>
                            <div class="p-3 bg-emerald-50 text-emerald-700 font-semibold text-sm rounded-lg">
                                ✓ You are enrolled in this course
                            </div>
                        <?php else: ?>
                            <form action="/courses/<?= $course['id'] ?>/enroll" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg shadow-md">
                                    Enroll Now
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php elseif (!Auth::check()): ?>
                        <a href="/login" class="block w-full py-3 bg-emerald-600 text-white font-semibold rounded-lg">
                            Log in to Enroll
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
