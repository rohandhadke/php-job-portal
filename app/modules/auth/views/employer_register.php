<?php
$pageTitle = $pageTitle ?? 'Register Your Company — Recruiter Hub';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-16 px-4 bg-gradient-to-b from-purple-950 via-slate-900 to-gray-900 min-h-[calc(100vh-4rem)]">
    <div class="w-full max-w-2xl">
        
        <!-- Recruiter Badge -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-purple-500/10 border border-purple-500/30 text-purple-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                Employer &amp; Recruiter Registration
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden text-gray-800">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-primary-600 to-indigo-600 p-8 text-center text-white">
                <div class="w-16 h-16 mx-auto bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4 text-white shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black tracking-tight">Register Your Company</h1>
                <p class="text-purple-100 text-xs mt-1 font-medium">Connect with top verified candidates from AICTE institutes across India</p>
            </div>

            <!-- Form -->
            <form action="/employer/register" method="POST" class="p-8 space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Company Name -->
                    <div class="sm:col-span-2">
                        <label for="company_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Company / Organization Name *</label>
                        <input type="text" id="company_name" name="company_name" value="<?= old('company_name') ?>" required autofocus
                               placeholder="e.g. Acme Technologies Inc."
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Recruiter Full Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Hiring Manager / Recruiter Name *</label>
                        <input type="text" id="name" name="name" value="<?= old('name') ?>" required
                               placeholder="e.g. Rajesh Sharma"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Work Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Official Work Email *</label>
                        <input type="email" id="email" name="email" value="<?= old('email') ?>" required
                               placeholder="recruiter@company.com"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Contact Phone / Mobile *</label>
                        <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>" required
                               placeholder="e.g. +91 9876543210"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Headquarters / City -->
                    <div>
                        <label for="headquarters" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Headquarters / City *</label>
                        <input type="text" id="headquarters" name="headquarters" value="<?= old('headquarters') ?>" required
                               placeholder="e.g. Bengaluru, Karnataka"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Industry Domain -->
                    <div>
                        <label for="industry" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Industry / Domain</label>
                        <select id="industry" name="industry"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                            <option value="">— Select Industry —</option>
                            <option value="Information Technology" <?= old('industry') === 'Information Technology' ? 'selected' : '' ?>>Information Technology &amp; Software</option>
                            <option value="Artificial Intelligence & ML" <?= old('industry') === 'Artificial Intelligence & ML' ? 'selected' : '' ?>>Artificial Intelligence &amp; Data Science</option>
                            <option value="FinTech & Banking" <?= old('industry') === 'FinTech & Banking' ? 'selected' : '' ?>>FinTech &amp; Financial Services</option>
                            <option value="E-Commerce & Retail" <?= old('industry') === 'E-Commerce & Retail' ? 'selected' : '' ?>>E-Commerce &amp; Retail</option>
                            <option value="Healthcare & BioTech" <?= old('industry') === 'Healthcare & BioTech' ? 'selected' : '' ?>>Healthcare &amp; Life Sciences</option>
                            <option value="EdTech & Learning" <?= old('industry') === 'EdTech & Learning' ? 'selected' : '' ?>>EdTech &amp; Education</option>
                            <option value="Consulting & Professional Services" <?= old('industry') === 'Consulting & Professional Services' ? 'selected' : '' ?>>Consulting &amp; Analytics</option>
                            <option value="Manufacturing & Core Engineering" <?= old('industry') === 'Manufacturing & Core Engineering' ? 'selected' : '' ?>>Manufacturing &amp; Core Engineering</option>
                            <option value="Other" <?= old('industry') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <!-- Employee Count -->
                    <div>
                        <label for="employee_count" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Company Size</label>
                        <select id="employee_count" name="employee_count"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                            <option value="1-10">1 - 10 employees (Startup)</option>
                            <option value="11-50">11 - 50 employees</option>
                            <option value="51-200" selected>51 - 200 employees</option>
                            <option value="201-500">201 - 500 employees</option>
                            <option value="500+">500+ employees (Enterprise)</option>
                        </select>
                    </div>

                    <!-- Website URL -->
                    <div class="sm:col-span-2">
                        <label for="website" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Company Website (Optional)</label>
                        <input type="url" id="website" name="website" value="<?= old('website') ?>"
                               placeholder="https://www.yourcompany.com"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Password *</label>
                        <input type="password" id="password" name="password" required minlength="6"
                               placeholder="Min 6 characters"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Password Confirm -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                               placeholder="Re-type password"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit"
                            class="w-full py-4 bg-gradient-to-r from-purple-600 via-primary-600 to-indigo-600 text-white font-bold text-sm rounded-xl hover:from-purple-700 hover:to-indigo-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        Create Company Account &amp; Start Hiring &rarr;
                    </button>
                </div>
            </form>

            <!-- Footer links -->
            <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 text-center text-xs text-gray-500 space-y-2">
                <p>
                    Already have an employer account?
                    <a href="/employer/login" class="text-purple-600 font-bold hover:underline">Recruiter Sign In &rarr;</a>
                </p>
                <div class="text-[11px] text-gray-400">
                    Are you a Student / Candidate?
                    <a href="/register" class="text-indigo-600 font-medium hover:underline">Candidate Registration</a>
                </div>
            </div>
        </div>

    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
