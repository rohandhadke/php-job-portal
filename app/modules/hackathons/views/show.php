<?php
$pageTitle = $pageTitle ?? $hackathon['title'];
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <div class="bg-gradient-to-r from-gray-900 to-purple-950 py-10 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="px-3 py-1 bg-purple-500/20 text-purple-200 rounded-full text-xs font-bold uppercase tracking-wider">Hackathon</span>
            <h1 class="text-3xl font-bold mt-2"><?= e($hackathon['title']) ?></h1>
            <div class="mt-4 flex flex-wrap gap-4 text-sm text-purple-200">
                <span>📅 <?= formatDate($hackathon['start_date']) ?> — <?= formatDate($hackathon['end_date']) ?></span>
                <?php if (!empty($hackathon['prize_pool'])): ?>
                    <span class="font-bold text-amber-300">🏆 Prize Pool: <?= e($hackathon['prize_pool']) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">About the Hackathon</h2>
                    <div class="prose text-sm text-gray-700 leading-relaxed"><?= $hackathon['description'] ?></div>
                </div>

                <!-- Project Submission Box (If Registered) -->
                <?php if ($isRegistered): ?>
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-6">
                        <h2 class="text-lg font-bold text-purple-900 mb-2">🚀 Project Submission</h2>
                        <p class="text-xs text-purple-700 mb-4">Submit your GitHub repository link and demo details before the deadline.</p>

                        <?php if (!empty($submission)): ?>
                            <div class="bg-white rounded-lg p-4 border border-purple-200 space-y-2 text-sm">
                                <p class="font-bold text-gray-900">Submitted: <?= e($submission['title']) ?></p>
                                <p class="text-xs text-gray-500">Repo: <a href="<?= e($submission['repo_url']) ?>" target="_blank" class="text-purple-600 hover:underline"><?= e($submission['repo_url']) ?></a></p>
                                <p class="text-xs text-gray-400">Submitted at <?= formatDateTime($submission['submitted_at']) ?></p>
                            </div>
                        <?php else: ?>
                            <form action="/hackathons/<?= $hackathon['id'] ?>/submit" method="POST" class="space-y-4">
                                <?= csrf_field() ?>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Project Title *</label>
                                    <input type="text" name="title" required placeholder="e.g. AI Career Matcher" class="w-full px-3 py-2 border rounded-lg text-sm outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">GitHub / Code Repository URL *</label>
                                    <input type="url" name="repo_url" required placeholder="https://github.com/user/project" class="w-full px-3 py-2 border rounded-lg text-sm outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Live Demo / Video URL (Optional)</label>
                                    <input type="url" name="demo_url" placeholder="https://myproject.demo.com" class="w-full px-3 py-2 border rounded-lg text-sm outline-none">
                                </div>
                                <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-semibold text-sm rounded-lg shadow-md">
                                    Submit Project
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Registration Action -->
            <div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-center">
                    <?php if (Auth::check() && Auth::isStudent()): ?>
                        <?php if ($isRegistered): ?>
                            <div class="p-3 bg-purple-50 text-purple-700 font-semibold text-sm rounded-lg mb-3">
                                ✓ You are registered for this hackathon
                            </div>
                        <?php else: ?>
                            <form action="/hackathons/<?= $hackathon['id'] ?>/register" method="POST" class="space-y-3">
                                <?= csrf_field() ?>
                                <input type="text" name="team_name" placeholder="Team Name (Optional)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none">
                                <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md">
                                    Register Now
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php elseif (!Auth::check()): ?>
                        <a href="/login" class="block w-full py-3 bg-purple-600 text-white font-semibold rounded-lg">Log in to Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
