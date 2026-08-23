<?php
$pageTitle = $pageTitle ?? 'Company Profile';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_employer.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-4xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Company Profile</h1>
            <p class="text-sm text-gray-500 mt-1">This information is shown to candidates on your job listings</p>
        </div>

        <form action="/employer/profile" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <!-- Contact Info -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Person</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Your Name</label>
                        <input type="text" id="name" name="name" value="<?= e($profile['name'] ?? '') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" value="<?= e($profile['email'] ?? '') ?>" disabled
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                </div>
            </div>

            <!-- Company Info -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Company Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1.5">Company Name</label>
                        <input type="text" id="company_name" name="company_name" value="<?= e($profile['company_name'] ?? '') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="industry" class="block text-sm font-medium text-gray-700 mb-1.5">Industry</label>
                        <input type="text" id="industry" name="industry" value="<?= e($profile['industry'] ?? '') ?>"
                               placeholder="e.g., Information Technology"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="headquarters" class="block text-sm font-medium text-gray-700 mb-1.5">Headquarters</label>
                        <input type="text" id="headquarters" name="headquarters" value="<?= e($profile['headquarters'] ?? '') ?>"
                               placeholder="e.g., Mumbai, India"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 mb-1.5">Website</label>
                        <input type="url" id="website" name="website" value="<?= e($profile['website'] ?? '') ?>"
                               placeholder="https://yourcompany.com"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="employee_count" class="block text-sm font-medium text-gray-700 mb-1.5">Company Size</label>
                        <select id="employee_count" name="employee_count"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all bg-white">
                            <option value="">— Select —</option>
                            <?php
                            $sizes = ['1-10', '11-50', '51-200', '201-500', '501-1000', '1001-5000', '5000+'];
                            foreach ($sizes as $size):
                            ?>
                            <option value="<?= $size ?>" <?= ($profile['employee_count'] ?? '') === $size ? 'selected' : '' ?>><?= $size ?> employees</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="cin_or_gstin" class="block text-sm font-medium text-gray-700 mb-1.5">CIN / GSTIN / Registration No.</label>
                        <input type="text" id="cin_or_gstin" name="cin_or_gstin" value="<?= e($profile['cin_or_gstin'] ?? '') ?>"
                               placeholder="e.g. U72200MH2020PTC123456"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label for="hiring_contact_phone" class="block text-sm font-medium text-gray-700 mb-1.5">Direct Hiring Contact / Phone</label>
                        <input type="tel" id="hiring_contact_phone" name="hiring_contact_phone" value="<?= e($profile['hiring_contact_phone'] ?? '') ?>"
                               placeholder="+91 9876543210"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label for="founded_year" class="block text-sm font-medium text-gray-700 mb-1.5">Founded Year</label>
                        <input type="number" id="founded_year" name="founded_year" min="1950" max="2030" value="<?= e($profile['founded_year'] ?? '') ?>"
                               placeholder="e.g. 2018"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label for="tech_stack" class="block text-sm font-medium text-gray-700 mb-1.5">Core Tech Stack (Comma separated)</label>
                        <input type="text" id="tech_stack" name="tech_stack" value="<?= e($profile['tech_stack'] ?? '') ?>"
                               placeholder="e.g. PHP, Laravel, React, Node.js, Python, AWS, Docker"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label for="company_desc" class="block text-sm font-medium text-gray-700 mb-1.5">About the Company</label>
                        <textarea id="company_desc" name="company_desc" rows="4"
                                  placeholder="Tell candidates about your company, mission, culture..."
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"><?= e($profile['company_desc'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Logo Upload -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Company Logo</h2>
                <div class="flex items-center gap-6">
                    <?php if (!empty($profile['logo_path'])): ?>
                        <img src="<?= upload_url($profile['logo_path']) ?>" alt="Company Logo"
                             class="w-20 h-20 rounded-xl object-cover border border-gray-200">
                    <?php else: ?>
                        <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center border border-gray-200">
                            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                    <div>
                        <input type="file" id="logo" name="logo" accept="image/*"
                               class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 file:cursor-pointer cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG, or SVG. Max 2MB. Square ratio recommended.</p>
                    </div>
                </div>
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
