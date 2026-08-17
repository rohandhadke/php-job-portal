<?php
$pageTitle = $pageTitle ?? 'My Profile';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-4xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
            <p class="text-sm text-gray-500 mt-1">Keep your profile complete to get better job matches</p>
        </div>

        <form action="/student/profile" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <!-- Personal Info -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                        <input type="text" id="name" name="name" value="<?= e($profile['name'] ?? '') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" value="<?= e($profile['email'] ?? '') ?>" disabled
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label for="dob" class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
                        <input type="date" id="dob" name="dob" value="<?= e($profile['dob'] ?? '') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location</label>
                        <input type="text" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>"
                               placeholder="e.g., Pune, Maharashtra"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Academic -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Academic Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1.5">Department</label>
                        <select id="department_id" name="department_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all bg-white">
                            <option value="">— Select Department —</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= ($profile['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                                    <?= e($dept['name']) ?> (<?= e($dept['code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="experience_years" class="block text-sm font-medium text-gray-700 mb-1.5">Experience (years)</label>
                        <input type="number" id="experience_years" name="experience_years" min="0" max="50"
                               value="<?= e($profile['experience_years'] ?? '0') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label for="education" class="block text-sm font-medium text-gray-700 mb-1.5">Education</label>
                        <textarea id="education" name="education" rows="3"
                                  placeholder="e.g., B.E. in Computer Engineering, XYZ University (2020–2024)"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"><?= e($profile['education'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Skills & Portfolio -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Skills & Portfolio</h2>
                <div class="space-y-5">
                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700 mb-1.5">Skills</label>
                        <input type="text" id="skills" name="skills" value="<?= e($profile['skills'] ?? '') ?>"
                               placeholder="e.g., JavaScript, Python, React, MySQL"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                        <p class="text-xs text-gray-400 mt-1">Comma-separated list of your skills</p>
                    </div>
                    <div>
                        <label for="portfolio_url" class="block text-sm font-medium text-gray-700 mb-1.5">Portfolio URL</label>
                        <input type="url" id="portfolio_url" name="portfolio_url" value="<?= e($profile['portfolio_url'] ?? '') ?>"
                               placeholder="https://github.com/yourname"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Resume Upload -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Resume</h2>
                <?php if (!empty($profile['resume_path'])): ?>
                    <div class="mb-4 flex items-center gap-3 p-3 bg-emerald-50 rounded-lg">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm text-emerald-700">Current resume uploaded</span>
                        <a href="<?= upload_url($profile['resume_path']) ?>" target="_blank" class="text-sm font-medium text-emerald-700 hover:text-emerald-800 ml-auto">View →</a>
                    </div>
                <?php endif; ?>
                <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 file:cursor-pointer cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">Accepted formats: PDF, DOC, DOCX (max 5MB)</p>
            </div>

            <!-- Submit -->
            <div class="flex justify-end">
                <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Save Profile
                </button>
            </div>
        </form>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
