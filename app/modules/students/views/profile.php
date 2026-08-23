<?php
$pageTitle = $pageTitle ?? 'My Career Profile';
include BASE_PATH . '/app/shared/layouts/header.php';

// Calculate Profile Strength
$completenessData = StudentProfile::getCompleteness((int) ($profile['user_id'] ?? Auth::id()));
$strengthPercent  = $completenessData['percent'];
$publicProfileUrl = url('/profile/' . ($profile['user_id'] ?? Auth::id()));
?>

<div class="flex min-h-[calc(100vh-4rem)] bg-gray-50/70">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_student.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl space-y-8">

        <!-- Top Profile Banner -->
        <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-purple-800/40">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-purple-600 text-white font-black text-2xl flex items-center justify-center shadow-lg shrink-0">
                        <?= strtoupper(substr($profile['name'] ?? 'C', 0, 1)) ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-2xl font-black"><?= e($profile['name'] ?? 'Candidate') ?></h1>
                            <?php if (!empty($profile['is_email_verified'])): ?>
                                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded-full">
                                    ✓ Email Verified
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($profile['phone'])): ?>
                                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30 rounded-full">
                                    📱 <?= e($profile['phone']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-purple-200 mt-1">
                            <?= !empty($profile['college_name']) ? '🏛️ ' . e($profile['college_name']) : '🏛️ AICTE Institute not set' ?>
                            <?= !empty($profile['department_name']) ? ' &bull; 📚 ' . e($profile['department_name']) : '' ?>
                        </p>
                        
                        <!-- Share Profile Actions -->
                        <div class="flex items-center gap-3 pt-3 flex-wrap">
                            <a href="<?= $publicProfileUrl ?>" target="_blank"
                               class="px-3.5 py-1.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5">
                                <span>👁️</span> View Public Portfolio ↗
                            </a>
                            <button type="button" onclick="copyPublicProfileLink('<?= $publicProfileUrl ?>')"
                                    id="btn-copy-profile-url"
                                    class="px-3.5 py-1.5 bg-purple-500/30 hover:bg-purple-500/50 border border-purple-400/40 text-purple-200 hover:text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5">
                                <span>🔗</span> Copy Shareable Link
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Profile Strength -->
                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/10 min-w-[220px] text-center md:text-right">
                    <div class="flex items-center justify-between text-xs font-semibold text-purple-200 mb-1.5">
                        <span>Profile Strength</span>
                        <span class="font-bold text-white"><?= $strengthPercent ?>%</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-400 to-teal-300 h-2 rounded-full transition-all duration-500" style="width: <?= $strengthPercent ?>%"></div>
                    </div>
                    <?php if ($strengthPercent >= 100): ?>
                        <p class="text-[10px] text-emerald-300 font-bold mt-1.5">🎉 100% Complete &amp; Visible to Recruiters</p>
                    <?php else: ?>
                        <p class="text-[10px] text-purple-300 mt-1.5">Complete education &amp; projects to reach 100%</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script>
        function copyPublicProfileLink(url) {
            navigator.clipboard.writeText(url).then(function() {
                var btn = document.getElementById('btn-copy-profile-url');
                var orig = btn.innerHTML;
                btn.innerHTML = '<span>✓</span> Copied Link!';
                setTimeout(function() { btn.innerHTML = orig; }, 2500);
            });
        }
        </script>

        <!-- ─── SECTION 1: Core Details & AICTE College ─── -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                    <span>👤</span> Personal &amp; Institutional Information
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Your core identity verified during signup and shown to employers</p>
            </div>

            <form action="/student/profile" method="POST" enctype="multipart/form-data" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?= e($profile['name'] ?? '') ?>" required
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Email (Verified / Read-Only) -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Verified Email</label>
                        <div class="relative">
                            <input type="email" value="<?= e($profile['email'] ?? '') ?>" disabled
                                   class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                            <span class="absolute right-3 top-2.5 text-xs text-emerald-600 font-bold">✓ Verified</span>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Mobile Phone *</label>
                        <input type="tel" id="phone" name="phone" value="<?= e($profile['phone'] ?? '') ?>" required
                               placeholder="e.g. +91 9876543210"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- AICTE College -->
                    <div>
                        <label for="college_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">College / Institute (AICTE Directory) *</label>
                        <input type="text" id="college_name" name="college_name" list="profile-colleges-datalist" value="<?= e($profile['college_name'] ?? '') ?>" required
                               placeholder="Search college (e.g. IIT Bombay, COEP, BITS...)"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                        <datalist id="profile-colleges-datalist">
                            <?php foreach ($colleges as $c): ?>
                                <option value="<?= e($c['name']) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <!-- Technical Stream -->
                    <div>
                        <label for="department_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Technical Stream / Specialization *</label>
                        <select id="department_id" name="department_id" required
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                            <option value="">— Select Technical Stream —</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= ($profile['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                                    <?= e($dept['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Graduation Batch -->
                    <div>
                        <label for="graduation_year" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Graduation Batch / Year</label>
                        <input type="number" id="graduation_year" name="graduation_year" min="2020" max="2032" value="<?= e($profile['graduation_year'] ?? '') ?>"
                               placeholder="e.g. 2026"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Current City / Location</label>
                        <input type="text" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>"
                               placeholder="e.g. Pune, Maharashtra"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- CGPA -->
                    <div>
                        <label for="cgpa" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Aggregate CGPA / Percentage</label>
                        <input type="text" id="cgpa" name="cgpa" value="<?= e($profile['cgpa'] ?? '') ?>"
                               placeholder="e.g. 8.75 / 85%"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Headline -->
                    <div class="md:col-span-2">
                        <label for="headline" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Professional Headline</label>
                        <input type="text" id="headline" name="headline" value="<?= e($profile['headline'] ?? '') ?>"
                               placeholder="e.g. Aspiring Full Stack Developer | React, Node.js, Python Enthusiast"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Bio -->
                    <div class="md:col-span-2">
                        <label for="bio" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">About Me / Career Objective</label>
                        <textarea id="bio" name="bio" rows="3"
                                  placeholder="Write a brief intro highlighting your passions, strengths, and goals..."
                                  class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none"><?= e($profile['bio'] ?? '') ?></textarea>
                    </div>

                    <!-- Technical Skills -->
                    <div class="md:col-span-2">
                        <label for="skills" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Technical Skills &amp; Tools (Comma Separated)</label>
                        <input type="text" id="skills" name="skills" value="<?= e($profile['skills'] ?? '') ?>"
                               placeholder="e.g. React, JavaScript, PHP, MySQL, Python, Docker, AWS, Git"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                        <?php if (!empty($profile['skills'])): ?>
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                <?php foreach (array_map('trim', explode(',', $profile['skills'])) as $sk): if (!empty($sk)): ?>
                                    <span class="px-2.5 py-0.5 bg-purple-50 text-purple-700 border border-purple-200 rounded-lg text-xs font-semibold"><?= e($sk) ?></span>
                                <?php endif; endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Social / Code Repos -->
                    <div>
                        <label for="github_url" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">GitHub Profile URL</label>
                        <input type="url" id="github_url" name="github_url" value="<?= e($profile['github_url'] ?? '') ?>"
                               placeholder="https://github.com/username"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>
                    <div>
                        <label for="linkedin_url" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">LinkedIn Profile URL</label>
                        <input type="url" id="linkedin_url" name="linkedin_url" value="<?= e($profile['linkedin_url'] ?? '') ?>"
                               placeholder="https://linkedin.com/in/username"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Resume Upload -->
                    <div class="md:col-span-2 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                        <label for="resume" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Resume / CV (PDF format)</label>
                        <?php if (!empty($profile['resume_path'])): ?>
                            <div class="mb-3 flex items-center justify-between p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                                <span class="text-xs text-emerald-800 font-semibold flex items-center gap-1.5">
                                    <span>📄</span> Current Resume Uploaded
                                </span>
                                <a href="<?= upload_url($profile['resume_path']) ?>" target="_blank" class="text-xs font-bold text-emerald-700 underline">
                                    Preview / Download ↗
                                </a>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="text-xs text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition-all">
                        Save Core Profile &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- ─── SECTION 2: Academic & Education History ─── -->
        <div id="tab-education" class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                        <span>🎓</span> Academic &amp; Degree History
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Add all your degrees (B.Tech, BCA, MCA, 12th, etc.)</p>
                </div>
            </div>

            <!-- Existing Education Records -->
            <?php if (!empty($educations)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($educations as $edu): ?>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex items-start justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900"><?= e($edu['degree']) ?> in <?= e($edu['field_of_study']) ?></h3>
                            <p class="text-xs text-gray-600 mt-0.5">🏛️ <?= e($edu['institution_name']) ?></p>
                            <div class="flex items-center gap-3 text-[11px] text-gray-400 mt-2">
                                <span>📅 <?= e($edu['start_year'] ?? '') ?> - <?= e($edu['end_year'] ?? 'Present') ?></span>
                                <?php if (!empty($edu['grade_or_cgpa'])): ?>
                                    <span class="font-bold text-emerald-700">CGPA: <?= e($edu['grade_or_cgpa']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <form action="/student/profile/delete-education" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $edu['id'] ?>">
                            <button type="submit" onclick="return confirm('Remove this education record?')" class="text-gray-400 hover:text-red-600 text-xs font-bold p-1">✕</button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add Education Inline Form -->
            <div class="p-5 bg-purple-50/40 rounded-2xl border border-purple-100">
                <h3 class="text-xs font-bold text-purple-900 uppercase tracking-wider mb-3">+ Add New Degree / Education</h3>
                <form action="/student/profile/add-education" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Degree (e.g. B.Tech / BCA)</label>
                        <input type="text" name="degree" required placeholder="B.Tech" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Field / Branch</label>
                        <input type="text" name="field_of_study" required placeholder="Computer Science" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">College / Institute Name</label>
                        <input type="text" name="institution_name" required placeholder="College name" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Start Year</label>
                        <input type="number" name="start_year" placeholder="2022" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">End / Passing Year</label>
                        <input type="number" name="end_year" placeholder="2026" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">CGPA / Grade</label>
                        <input type="text" name="grade_or_cgpa" placeholder="8.5 / 85%" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow">Add Degree</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ─── SECTION 3: Technical Projects ─── -->
        <div id="tab-projects" class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                    <span>💻</span> Technical Projects &amp; Repositories
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Showcase web apps, mobile apps, or open-source projects you built</p>
            </div>

            <!-- Existing Projects List -->
            <?php if (!empty($projects)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($projects as $proj): ?>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 space-y-2 relative">
                        <div class="flex items-start justify-between">
                            <h3 class="text-sm font-bold text-gray-900"><?= e($proj['title']) ?></h3>
                            <form action="/student/profile/delete-project" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $proj['id'] ?>">
                                <button type="submit" onclick="return confirm('Remove this project?')" class="text-gray-400 hover:text-red-600 text-xs font-bold">✕</button>
                            </form>
                        </div>
                        <?php if (!empty($proj['tech_stack'])): ?>
                            <span class="inline-block px-2.5 py-0.5 bg-blue-50 text-blue-700 rounded-md text-[11px] font-semibold"><?= e($proj['tech_stack']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($proj['description'])): ?>
                            <p class="text-xs text-gray-600"><?= e($proj['description']) ?></p>
                        <?php endif; ?>
                        <div class="flex items-center gap-3 text-xs pt-1">
                            <?php if (!empty($proj['project_url'])): ?>
                                <a href="<?= e($proj['project_url']) ?>" target="_blank" class="text-primary-600 font-bold hover:underline">Live Demo ↗</a>
                            <?php endif; ?>
                            <?php if (!empty($proj['github_url'])): ?>
                                <a href="<?= e($proj['github_url']) ?>" target="_blank" class="text-gray-700 font-bold hover:underline">GitHub Code ↗</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add Project Form -->
            <div class="p-5 bg-blue-50/40 rounded-2xl border border-blue-100">
                <h3 class="text-xs font-bold text-blue-900 uppercase tracking-wider mb-3">+ Add New Project</h3>
                <form action="/student/profile/add-project" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Project Title *</label>
                        <input type="text" name="title" required placeholder="e.g. AI Career Matcher" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Tech Stack</label>
                        <input type="text" name="tech_stack" placeholder="React, Node.js, Tailwind" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Live URL (Optional)</label>
                        <input type="url" name="project_url" placeholder="https://..." class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">GitHub Repo URL (Optional)</label>
                        <input type="url" name="github_url" placeholder="https://github.com/..." class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Brief Description</label>
                        <textarea name="description" rows="2" placeholder="Key features built and problems solved..." class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none"></textarea>
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow">Add Project</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ─── SECTION 4: Work Experience & Internships ─── -->
        <div id="tab-experience" class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                    <span>💼</span> Work Experience &amp; Internships
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">List past internships, freelance roles, or full-time experience</p>
            </div>

            <!-- Existing Experiences List -->
            <?php if (!empty($experiences)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($experiences as $exp): ?>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 space-y-1.5 relative">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900"><?= e($exp['job_title']) ?></h3>
                                <p class="text-xs font-medium text-gray-700">🏢 <?= e($exp['company_name']) ?> <?= !empty($exp['location']) ? '&bull; ' . e($exp['location']) : '' ?></p>
                            </div>
                            <form action="/student/profile/delete-experience" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $exp['id'] ?>">
                                <button type="submit" onclick="return confirm('Remove this experience?')" class="text-gray-400 hover:text-red-600 text-xs font-bold">✕</button>
                            </form>
                        </div>
                        <span class="inline-block px-2 py-0.5 bg-purple-50 text-purple-700 text-[10px] font-bold rounded"><?= e($exp['employment_type']) ?></span>
                        <?php if (!empty($exp['description'])): ?>
                            <p class="text-xs text-gray-600 mt-1"><?= e($exp['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add Experience Form -->
            <div class="p-5 bg-emerald-50/40 rounded-2xl border border-emerald-100">
                <h3 class="text-xs font-bold text-emerald-900 uppercase tracking-wider mb-3">+ Add Work Experience / Internship</h3>
                <form action="/student/profile/add-experience" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Job / Role Title *</label>
                        <input type="text" name="job_title" required placeholder="e.g. Frontend Intern" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Company / Organization *</label>
                        <input type="text" name="company_name" required placeholder="e.g. TechCorp" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Type</label>
                        <select name="employment_type" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                            <option value="Internship">Internship</option>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Freelance">Freelance</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Role Summary</label>
                        <textarea name="description" rows="2" placeholder="Responsibilities and accomplishments..." class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none"></textarea>
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow">Add Experience</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ─── SECTION 5: Certifications ─── -->
        <div id="tab-skills" class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-lg font-black text-gray-900 flex items-center gap-2">
                    <span>📜</span> Verified Certifications &amp; Courses
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Certificates from AWS, Coursera, NPTEL, Udemy, HackerRank, etc.</p>
            </div>

            <!-- Existing Certifications List -->
            <?php if (!empty($certifications)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($certifications as $cert): ?>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex items-start justify-between">
                        <div>
                            <h3 class="text-xs font-bold text-gray-900"><?= e($cert['title']) ?></h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Issued by <?= e($cert['issuing_org']) ?> <?= !empty($cert['issue_year']) ? '(' . e($cert['issue_year']) . ')' : '' ?></p>
                            <?php if (!empty($cert['credential_url'])): ?>
                                <a href="<?= e($cert['credential_url']) ?>" target="_blank" class="text-[11px] text-primary-600 font-bold hover:underline mt-1 block">Verify Credential ↗</a>
                            <?php endif; ?>
                        </div>
                        <form action="/student/profile/delete-certification" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $cert['id'] ?>">
                            <button type="submit" onclick="return confirm('Remove this certification?')" class="text-gray-400 hover:text-red-600 text-xs font-bold">✕</button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add Certification Form -->
            <div class="p-5 bg-amber-50/40 rounded-2xl border border-amber-100">
                <h3 class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-3">+ Add New Certification</h3>
                <form action="/student/profile/add-certification" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Certificate Title *</label>
                        <input type="text" name="title" required placeholder="e.g. AWS Certified Cloud Practitioner" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Issuing Organization</label>
                        <input type="text" name="issuing_org" placeholder="e.g. Amazon Web Services" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Credential URL (Optional)</label>
                        <input type="url" name="credential_url" placeholder="https://..." class="w-full px-3 py-2 bg-white border border-gray-300 rounded-xl text-xs outline-none">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow">Add Certification</button>
                    </div>
                </form>
            </div>
        </div>

    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
