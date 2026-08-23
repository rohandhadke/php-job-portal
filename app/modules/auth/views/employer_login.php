<?php
$pageTitle = $pageTitle ?? 'Recruiter & Employer Login';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-16 px-4 bg-gradient-to-b from-purple-950 via-slate-900 to-gray-900 min-h-[calc(100vh-4rem)]">
    <div class="w-full max-w-md">
        <!-- Recruiter Badge -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-purple-500/10 border border-purple-500/30 text-purple-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                Employer &amp; Recruiter Hub
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden text-gray-800">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 via-primary-600 to-indigo-600 p-8 text-center text-white">
                <div class="w-16 h-16 mx-auto bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4 text-white shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black tracking-tight">Recruiter Login</h1>
                <p class="text-purple-100 text-xs mt-1 font-medium">Post jobs, track applicants &amp; hire early talent</p>
            </div>

            <!-- Form -->
            <form action="/employer/login" method="POST" class="p-8 space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="employer_email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Work Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" id="employer_email" name="email" value="<?= old('email') ?>" required autofocus
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all"
                               placeholder="recruiter@company.com">
                    </div>
                </div>

                <div>
                    <label for="employer_password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" id="employer_password" name="password" required
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all"
                               placeholder="••••••••••••">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-sm rounded-xl hover:from-purple-700 hover:to-indigo-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Sign In to Recruiter Dashboard &rarr;
                </button>
            </form>

            <!-- Footer links -->
            <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center text-xs text-gray-500">
                <p>Don't have an employer account? <a href="/employer/register" class="text-purple-600 font-bold hover:underline">Register your company</a></p>
                <div class="mt-2 text-[11px] text-gray-400">
                    Are you a Student? <a href="/login" class="text-indigo-600 font-medium hover:underline">Student Sign In</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
