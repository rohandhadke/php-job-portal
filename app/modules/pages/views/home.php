<?php
$pageTitle = $pageTitle ?? 'Opportunity Hub — Jobs, Hackathons & Events';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 bg-gray-50/70 pb-16">
    <!-- ─── Top Opportunity Search & Discovery Bar (Unstop/Naukri Style) ─── -->
    <div class="bg-gradient-to-r from-gray-900 via-slate-900 to-indigo-950 text-white py-10 px-4 sm:px-6 lg:px-8 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-500/20 border border-primary-500/30 text-primary-300 text-xs font-semibold uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Live Technical Career Network
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Discover Jobs, Hackathons &amp; Technical Events
                    </h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">
                        Find verified opportunities across Software, AI, Cloud, Mobile, Design, and Product streams.
                    </p>
                </div>

                <!-- Fast Search Bar -->
                <form action="/jobs" method="GET" class="w-full md:w-96 flex items-center bg-white/10 backdrop-blur-md rounded-2xl p-1.5 border border-white/20 shadow-xl">
                    <div class="pl-3 pr-2 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="q" placeholder="Search by role, company, skill..."
                           class="w-full bg-transparent text-sm text-white placeholder-slate-400 focus:outline-none pr-3">
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-primary-500 to-indigo-600 hover:from-primary-600 hover:to-indigo-700 text-white font-semibold text-xs rounded-xl shadow-md transition-all shrink-0">
                        Explore
                    </button>
                </form>
            </div>

            <!-- Category / Universal Technical Stream Filter Chips -->
            <?php if (!empty($departments)): ?>
            <div class="mt-6 pt-5 border-t border-slate-800/80 flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar text-xs" style="scrollbar-width: none; -ms-overflow-style: none;">
                <span class="text-slate-400 font-semibold uppercase tracking-wider text-[11px] shrink-0 mr-1">Popular Streams:</span>
                <a href="/jobs" class="px-3 py-1.5 bg-white/15 hover:bg-white/25 text-white font-medium rounded-full transition-all shrink-0">
                    All Opportunities
                </a>
                <?php foreach ($departments as $dept): ?>
                <a href="/jobs?department_id=<?= $dept['id'] ?>" class="px-3 py-1.5 bg-slate-800/70 hover:bg-primary-600/30 hover:border-primary-400/50 border border-slate-700/60 text-slate-300 hover:text-white font-medium rounded-full transition-all shrink-0">
                    <?= e($dept['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ─── Interactive Marketing & Engagement Strip ─── -->
    <div class="bg-gradient-to-r from-primary-600 via-indigo-600 to-purple-700 text-white py-3 px-4 shadow-md">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4 text-xs font-medium">
            <div class="flex items-center gap-2">
                <span class="text-base">🚀</span>
                <span><strong>Multiple Hiring Partners</strong> actively sourcing technical talent this week</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-base">🏆</span>
                <span><strong>Big Prize Pools</strong> in active coding hackathons</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-base">✨</span>
                <span><strong>100% Free</strong> for all students &amp; candidates</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">

        <!-- ─── Personalized Student Summary Banner (If Logged In) ─── -->
        <?php if ($studentSummary): ?>
        <div class="bg-gradient-to-r from-primary-900 via-indigo-900 to-purple-950 text-white rounded-3xl p-6 shadow-xl border border-primary-700/40 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-black">Welcome back, <?= e($studentSummary['profile']['name'] ?? 'Candidate') ?>!</h2>
                        <span class="px-2.5 py-0.5 text-xs font-semibold bg-primary-400/20 border border-primary-400/30 text-primary-200 rounded-full">Student Hub</span>
                    </div>
                    <p class="text-sm text-slate-300 mt-1">Here is a quick snapshot of your active career pipeline</p>
                    
                    <div class="flex flex-wrap gap-4 mt-4">
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/10">
                            <span class="text-xs text-slate-400 block">Total Applied</span>
                            <span class="text-lg font-bold text-white"><?= $studentSummary['stats']['total'] ?> Jobs</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/10">
                            <span class="text-xs text-slate-400 block">Shortlisted</span>
                            <span class="text-lg font-bold text-amber-300"><?= $studentSummary['stats']['shortlisted'] ?></span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/10">
                            <span class="text-xs text-slate-400 block">Interviews / Offers</span>
                            <span class="text-lg font-bold text-emerald-300"><?= $studentSummary['stats']['interview'] + $studentSummary['stats']['offers'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="/student/dashboard" class="px-5 py-2.5 bg-white text-gray-900 hover:bg-gray-100 font-bold text-xs rounded-xl shadow transition-all">
                        Open Full Dashboard &rarr;
                    </a>
                    <a href="/student/applications" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-xs rounded-xl transition-all">
                        My Applications
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ─── Interactive Opportunity Switcher Tabs (Unstop Style) ─── -->
        <div class="flex items-center justify-between border-b border-gray-200 mb-8 pb-3 overflow-x-auto no-scrollbar" style="scrollbar-width: none; -ms-overflow-style: none;">
            <div class="flex items-center gap-2 sm:gap-4 shrink-0" id="opportunity-tabs">
                <button type="button" onclick="switchOpportunityTab('tab-jobs')" id="btn-tab-jobs"
                        class="opp-tab-btn active px-4 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2 bg-primary-600 text-white shadow-md transition-all">
                    <span>💼</span>
                    <span>Jobs &amp; Internships</span>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-white/20 text-white font-semibold"><?= $counts['jobs'] ?></span>
                </button>

                <button type="button" onclick="switchOpportunityTab('tab-hackathons')" id="btn-tab-hackathons"
                        class="opp-tab-btn px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 text-gray-600 hover:bg-gray-100 transition-all">
                    <span>⚡</span>
                    <span>Hackathons &amp; Challenges</span>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700 font-semibold"><?= $counts['hackathons'] ?></span>
                </button>

                <button type="button" onclick="switchOpportunityTab('tab-events')" id="btn-tab-events"
                        class="opp-tab-btn px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 text-gray-600 hover:bg-gray-100 transition-all">
                    <span>🎤</span>
                    <span>College Events</span>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700 font-semibold"><?= $counts['events'] ?></span>
                </button>

                <button type="button" onclick="switchOpportunityTab('tab-courses')" id="btn-tab-courses"
                        class="opp-tab-btn px-4 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 text-gray-600 hover:bg-gray-100 transition-all">
                    <span>📚</span>
                    <span>Upskilling Courses</span>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700 font-semibold"><?= $counts['courses'] ?></span>
                </button>
            </div>

            <a href="/jobs" id="view-all-link" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:text-primary-700 shrink-0">
                View all listings &rarr;
            </a>
        </div>

        <!-- ─── TAB 1: Jobs & Internships (Internshala Style) ─── -->
        <div id="tab-jobs" class="opp-content-pane space-y-4">
            <?php if (empty($jobs)): ?>
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-sm">
                    <p class="text-gray-400 text-base">No active job openings right now. Check back soon!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php foreach ($jobs as $job): ?>
                    <a href="/jobs/<?= $job['id'] ?>" class="block bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-xl hover:border-primary-300 transition-all duration-200 group">
                        <!-- Top: Title & Logo -->
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-bold text-gray-900 group-hover:text-primary-600 transition-colors truncate"><?= e($job['title']) ?></h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs font-semibold text-gray-500 truncate"><?= e($job['company_name'] ?? 'Company') ?></span>
                                    <?php if ($job['status'] === 'active'): ?>
                                        <span class="px-2 py-0.5 text-[10px] font-bold text-blue-600 bg-blue-50 border border-blue-100 rounded-md shrink-0">Actively hiring</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($job['logo_path'])): ?>
                                <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-10 h-10 rounded-xl object-cover border border-gray-100 shrink-0">
                            <?php else: ?>
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center shrink-0">
                                    <span class="text-sm font-bold text-primary-600"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Details Row -->
                        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-gray-500 font-medium">
                            <?php if (!empty($job['location'])): ?>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                    <?= e($job['location']) ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($job['salary_range'])): ?>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <?= e(formatSalary($job['salary_range'])) ?>
                                </span>
                            <?php endif; ?>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <?= !empty($job['experience_required']) ? e($job['experience_required']) : 'Fresher Job' ?>
                            </span>
                        </div>

                        <!-- Snippet -->
                        <?php if (!empty($job['description'])): ?>
                            <div class="mt-3 text-xs text-gray-500 line-clamp-2">
                                <?= e(strip_tags($job['description'])) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Footer -->
                        <div class="mt-4 pt-3.5 border-t border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 rounded-full">
                                    <?= timeAgo($job['created_at']) ?>
                                </span>
                                <span class="px-2.5 py-0.5 text-[11px] font-medium text-gray-600 bg-gray-100 rounded-full">
                                    <?= ucfirst(e($job['job_type'])) ?>
                                </span>
                            </div>
                            <span class="text-xs font-bold text-primary-600 group-hover:translate-x-0.5 transition-transform">
                                <?= !empty($job['external_apply_url']) ? 'Apply on other site ↗' : 'Apply Now ↗' ?>
                            </span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center pt-4">
                    <a href="/jobs" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all">
                        Browse All <?= $counts['jobs'] ?> Job Listings &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- ─── TAB 2: Hackathons & Challenges (Unstop Style) ─── -->
        <div id="tab-hackathons" class="opp-content-pane hidden space-y-4">
            <?php if (empty($hackathons)): ?>
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-sm">
                    <p class="text-gray-400 text-base">No active hackathons currently open. Stay tuned for upcoming coding challenges!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($hackathons as $hack): ?>
                    <a href="/hackathons/<?= $hack['id'] ?>" class="block bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-xl hover:border-purple-300 transition-all group">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 text-[11px] font-bold text-purple-700 bg-purple-50 border border-purple-100 rounded-lg flex items-center gap-1">
                                <span>⚡</span> Coding Challenge
                            </span>
                            <?php if (!empty($hack['prize_pool'])): ?>
                                <span class="px-2.5 py-1 text-[11px] font-extrabold text-amber-700 bg-amber-50 rounded-lg">
                                    🏆 <?= e(formatSalary($hack['prize_pool'])) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 class="text-base font-bold text-gray-900 group-hover:text-purple-600 transition-colors line-clamp-1"><?= e($hack['title']) ?></h3>
                        <p class="text-xs text-gray-500 mt-1">Organized by <span class="font-medium text-gray-700"><?= e($hack['organizer_name']) ?></span></p>

                        <div class="mt-4 p-3 bg-gray-50 rounded-xl space-y-1.5 text-xs text-gray-600">
                            <div class="flex justify-between">
                                <span>Starts:</span>
                                <span class="font-semibold text-gray-800"><?= formatDate($hack['start_date']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Team Size:</span>
                                <span class="font-semibold text-gray-800"><?= $hack['team_size_min'] ?> - <?= $hack['team_size_max'] ?? 'Open' ?> members</span>
                            </div>
                            <div class="flex justify-between text-purple-600 font-semibold">
                                <span>Participants:</span>
                                <span><?= $hack['participant_count'] ?> Registered</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-[11px] text-gray-400">Open for all students</span>
                            <span class="text-xs font-bold text-purple-600 group-hover:underline">Register Now &rarr;</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center pt-4">
                    <a href="/hackathons" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all">
                        View All Hackathons &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- ─── TAB 3: College Events & Placement Webinars ─── -->
        <div id="tab-events" class="opp-content-pane hidden space-y-4">
            <?php if (empty($events)): ?>
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-sm">
                    <p class="text-gray-400 text-base">No upcoming college events scheduled at this moment.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($events as $event): ?>
                    <a href="/events/<?= $event['id'] ?>" class="block bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-xl hover:border-blue-300 transition-all group">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-100 rounded-lg">
                                <?= ucfirst(e($event['event_type'] ?? 'Campus Event')) ?>
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-semibold text-gray-500 uppercase bg-gray-100 rounded-md">
                                <?= ucfirst(e($event['mode'])) ?>
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-1"><?= e($event['title']) ?></h3>
                        <p class="text-xs text-gray-500 mt-1">Host: <span class="font-medium text-gray-700"><?= e($event['organizer_name']) ?></span></p>

                        <div class="mt-4 p-3 bg-blue-50/50 rounded-xl space-y-1 text-xs text-gray-600">
                            <p class="font-semibold text-blue-950">📅 <?= formatDate($event['start_at']) ?></p>
                            <?php if (!empty($event['venue'])): ?>
                                <p class="truncate">📍 <?= e($event['venue']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500"><?= $event['registration_count'] ?> registered</span>
                            <span class="text-xs font-bold text-blue-600 group-hover:underline">Join Event &rarr;</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center pt-4">
                    <a href="/events" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all">
                        View All College Events &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- ─── TAB 4: Upskilling Courses ─── -->
        <div id="tab-courses" class="opp-content-pane hidden space-y-4">
            <?php if (empty($courses)): ?>
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-sm">
                    <p class="text-gray-400 text-base">No active courses published right now.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php foreach ($courses as $course): ?>
                    <a href="/courses/<?= $course['id'] ?>" class="block bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-xl hover:border-emerald-300 transition-all group">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg">
                                📚 Certified
                            </span>
                            <span class="px-2.5 py-1 text-xs font-extrabold <?= $course['price'] == 0 ? 'text-emerald-600 bg-emerald-50' : 'text-gray-900 bg-gray-100' ?> rounded-lg">
                                <?= $course['price'] == 0 ? 'FREE' : '₹' . number_format($course['price']) ?>
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-gray-900 group-hover:text-emerald-600 transition-colors line-clamp-1"><?= e($course['title']) ?></h3>
                        <p class="text-xs text-gray-500 mt-1">By <span class="font-medium text-gray-700"><?= e($course['institute_name']) ?></span></p>

                        <?php if (!empty($course['duration'])): ?>
                            <p class="text-xs text-gray-500 mt-2">⏱ Duration: <span class="font-medium text-gray-700"><?= e($course['duration']) ?></span></p>
                        <?php endif; ?>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500"><?= $course['enrollment_count'] ?> learners</span>
                            <span class="text-xs font-bold text-emerald-600 group-hover:underline">Start Course &rarr;</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center pt-4">
                    <a href="/courses" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all">
                        Explore All Courses &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- ─── Attractive Marketing & Career Accelerator Section ─── -->
        <div class="mt-16 bg-gradient-to-br from-indigo-900 via-slate-900 to-purple-950 text-white rounded-3xl p-8 sm:p-12 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-xs font-bold uppercase tracking-wider mb-3">
                        ⚡ Fast-Track Hiring
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight">
                        Launch Your Technical Career with Confidence
                    </h2>
                    <p class="text-slate-300 text-sm mt-3 leading-relaxed">
                        Create your free verified student profile to get discovered directly by hiring managers, participate in funded hackathons, and receive curated job alerts matching your skills.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6">
                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <span class="text-lg font-black text-amber-400">100%</span>
                            <p class="text-[11px] text-slate-300">Verified Openings</p>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <span class="text-lg font-black text-emerald-400">₹6-24 LPA</span>
                            <p class="text-[11px] text-slate-300">Typical Tech Packages</p>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <span class="text-lg font-black text-purple-400">&lt; 48 hrs</span>
                            <p class="text-[11px] text-slate-300">Direct Recruiter Feedback</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col gap-3 w-full lg:w-auto shrink-0">
                    <?php if (!Auth::check()): ?>
                    <a href="/register" class="px-8 py-3.5 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-sm rounded-xl shadow-lg hover:shadow-xl text-center transform hover:-translate-y-0.5 transition-all">
                        Create Free Account &rarr;
                    </a>
                    <a href="/login" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm rounded-xl text-center transition-all">
                        Candidate Sign In
                    </a>
                    <?php else: ?>
                    <a href="/jobs" class="px-8 py-3.5 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-sm rounded-xl shadow-lg text-center transition-all">
                        Search Open Jobs &rarr;
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
function switchOpportunityTab(tabId) {
    // Hide all panes
    document.querySelectorAll('.opp-content-pane').forEach(el => el.classList.add('hidden'));
    
    // Deactivate all tab buttons
    document.querySelectorAll('.opp-tab-btn').forEach(btn => {
        btn.classList.remove('bg-primary-600', 'text-white', 'shadow-md');
        btn.classList.add('text-gray-600', 'hover:bg-gray-100');
        const badge = btn.querySelector('span:last-child');
        if (badge) {
            badge.classList.remove('bg-white/20', 'text-white');
            badge.classList.add('bg-gray-100', 'text-gray-700');
        }
    });

    // Show target pane
    const targetPane = document.getElementById(tabId);
    if (targetPane) targetPane.classList.remove('hidden');

    // Activate target button
    const targetBtn = document.getElementById('btn-' + tabId);
    if (targetBtn) {
        targetBtn.classList.remove('text-gray-600', 'hover:bg-gray-100');
        targetBtn.classList.add('bg-primary-600', 'text-white', 'shadow-md');
        const badge = targetBtn.querySelector('span:last-child');
        if (badge) {
            badge.classList.remove('bg-gray-100', 'text-gray-700');
            badge.classList.add('bg-white/20', 'text-white');
        }
    }

    // Update view-all link
    const viewAllLink = document.getElementById('view-all-link');
    if (viewAllLink) {
        if (tabId === 'tab-jobs') {
            viewAllLink.href = '/jobs';
            viewAllLink.textContent = 'View all jobs →';
        } else if (tabId === 'tab-hackathons') {
            viewAllLink.href = '/hackathons';
            viewAllLink.textContent = 'View all hackathons →';
        } else if (tabId === 'tab-events') {
            viewAllLink.href = '/events';
            viewAllLink.textContent = 'View all events →';
        } else if (tabId === 'tab-courses') {
            viewAllLink.href = '/courses';
            viewAllLink.textContent = 'View all courses →';
        }
    }
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
