<?php
/**
 * Shared Layout — Footer
 * 
 * Links to all 5 CMS pages (Section 11), present platform-wide.
 * Also includes dropdown toggle JS used by header.
 */
$appName = config('app.name');
$currentYear = date('Y');
?>

<!-- ─── Footer ───────────────────────────────────────────── -->
<footer class="mt-auto bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <!-- Brand -->
            <div class="md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-white"><?= e($appName) ?></span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Connecting students, employers, colleges, and institutes — powering careers through jobs, hackathons, events, and courses.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Opportunities</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="/jobs" class="hover:text-primary-400 transition-colors">Browse Jobs &amp; Internships</a></li>
                    <li><a href="/hackathons" class="hover:text-primary-400 transition-colors">Hackathons &amp; Challenges</a></li>
                    <li><a href="/events" class="hover:text-primary-400 transition-colors">College Events</a></li>
                    <li><a href="/courses" class="hover:text-primary-400 transition-colors">Upskill Courses</a></li>
                </ul>
            </div>

            <!-- For Candidates & Info -->
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Candidates</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="/register" class="hover:text-primary-400 transition-colors">Student Sign Up</a></li>
                    <li><a href="/login" class="hover:text-primary-400 transition-colors">Candidate Log In</a></li>
                    <li><a href="/page/about-us" class="hover:text-primary-400 transition-colors">About Us</a></li>
                    <li><a href="/contact" class="hover:text-primary-400 transition-colors">Contact Support</a></li>
                </ul>
            </div>

            <!-- Partners & Higher Authorities -->
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Portals &amp; Partners</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="/college/login" class="hover:text-blue-400 transition-colors flex items-center gap-1"><span>🎓</span> College TPO Portal</a></li>
                    <li><a href="/employer/login" class="hover:text-purple-400 transition-colors flex items-center gap-1"><span>💼</span> Recruiter Login</a></li>
                    <li><a href="/employer/register" class="text-purple-400 hover:text-purple-300 font-semibold text-xs transition-colors flex items-center gap-1"><span>⚡</span> Register Company</a></li>
                    <li class="pt-2"><a href="/page/privacy-policy" class="hover:text-primary-400 text-xs text-gray-500 transition-colors">Privacy Policy</a> &bull; <a href="/page/terms-and-conditions" class="hover:text-primary-400 text-xs text-gray-500 transition-colors">Terms</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">&copy; <?= $currentYear ?> <?= e($appName) ?>. All rights reserved.</p>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <span>Made with ❤️ By Brimwing Softverse </span>
            </div>
        </div>
    </div>
</footer>

<!-- ─── Global JavaScript ────────────────────────────────── -->
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

