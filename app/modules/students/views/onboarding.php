<?php
$pageTitle = $pageTitle ?? 'Complete Your Candidate Profile';
include BASE_PATH . '/app/shared/layouts/header.php';

$activePhase = isset($_GET['phase']) ? (int) $_GET['phase'] : ($currentPhase ?? 1);
$activePhase = max(1, min(4, $activePhase));
?>

<main class="flex-1 bg-gray-50/80 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto space-y-8">

        <!-- Top Header & Profile Strength Bar -->
        <div class="bg-gradient-to-r from-primary-900 via-slate-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-800">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-500/20 text-primary-300 border border-primary-500/30 text-xs font-semibold uppercase tracking-wider mb-2">
                        <span>🚀</span> Step-by-Step Profile Builder
                    </div>
                    <h1 class="text-2xl font-black">Build Your Verified Candidate Profile</h1>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">
                        Recruiters prioritize complete profiles. Complete all 4 quick phases to stand out.
                    </p>
                </div>

                <!-- Profile Strength -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 shrink-0 text-center sm:text-left min-w-[180px]">
                    <div class="flex items-center justify-between text-xs mb-1.5 font-bold">
                        <span class="text-slate-300">Phase Progress:</span>
                        <span class="text-emerald-400"><?= $activePhase * 25 ?>% Complete</span>
                    </div>
                    <div class="w-full h-2.5 bg-white/20 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-primary-400 to-emerald-400 rounded-full transition-all duration-500" style="width: <?= $activePhase * 25 ?>%;"></div>
                    </div>
                </div>
            </div>

            <!-- Stepper Tabs -->
            <div class="mt-8 pt-6 border-t border-slate-800/80 grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="?phase=1" class="flex items-center gap-2 p-2.5 rounded-xl text-xs font-bold transition-all <?= $activePhase === 1 ? 'bg-primary-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] <?= $activePhase >= 1 ? 'bg-white text-primary-700 font-black' : 'bg-slate-700 text-slate-300' ?>">1</span>
                    <span>College &amp; Info</span>
                </a>
                <a href="?phase=2" class="flex items-center gap-2 p-2.5 rounded-xl text-xs font-bold transition-all <?= $activePhase === 2 ? 'bg-primary-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] <?= $activePhase >= 2 ? 'bg-white text-primary-700 font-black' : 'bg-slate-700 text-slate-300' ?>">2</span>
                    <span>Education</span>
                </a>
                <a href="?phase=3" class="flex items-center gap-2 p-2.5 rounded-xl text-xs font-bold transition-all <?= $activePhase === 3 ? 'bg-primary-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] <?= $activePhase >= 3 ? 'bg-white text-primary-700 font-black' : 'bg-slate-700 text-slate-300' ?>">3</span>
                    <span>Projects &amp; Exp</span>
                </a>
                <a href="?phase=4" class="flex items-center gap-2 p-2.5 rounded-xl text-xs font-bold transition-all <?= $activePhase === 4 ? 'bg-primary-600 text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] <?= $activePhase >= 4 ? 'bg-white text-primary-700 font-black' : 'bg-slate-700 text-slate-300' ?>">4</span>
                    <span>Skills &amp; Resume</span>
                </a>
            </div>
        </div>

        <!-- ─── PHASE 1: Personal, Phone & AICTE College ─── -->
        <?php if ($activePhase === 1): ?>
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900">Phase 1: Basic &amp; College Information</h2>
                <p class="text-xs text-gray-500 mt-1">Select your college from our AICTE/University registry or type your institute name.</p>
            </div>

            <form action="/student/onboarding/phase1" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name</label>
                        <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Mobile Phone (for OTP &amp; Recruiter SMS)</label>
                        <input type="tel" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="+91 9876543210"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                </div>

                <!-- AICTE College Datalist Selector -->
                <div>
                    <label for="college_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        College / University (AICTE / UGC / NIRF Directory)
                    </label>
                    <input type="text" id="college_name" name="college_name" list="colleges-datalist"
                           value="<?= e($user['college_name'] ?? '') ?>"
                           placeholder="Type to search your college (e.g. IIT Bombay, COEP, BITS Pilani, VIT...)"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-gray-50/50">
                    
                    <datalist id="colleges-datalist">
                        <?php foreach ($colleges as $col): ?>
                            <option value="<?= e($col['name']) ?>"><?= e($col['state']) ? ' — ' . e($col['state']) : '' ?></option>
                        <?php endforeach; ?>
                    </datalist>
                    <p class="text-[11px] text-gray-400 mt-1">If your college is not listed, simply type its full name above.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="department_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Technical Stream</label>
                        <select id="department_id" name="department_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                            <option value="">— Select Technical Stream —</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= ($profile['department_id'] ?? 0) == $dept['id'] ? 'selected' : '' ?>>
                                    <?= e($dept['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="graduation_year" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Graduation Year</label>
                        <input type="number" id="graduation_year" name="graduation_year" min="2020" max="2032"
                               value="<?= e($profile['graduation_year'] ?? date('Y')) ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>

                    <div>
                        <label for="location" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Current City / Location</label>
                        <input type="text" id="location" name="location" value="<?= e($profile['location'] ?? '') ?>" placeholder="e.g. Pune, Mumbai, Bangalore"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                </div>

                <div>
                    <label for="headline" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Professional Headline / Tagline</label>
                    <input type="text" id="headline" name="headline" value="<?= e($profile['headline'] ?? '') ?>"
                           placeholder="e.g. Aspiring Full Stack Developer | Final Year CS Student @ COEP | React & Python Enthusiast"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                </div>

                <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                    <a href="/student/dashboard" class="text-xs text-gray-500 hover:underline">Skip for now</a>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-bold text-sm rounded-xl shadow hover:shadow-md transition-all">
                        Save &amp; Continue to Phase 2 &rarr;
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- ─── PHASE 2: Education Records ─── -->
        <?php if ($activePhase === 2): ?>
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Phase 2: Education &amp; Academic Background</h2>
                <p class="text-xs text-gray-500 mt-1">Add your degrees (B.Tech, BCA, MCA, Diploma, 12th) and CGPA.</p>
            </div>

            <!-- Existing Education Records -->
            <?php if (!empty($educations)): ?>
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Added Qualifications:</h3>
                <?php foreach ($educations as $edu): ?>
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200/80 flex items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900"><?= e($edu['degree']) ?> in <?= e($edu['field_of_study']) ?></h4>
                        <p class="text-xs text-gray-600 mt-0.5">🏛️ <?= e($edu['institution_name']) ?></p>
                        <p class="text-[11px] text-gray-500 mt-1">
                            <span>📅 <?= e($edu['start_year'] ?? '') ?> - <?= e($edu['end_year'] ?? '') ?></span>
                            <?php if (!empty($edu['grade_or_cgpa'])): ?>
                                <span class="ml-3 font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">CGPA/Score: <?= e($edu['grade_or_cgpa']) ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <form action="/student/onboarding/delete-item" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="type" value="education">
                        <input type="hidden" name="id" value="<?= $edu['id'] ?>">
                        <button type="submit" onclick="return confirm('Remove this qualification?')" class="text-red-500 hover:text-red-700 text-xs font-semibold p-2">✕ Remove</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Add Education Form -->
            <form action="/student/onboarding/phase2" method="POST" class="p-5 bg-blue-50/40 rounded-2xl border border-blue-100 space-y-4">
                <?= csrf_field() ?>
                <h3 class="text-xs font-bold text-blue-900 uppercase tracking-wider">+ Add Degree / Qualification</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Degree / Course</label>
                        <input type="text" name="degree" placeholder="e.g. B.Tech / B.E. / BCA / MCA / B.Sc" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Field of Specialization</label>
                        <input type="text" name="field_of_study" placeholder="e.g. Computer Science, AI, Information Tech"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">College / Institute Name</label>
                        <input type="text" name="institution_name" list="colleges-datalist" placeholder="Institute name" required
                               value="<?= e($user['college_name'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Passing Year</label>
                        <input type="number" name="end_year" placeholder="2026"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">CGPA / Percentage</label>
                        <input type="text" name="grade_or_cgpa" placeholder="e.g. 8.75 CGPA or 85%"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <a href="?phase=1" class="text-xs text-gray-500">&larr; Back to Phase 1</a>
                    <div class="flex gap-2">
                        <a href="?phase=3" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl">Next Phase &rarr;</a>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow">Save &amp; Continue &rarr;</button>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- ─── PHASE 3: Projects & Work Experience ─── -->
        <?php if ($activePhase === 3): ?>
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Phase 3: Work Experience, Internships &amp; Projects</h2>
                <p class="text-xs text-gray-500 mt-1">Showcase your hands-on coding projects, hackathon prototypes, and internship achievements.</p>
            </div>

            <!-- Existing Projects List -->
            <?php if (!empty($projects)): ?>
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Added Projects:</h3>
                <?php foreach ($projects as $p): ?>
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200/80 flex items-start justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900"><?= e($p['title']) ?></h4>
                        <?php if (!empty($p['tech_stack'])): ?>
                            <span class="inline-block mt-1 text-[11px] font-semibold text-purple-700 bg-purple-50 px-2.5 py-0.5 rounded-full">Stack: <?= e($p['tech_stack']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($p['description'])): ?>
                            <p class="text-xs text-gray-600 mt-1"><?= e($p['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <form action="/student/onboarding/delete-item" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="type" value="project">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold p-2">✕</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Add Project / Experience Form -->
            <form action="/student/onboarding/phase3" method="POST" class="p-5 bg-purple-50/40 rounded-2xl border border-purple-100 space-y-4">
                <?= csrf_field() ?>
                <h3 class="text-xs font-bold text-purple-900 uppercase tracking-wider">+ Add Technical Project</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Project Title</label>
                        <input type="text" name="project_title" placeholder="e.g. AI Career Portal / E-commerce App"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tech Stack Used</label>
                        <input type="text" name="project_tech_stack" placeholder="e.g. React, Node.js, Python, PostgreSQL"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Live Demo / App URL (optional)</label>
                        <input type="url" name="project_url" placeholder="https://myproject.com"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">GitHub Repo URL (optional)</label>
                        <input type="url" name="github_url" placeholder="https://github.com/username/repo"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Brief Description / Key Features</label>
                    <textarea name="project_description" rows="2" placeholder="Describe the problem solved and core functionalities..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <a href="?phase=2" class="text-xs text-gray-500">&larr; Back to Phase 2</a>
                    <div class="flex gap-2">
                        <a href="?phase=4" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl">Next Phase &rarr;</a>
                        <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow">Save &amp; Continue &rarr;</button>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- ─── PHASE 4: Skills, Certifications, Socials & Resume ─── -->
        <?php if ($activePhase === 4): ?>
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Phase 4: Skills, Certifications &amp; Resume Upload</h2>
                <p class="text-xs text-gray-500 mt-1">Final step! Add your top skills and upload your PDF resume for instant 1-click applications.</p>
            </div>

            <form action="/student/onboarding/phase4" method="POST" enctype="multipart/form-data" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="skills" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Technical Skills (Comma separated)
                    </label>
                    <input type="text" id="skills" name="skills" value="<?= e($profile['skills'] ?? '') ?>"
                           placeholder="e.g. Python, Java, React, SQL, AWS, Docker, Machine Learning, UI/UX"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    <p class="text-[11px] text-gray-400 mt-1">Recruiters use skill matching to find qualified candidates automatically.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="github_url" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">GitHub Profile Link</label>
                        <input type="url" id="github_url" name="github_url" value="<?= e($profile['github_url'] ?? '') ?>" placeholder="https://github.com/username"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label for="linkedin_url" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">LinkedIn Profile Link</label>
                        <input type="url" id="linkedin_url" name="linkedin_url" value="<?= e($profile['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/username"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <!-- Certification Block -->
                <div class="p-4 bg-emerald-50/40 rounded-2xl border border-emerald-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-3">
                        <span class="text-xs font-bold text-emerald-900 uppercase tracking-wider">Add Certification (Optional)</span>
                    </div>
                    <div>
                        <input type="text" name="cert_title" placeholder="Certificate Title (e.g. AWS Cloud Practitioner)"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <input type="text" name="cert_issuing_org" placeholder="Issuing Org (e.g. Amazon, Coursera)"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <input type="url" name="cert_url" placeholder="Credential Verification Link"
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <!-- Resume Upload Box -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Upload Resume (PDF / DOCX)</label>
                    <div class="p-6 border-2 border-dashed border-gray-300 rounded-2xl text-center bg-gray-50/50 hover:bg-gray-50 transition-colors">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl mb-2">
                            📄
                        </div>
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="text-xs text-gray-500">
                        <?php if (!empty($profile['resume_path'])): ?>
                            <p class="mt-2 text-xs font-bold text-emerald-700">✓ Current Resume Attached: <a href="<?= upload_url($profile['resume_path']) ?>" target="_blank" class="underline">View PDF</a></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">About You / Career Objective</label>
                    <textarea id="bio" name="bio" rows="3" placeholder="Tell recruiters about your career passions, favorite technologies, and what roles you are seeking..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none"><?= e($profile['bio'] ?? '') ?></textarea>
                </div>

                <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                    <a href="?phase=3" class="text-xs text-gray-500">&larr; Back to Phase 3</a>
                    <button type="submit"
                            class="px-10 py-3.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-black text-sm rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        Complete Profile &amp; Go to Dashboard &rarr;
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
