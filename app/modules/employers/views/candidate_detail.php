<?php
$pageTitle = $pageTitle ?? 'Candidate Profile';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 bg-gray-50/70 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Top Breadcrumb -->
        <div class="flex items-center justify-between">
            <a href="/employer/candidates" class="inline-flex items-center gap-1 text-xs font-bold text-gray-500 hover:text-gray-900 transition-colors">
                &larr; Back to Candidate Talent Search
            </a>
            <div class="flex items-center gap-2">
                <?php if (!empty($candidate['resume_path'])): ?>
                    <a href="<?= upload_url($candidate['resume_path']) ?>" target="_blank"
                       class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download PDF Resume
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Candidate Hero Card -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-600 to-purple-600 text-white font-black text-2xl flex items-center justify-center shadow-md shrink-0">
                        <?= strtoupper(substr($candidate['name'] ?? 'C', 0, 1)) ?>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-2xl font-black text-gray-900"><?= e($candidate['name']) ?></h1>
                            <?php if (!empty($candidate['is_email_verified'])): ?>
                                <span class="px-2.5 py-0.5 text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                                    ✓ Email Verified
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($candidate['is_phone_verified'])): ?>
                                <span class="px-2.5 py-0.5 text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 rounded-full">
                                    📱 Phone Verified
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($candidate['headline'])): ?>
                            <p class="text-sm font-semibold text-gray-700"><?= e($candidate['headline']) ?></p>
                        <?php endif; ?>

                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500 pt-1 font-medium">
                            <?php if (!empty($candidate['college_name'])): ?>
                                <span>🏛️ <?= e($candidate['college_name']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($candidate['department_name'])): ?>
                                <span>📚 <?= e($candidate['department_name']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($candidate['location'])): ?>
                                <span>📍 <?= e($candidate['location']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($candidate['graduation_year'])): ?>
                                <span>🎓 Class of <?= e($candidate['graduation_year']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Contact & Social Badges -->
                <div class="flex flex-wrap md:flex-col gap-2 shrink-0 text-xs">
                    <?php if (!empty($candidate['email'])): ?>
                        <span class="p-2 bg-gray-50 rounded-xl text-gray-700 border border-gray-100 flex items-center gap-2">
                            <span>✉️</span> <?= e($candidate['email']) ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($candidate['phone'])): ?>
                        <span class="p-2 bg-gray-50 rounded-xl text-gray-700 border border-gray-100 flex items-center gap-2">
                            <span>📞</span> <?= e($candidate['phone']) ?>
                        </span>
                    <?php endif; ?>
                    <div class="flex items-center gap-2 pt-1">
                        <?php if (!empty($candidate['github_url'])): ?>
                            <a href="<?= e($candidate['github_url']) ?>" target="_blank" class="px-3 py-1.5 bg-gray-900 text-white rounded-lg hover:bg-black font-semibold">GitHub ↗</a>
                        <?php endif; ?>
                        <?php if (!empty($candidate['linkedin_url'])): ?>
                            <a href="<?= e($candidate['linkedin_url']) ?>" target="_blank" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">LinkedIn ↗</a>
                        <?php endif; ?>
                        <?php if (!empty($candidate['portfolio_url'])): ?>
                            <a href="<?= e($candidate['portfolio_url']) ?>" target="_blank" class="px-3 py-1.5 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold">Portfolio ↗</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Skills List -->
            <?php if (!empty($candidate['skills'])): ?>
            <div class="mt-6 pt-5 border-t border-gray-100">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">Technical Skills &amp; Competencies</span>
                <div class="flex flex-wrap gap-1.5">
                    <?php foreach (array_map('trim', explode(',', $candidate['skills'])) as $sk): ?>
                        <?php if (!empty($sk)): ?>
                            <span class="px-3 py-1 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-xs font-semibold">
                                <?= e($sk) ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left: Timeline Details (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. Education History -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>🎓</span> Education &amp; Academic Qualifications
                    </h2>
                    <?php if (empty($educations)): ?>
                        <p class="text-xs text-gray-400">No education records provided yet.</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($educations as $edu): ?>
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-900"><?= e($edu['degree']) ?> in <?= e($edu['field_of_study']) ?></h3>
                                        <p class="text-xs text-gray-600 mt-0.5">🏛️ <?= e($edu['institution_name']) ?></p>
                                    </div>
                                    <?php if (!empty($edu['grade_or_cgpa'])): ?>
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold text-xs rounded-lg">
                                            Score: <?= e($edu['grade_or_cgpa']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-2">📅 <?= e($edu['start_year'] ?? '') ?> - <?= e($edu['end_year'] ?? 'Present') ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Projects -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>💻</span> Technical Projects &amp; Prototypes
                    </h2>
                    <?php if (empty($projects)): ?>
                        <p class="text-xs text-gray-400">No project records added.</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($projects as $proj): ?>
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-2">
                                <div class="flex items-start justify-between">
                                    <h3 class="text-sm font-bold text-gray-900"><?= e($proj['title']) ?></h3>
                                    <?php if (!empty($proj['tech_stack'])): ?>
                                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 font-semibold text-[11px] rounded-md">
                                            <?= e($proj['tech_stack']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($proj['description'])): ?>
                                    <p class="text-xs text-gray-600"><?= e($proj['description']) ?></p>
                                <?php endif; ?>
                                <div class="flex items-center gap-3 text-xs pt-1">
                                    <?php if (!empty($proj['project_url'])): ?>
                                        <a href="<?= e($proj['project_url']) ?>" target="_blank" class="text-primary-600 font-bold hover:underline">Live Demo ↗</a>
                                    <?php endif; ?>
                                    <?php if (!empty($proj['github_url'])): ?>
                                        <a href="<?= e($proj['github_url']) ?>" target="_blank" class="text-gray-700 font-bold hover:underline">Source Code ↗</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 3. Work Experience -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>💼</span> Work Experience &amp; Internships
                    </h2>
                    <?php if (empty($experiences)): ?>
                        <p class="text-xs text-gray-400">No past experience listed.</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($experiences as $exp): ?>
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-1.5">
                                <div class="flex items-start justify-between">
                                    <h3 class="text-sm font-bold text-gray-900"><?= e($exp['job_title']) ?></h3>
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 text-[11px] font-bold rounded-md"><?= e($exp['employment_type']) ?></span>
                                </div>
                                <p class="text-xs font-semibold text-gray-700">🏢 <?= e($exp['company_name']) ?> <?= !empty($exp['location']) ? '&bull; ' . e($exp['location']) : '' ?></p>
                                <?php if (!empty($exp['description'])): ?>
                                    <p class="text-xs text-gray-600 mt-1"><?= e($exp['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Right: Action & Invitation Sidebar (1 Col) -->
            <div class="space-y-6">

                <!-- Fast Job Invitation Card -->
                <?php if (!empty($activeJobs)): ?>
                <div class="bg-gradient-to-br from-purple-900 to-indigo-950 text-white rounded-3xl p-6 shadow-xl border border-purple-800 space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">⚡</span>
                        <h3 class="text-base font-black">Invite Candidate to Apply</h3>
                    </div>
                    <p class="text-xs text-purple-200">
                        Send a direct invitation to <?= e($candidate['name']) ?> with a custom note.
                    </p>

                    <form action="/employer/candidates/<?= $candidate['id'] ?>/invite" method="POST" class="space-y-3">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-purple-300 mb-1">Select Active Job Opening</label>
                            <select name="job_id" required class="w-full px-3 py-2 bg-white text-gray-900 rounded-xl text-xs font-medium focus:ring-2 focus:ring-purple-400 outline-none">
                                <?php foreach ($activeJobs as $job): ?>
                                    <option value="<?= $job['id'] ?>"><?= e($job['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-purple-300 mb-1">Invitation Message</label>
                            <textarea name="message" rows="3" class="w-full px-3 py-2 bg-white text-gray-900 rounded-xl text-xs focus:ring-2 focus:ring-purple-400 outline-none">Hi <?= e($candidate['name']) ?>, we came across your profile and would love to invite you to apply for our open technical role!</textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-500 hover:from-primary-600 hover:to-purple-600 text-white font-bold text-xs rounded-xl shadow-lg transition-all">
                            Send Direct Job Invite &rarr;
                        </button>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Certifications Card -->
                <?php if (!empty($certifications)): ?>
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center gap-1.5">
                        <span>📜</span> Verified Certifications
                    </h3>
                    <div class="space-y-2">
                        <?php foreach ($certifications as $cert): ?>
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <h4 class="text-xs font-bold text-gray-900"><?= e($cert['title']) ?></h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">By <?= e($cert['issuing_org']) ?></p>
                            <?php if (!empty($cert['credential_url'])): ?>
                                <a href="<?= e($cert['credential_url']) ?>" target="_blank" class="text-[11px] text-primary-600 font-semibold hover:underline mt-1 block">Verify Credential ↗</a>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>

        </div>

    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
