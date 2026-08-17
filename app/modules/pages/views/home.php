<?php
$pageTitle = $pageTitle ?? 'Home';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-gray-800 to-primary-900">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25px 25px, rgba(255,255,255,0.15) 2px, transparent 0); background-size: 50px 50px;"></div>
    </div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-purple-500/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                Your Career Journey
                <span class="block mt-2 bg-gradient-to-r from-primary-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Starts Here
                </span>
            </h1>
            <p class="mt-6 text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Connect with top employers, participate in hackathons, attend events, and upskill with courses — all in one platform designed for your growth.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/register" class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-xl hover:from-primary-600 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 text-center">
                    Get Started Free
                </a>
                <a href="/jobs" class="w-full sm:w-auto px-8 py-3.5 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all text-center">
                    Browse Jobs
                </a>
            </div>
        </div>

        <!-- Platform Stats -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto">
            <?php
            $heroStats = [
                ['value' => $stats['jobs'],       'label' => 'Active Jobs',      'icon' => '💼'],
                ['value' => $stats['companies'],  'label' => 'Companies',        'icon' => '🏢'],
                ['value' => $stats['students'],   'label' => 'Students',         'icon' => '🎓'],
                ['value' => $stats['hackathons'], 'label' => 'Hackathons',       'icon' => '⚡'],
            ];
            foreach ($heroStats as $stat):
            ?>
            <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4 text-center">
                <div class="text-2xl mb-1"><?= $stat['icon'] ?></div>
                <p class="text-2xl font-bold text-white"><?= number_format($stat['value']) ?></p>
                <p class="text-xs text-gray-400"><?= $stat['label'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Everything you need to <span class="gradient-text">grow your career</span></h2>
            <p class="mt-3 text-gray-500 max-w-xl mx-auto">One platform, multiple opportunities. Whether you're a student, employer, college, or institute — we've got you covered.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $features = [
                ['title' => 'Job Board',     'desc' => 'Browse and apply to curated job opportunities from verified employers',      'icon' => '💼', 'color' => 'primary', 'link' => '/jobs'],
                ['title' => 'Hackathons',    'desc' => 'Compete in coding challenges, build projects, and win prizes',               'icon' => '⚡', 'color' => 'purple',  'link' => '/hackathons'],
                ['title' => 'Events',        'desc' => 'Attend workshops, seminars, and networking events from colleges',             'icon' => '🎤', 'color' => 'amber',   'link' => '/events'],
                ['title' => 'Courses',       'desc' => 'Upskill with courses and study materials from training institutes',           'icon' => '📚', 'color' => 'emerald', 'link' => '/courses'],
            ];
            foreach ($features as $f):
            ?>
            <a href="<?= $f['link'] ?>" class="group p-6 rounded-2xl border border-gray-100 hover:border-<?= $f['color'] ?>-200 hover:shadow-lg transition-all duration-300 bg-white">
                <div class="w-14 h-14 rounded-2xl bg-<?= $f['color'] ?>-50 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    <?= $f['icon'] ?>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2"><?= $f['title'] ?></h3>
                <p class="text-sm text-gray-500 leading-relaxed"><?= $f['desc'] ?></p>
                <span class="mt-4 inline-flex items-center text-sm font-medium text-<?= $f['color'] ?>-600 group-hover:gap-2 transition-all">
                    Explore
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Jobs -->
<?php if (!empty($featuredJobs)): ?>
<section class="py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured Jobs</h2>
                <p class="text-gray-500 mt-1">Latest opportunities from top employers</p>
            </div>
            <a href="/jobs" class="hidden sm:inline-flex items-center gap-1 px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition-colors text-sm">
                View all jobs
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($featuredJobs as $job): ?>
            <a href="/jobs/<?= $job['id'] ?>" class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-primary-200 transition-all duration-200 group">
                <div class="flex items-start gap-4">
                    <?php if (!empty($job['logo_path'])): ?>
                        <img src="<?= upload_url($job['logo_path']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover border border-gray-100">
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-primary-100 to-purple-100 flex items-center justify-center shrink-0">
                            <span class="text-lg font-bold text-primary-600"><?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 group-hover:text-primary-600 transition-colors truncate"><?= e($job['title']) ?></h3>
                        <p class="text-xs text-gray-500 mt-0.5"><?= e($job['company_name'] ?? 'Company') ?></p>
                    </div>
                    <?php if (!empty($job['is_featured'])): ?>
                        <span class="px-2 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full shrink-0">Featured</span>
                    <?php endif; ?>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <?php if (!empty($job['location'])): ?>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <?= e($job['location']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($job['job_type'])): ?>
                    <span class="px-2 py-0.5 text-xs bg-primary-50 text-primary-700 rounded-full"><?= ucfirst(e($job['job_type'])) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($job['salary_range'])): ?>
                    <span class="px-2 py-0.5 text-xs bg-emerald-50 text-emerald-700 rounded-full"><?= e($job['salary_range']) ?></span>
                    <?php endif; ?>
                </div>
                <p class="mt-3 text-xs text-gray-400"><?= timeAgo($job['created_at']) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="mt-8 text-center sm:hidden">
            <a href="/jobs" class="inline-flex items-center gap-1 px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 text-sm">View all jobs</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="py-16 lg:py-20 bg-gradient-to-r from-primary-600 to-purple-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white">Ready to take the next step?</h2>
        <p class="mt-3 text-lg text-purple-100">Join thousands of students and employers already using our platform.</p>
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/register" class="w-full sm:w-auto px-8 py-3.5 bg-white text-primary-700 font-semibold rounded-xl hover:bg-gray-100 shadow-lg transition-all text-center">
                Create Free Account
            </a>
            <a href="/contact" class="w-full sm:w-auto px-8 py-3.5 border-2 border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all text-center">
                Contact Us
            </a>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
