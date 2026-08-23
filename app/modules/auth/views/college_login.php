<?php
$pageTitle = $pageTitle ?? 'College Placement Portal';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-16 px-4 bg-gradient-to-b from-blue-950 via-slate-900 to-gray-900 min-h-[calc(100vh-4rem)]">
    <div class="w-full max-w-md">
        <!-- Institutional Badge -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Training &amp; Placement Cell (TPO) Gateway
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden text-gray-800">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-primary-600 p-8 text-center text-white">
                <div class="w-16 h-16 mx-auto bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4 text-white shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black tracking-tight">College TPO Portal</h1>
                <p class="text-blue-100 text-xs mt-1 font-medium">Campus Placement Drives, Student Batches &amp; Hackathons</p>
            </div>

            <!-- Form -->
            <form action="/college/login" method="POST" class="p-8 space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="college_email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">College TPO Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" id="college_email" name="email" value="<?= old('email') ?>" required autofocus
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="tpo@university.edu">
                    </div>
                </div>

                <div>
                    <label for="college_password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" id="college_password" name="password" required
                               class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="••••••••••••">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold text-sm rounded-xl hover:from-blue-700 hover:to-indigo-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Access Placement Dashboard &rarr;
                </button>
            </form>

            <!-- Footer links -->
            <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center text-xs text-gray-500">
                <p>Are you a Student? <a href="/login" class="text-blue-600 font-semibold hover:underline">Student Login here</a></p>
                <div class="mt-2 text-[11px] text-gray-400">
                    Need an institutional partnership account? <a href="/contact" class="text-indigo-600 font-medium hover:underline">Contact Administration</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
