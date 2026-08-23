<?php
/**
 * Shared Layout — Header
 * 
 * Included at the top of every page. Expects $pageTitle to be set.
 * Handles: nav, auth state, notification bell, mobile menu.
 */
$appName = config('app.name');
$isLoggedIn = Auth::check();
$currentRole = Auth::role();
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Home') ?> — <?= e($appName) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Find jobs, hackathons, events, and courses. Connect with employers, colleges, and institutes on one platform.') ?>">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: {
                            50:  '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81', 950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts — Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="bg-gray-50 text-gray-700 min-h-screen flex flex-col antialiased"
      data-csrf="<?= e(csrf_token()) ?>"
      data-authenticated="<?= $isLoggedIn ? '1' : '0' ?>">

<!-- ─── Top Navigation ───────────────────────────────────── -->
<nav class="sticky top-0 z-50 glass border-b border-gray-200/60 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 hidden sm:block"><?= e($appName) ?></span>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="/jobs" class="nav-link <?= $currentPath === '/jobs' ? 'active' : '' ?> px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">Jobs</a>
                <a href="/hackathons" class="nav-link <?= str_starts_with($currentPath, '/hackathons') ? 'active' : '' ?> px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">Hackathons</a>
                <a href="/events" class="nav-link <?= str_starts_with($currentPath, '/events') ? 'active' : '' ?> px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">Events</a>
                <a href="/courses" class="nav-link <?= str_starts_with($currentPath, '/courses') ? 'active' : '' ?> px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 transition-colors">Courses</a>
                <?php if ($isLoggedIn && $currentRole === 'employer'): ?>
                    <a href="/employer/candidates" class="px-3 py-1.5 text-xs font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors ml-2">⚡ Find Talent</a>
                <?php endif; ?>
            </div>

            <!-- Right Side: Auth / User Menu -->
            <div class="flex items-center gap-3">
                <?php if ($isLoggedIn): ?>
                    <!-- Notification Bell -->
                    <?php component('notification_bell'); ?>

                    <!-- User Dropdown -->
                    <div class="relative" id="user-menu-container">
                        <button onclick="toggleDropdown('user-dropdown')" class="flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-gray-100 transition-colors" id="user-menu-btn">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-purple-500 flex items-center justify-center">
                                <span class="text-sm font-semibold text-white"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></span>
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-gray-700 max-w-[120px] truncate"><?= e($_SESSION['user_name'] ?? '') ?></span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="user-dropdown" class="hidden fade-in absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg ring-1 ring-black/5 py-1 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900"><?= e($_SESSION['user_name'] ?? '') ?></p>
                                <p class="text-xs text-gray-500"><?= e($_SESSION['user_email'] ?? '') ?></p>
                                <span class="mt-1 inline-block px-2 py-0.5 text-xs font-medium bg-primary-50 text-primary-700 rounded-full"><?= ucfirst(e($currentRole ?? '')) ?></span>
                            </div>
                            <a href="<?= Auth::dashboardUrl() ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                Dashboard
                            </a>
                            <?php if ($currentRole === 'student'): ?>
                            <a href="/student/profile" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                My Profile
                            </a>
                            <?php elseif ($currentRole === 'employer'): ?>
                            <a href="/employer/candidates" class="flex items-center gap-2 px-4 py-2 text-sm text-purple-700 hover:bg-purple-50 font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Candidate Talent Search
                            </a>
                            <a href="/employer/profile" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                Company Profile
                            </a>
                            <?php endif; ?>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="/logout" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Log Out
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login" class="px-3.5 py-2 text-sm font-semibold text-gray-700 hover:text-primary-600 transition-colors">Log In</a>
                    <a href="/register" class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-primary-500 to-purple-600 rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all">Sign Up</a>
                <?php endif; ?>

                <!-- Mobile Menu Button -->
                <button onclick="toggleDropdown('mobile-menu')" class="md:hidden p-2 rounded-lg hover:bg-gray-100" id="mobile-menu-btn">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden fade-in border-t border-gray-200/60">
        <div class="px-4 py-3 space-y-1">
            <a href="/jobs" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $currentPath === '/jobs' ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-100' ?>">Jobs</a>
            <a href="/hackathons" class="block px-3 py-2 rounded-lg text-sm font-medium <?= str_starts_with($currentPath, '/hackathons') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-100' ?>">Hackathons</a>
            <a href="/events" class="block px-3 py-2 rounded-lg text-sm font-medium <?= str_starts_with($currentPath, '/events') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-100' ?>">Events</a>
            <a href="/courses" class="block px-3 py-2 rounded-lg text-sm font-medium <?= str_starts_with($currentPath, '/courses') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-100' ?>">Courses</a>
            <?php if (!$isLoggedIn): ?>
            <div class="pt-2 border-t border-gray-200 space-y-1 text-xs">
                <a href="/login" class="block px-3 py-2 rounded-lg font-semibold text-primary-600 bg-primary-50">Candidate Log In</a>
                <a href="/register" class="block px-3 py-2 rounded-lg font-semibold text-purple-600 hover:bg-gray-100">Create Free Account</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if ($successMsg = flash('success')): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" id="flash-success">
    <div class="flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">
        <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= e($successMsg) ?></span>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600">&times;</button>
    </div>
</div>
<?php endif; ?>

<?php if ($errorMsg = flash('error')): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" id="flash-error">
    <div class="flex items-center gap-3 px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm">
        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= e($errorMsg) ?></span>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600">&times;</button>
    </div>
</div>
<?php endif; ?>
