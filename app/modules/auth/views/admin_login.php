<?php
$pageTitle = $pageTitle ?? 'Admin Security Gateway';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-16 px-4 bg-gradient-to-b from-gray-950 via-slate-900 to-gray-900 min-h-[calc(100vh-4rem)]">
    <div class="w-full max-w-md">
        <!-- Security Shield Badge -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-500/10 border border-red-500/30 text-red-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-red-400 animate-ping"></span>
                Confidential &bull; Restricted Gateway
            </div>
        </div>

        <!-- Card -->
        <div class="bg-slate-900/90 backdrop-blur-md rounded-3xl shadow-2xl border border-slate-700/60 overflow-hidden text-white">
            <!-- Header -->
            <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 p-8 text-center border-b border-slate-800">
                <div class="w-16 h-16 mx-auto bg-indigo-500/20 border border-indigo-500/40 rounded-2xl flex items-center justify-center mb-4 text-indigo-400 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-black tracking-tight text-white">Admin Security Access</h1>
                <p class="text-slate-400 text-xs mt-1.5 font-medium">Authorized platform management &amp; governance only</p>
            </div>

            <!-- Form -->
            <form action="/admin/login" method="POST" class="p-8 space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="admin_email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Admin Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                            </svg>
                        </div>
                        <input type="email" id="admin_email" name="email" value="<?= old('email') ?>" required autofocus
                               class="w-full pl-11 pr-4 py-3 bg-slate-950/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                               placeholder="admin@jobportal.com">
                    </div>
                </div>

                <div>
                    <label for="admin_password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Master Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <input type="password" id="admin_password" name="password" required
                               class="w-full pl-11 pr-4 py-3 bg-slate-950/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                               placeholder="••••••••••••">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-sm rounded-xl hover:from-indigo-500 hover:to-purple-500 shadow-lg shadow-indigo-900/50 transform hover:-translate-y-0.5 transition-all duration-200">
                    Verify &amp; Enter Admin Panel &rarr;
                </button>
            </form>

            <!-- Footer info -->
            <div class="px-8 py-4 bg-slate-950/60 border-t border-slate-800 text-center">
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    IP Address: <span class="font-mono text-slate-400"><?= e($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1') ?></span> &bull; All unauthorized access attempts are monitored and logged.
                </p>
                <div class="mt-2 flex justify-center gap-4 text-xs">
                    <a href="/login" class="text-indigo-400 hover:underline">Student Login</a>
                    <span class="text-slate-700">&bull;</span>
                    <a href="/college/login" class="text-indigo-400 hover:underline">College Portal</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
