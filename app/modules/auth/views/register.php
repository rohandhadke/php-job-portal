<?php
$pageTitle = $pageTitle ?? 'Candidate Sign Up';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-12 px-4 bg-gradient-to-b from-gray-50 to-gray-100">
    <div class="w-full max-w-lg">
        <!-- Badge -->
        <div class="text-center mb-5">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-50 border border-primary-200 text-primary-700 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-primary-500"></span>
                Job Seeker &bull; Student Account
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-600 via-purple-600 to-indigo-600 px-8 py-8 text-center text-white">
                <div class="w-16 h-16 mx-auto bg-white/20 rounded-2xl flex items-center justify-center mb-4 backdrop-blur-sm shadow-inner">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black tracking-tight">Create Free Account</h1>
                <p class="text-purple-100 text-xs mt-1 font-medium">Join to apply for top jobs, hackathons, events &amp; courses</p>
            </div>

            <!-- Form -->
            <form action="/register" method="POST" class="p-8 space-y-4" id="register-form">
                <?= csrf_field() ?>

                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" id="name" name="name" value="<?= old('name') ?>" required autofocus
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="e.g. John Doe">
                    </div>
                </div>

                <!-- Email Address -->
                <div>
                    <label for="reg-email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" id="reg-email" name="email" value="<?= old('email') ?>" required
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="you@example.com">
                    </div>
                </div>

                <!-- Mobile Phone (Compulsory) -->
                <div>
                    <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Mobile Phone Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <input type="tel" id="phone" name="phone" value="<?= old('phone') ?>" required minlength="10" maxlength="15"
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"
                               placeholder="10-digit mobile number (e.g. 9876543210)">
                    </div>
                </div>

                <!-- AICTE College Datalist (Compulsory) -->
                <div>
                    <label for="college_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        College / University (AICTE Directory) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="college_name" name="college_name" list="reg-colleges-datalist" value="<?= old('college_name') ?>" required
                           placeholder="Type to search college (e.g. IIT Bombay, COEP, BITS, MIT...)"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    <datalist id="reg-colleges-datalist">
                        <?php if (!empty($colleges)): ?>
                            <?php foreach ($colleges as $c): ?>
                                <option value="<?= e($c['name']) ?>"></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </datalist>
                </div>

                <!-- Technical Stream / Domain (Compulsory) -->
                <div>
                    <label for="department_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Technical Stream / Domain <span class="text-red-500">*</span>
                    </label>
                    <select id="department_id" name="department_id" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all bg-gray-50 text-gray-800">
                        <option value="">— Select Technical Stream —</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>" <?= old('department_id') == $dept['id'] ? 'selected' : '' ?>>
                                <?= e($dept['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Password -->
                <div>
                    <label for="reg-password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" id="reg-password" name="password" required minlength="6"
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="Min. 6 characters">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                               class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="Re-enter password">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full mt-2 py-3.5 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-bold text-sm rounded-xl hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Verify Email &amp; Phone (Get OTP) &rarr;
                </button>

                <div class="relative my-4 text-center">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                    <span class="relative px-3 bg-white text-xs font-semibold text-gray-400 uppercase tracking-wider">or sign up with</span>
                </div>

                <!-- Google One-Click Registration -->
                <a href="/auth/google" class="w-full py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all flex items-center justify-center gap-3">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                    </svg>
                    <span>One-Click Sign Up with Google</span>
                </a>
            </form>

            <!-- Footer -->
            <div class="px-8 pb-8 text-center border-t border-gray-100 pt-5 bg-gray-50/50">
                <p class="text-xs text-gray-600">
                    Already have an account?
                    <a href="/login" class="font-bold text-primary-600 hover:text-primary-700">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
