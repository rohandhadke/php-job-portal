<?php
$pageTitle = $pageTitle ?? 'Candidate Talent Discovery';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 bg-gray-50/70 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Top Bar -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-purple-900 via-slate-900 to-indigo-950 text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-purple-800/40">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30 text-xs font-semibold uppercase tracking-wider mb-2">
                    <span>⚡</span> Recruiter Talent Discovery
                </div>
                <h1 class="text-2xl sm:text-3xl font-black">Search &amp; Source Verified Candidates</h1>
                <p class="text-slate-300 text-xs sm:text-sm mt-1">
                    Directly browse students from top AICTE institutes, filter by technical skills, and send 1-click job invitations.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="/employer/jobs/create" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition-all">
                    + Post New Job
                </a>
            </div>
        </div>

        <!-- Filter Search Bar -->
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <form action="/employer/candidates" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Keyword -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Search Keywords</label>
                    <input type="text" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Name, skills (e.g. React)..."
                           class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 outline-none">
                </div>

                <!-- Stream -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Technical Stream</label>
                    <select name="department_id" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                        <option value="">All Streams</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>" <?= ($filters['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                                <?= e($dept['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- College -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">College / Institute</label>
                    <input type="text" name="college_name" value="<?= e($filters['college_name'] ?? '') ?>" placeholder="e.g. IIT, COEP, BITS..."
                           class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 outline-none">
                </div>

                <!-- Min CGPA -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Min. CGPA / Score</label>
                    <select name="min_cgpa" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                        <option value="">Any Score</option>
                        <option value="6.0" <?= ($filters['min_cgpa'] ?? '') == '6.0' ? 'selected' : '' ?>>6.0+ CGPA</option>
                        <option value="7.0" <?= ($filters['min_cgpa'] ?? '') == '7.0' ? 'selected' : '' ?>>7.0+ CGPA</option>
                        <option value="8.0" <?= ($filters['min_cgpa'] ?? '') == '8.0' ? 'selected' : '' ?>>8.0+ CGPA</option>
                        <option value="9.0" <?= ($filters['min_cgpa'] ?? '') == '9.0' ? 'selected' : '' ?>>9.0+ CGPA</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                        <option value="newest" <?= ($currentSort === 'newest') ? 'selected' : '' ?>>Recently Joined</option>
                        <option value="oldest" <?= ($currentSort === 'oldest') ? 'selected' : '' ?>>Oldest First</option>
                        <option value="cgpa_desc" <?= ($currentSort === 'cgpa_desc') ? 'selected' : '' ?>>Highest CGPA / Score</option>
                        <option value="batch_desc" <?= ($currentSort === 'batch_desc') ? 'selected' : '' ?>>Graduation Year</option>
                        <option value="name_asc" <?= ($currentSort === 'name_asc') ? 'selected' : '' ?>>Name (A - Z)</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="sm:col-span-2 lg:col-span-6 flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                    <a href="/employer/candidates" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition-all">
                        Reset Filters
                    </a>
                    <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow transition-all">
                        Apply Filters &amp; Sort &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Candidate Cards Grid -->
        <?php if (empty($candidates)): ?>
            <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center shadow-sm">
                <p class="text-gray-400 text-base">No candidates matched your search criteria. Try broadening your filters.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($candidates as $cand): ?>
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm hover:shadow-lg hover:border-purple-300 transition-all flex flex-col justify-between">
                    <div>
                        <!-- Header -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary-500 to-purple-600 text-white font-bold text-base flex items-center justify-center shrink-0 shadow-sm">
                                    <?= strtoupper(substr($cand['name'] ?? 'C', 0, 1)) ?>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-gray-900 truncate"><?= e($cand['name']) ?></h3>
                                    <?php if (!empty($cand['college_name'])): ?>
                                        <p class="text-[11px] text-gray-500 truncate">🏛️ <?= e($cand['college_name']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Verified Badge -->
                            <?php if (!empty($cand['is_email_verified'])): ?>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-md shrink-0">
                                    ✓ Verified
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Headline -->
                        <?php if (!empty($cand['headline'])): ?>
                            <p class="text-xs text-gray-700 font-medium line-clamp-2 mb-3">
                                <?= e($cand['headline']) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Quick Badges (Stream, CGPA, Grad Year) -->
                        <div class="flex flex-wrap gap-1.5 mb-3 text-[11px]">
                            <?php if (!empty($cand['department_name'])): ?>
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded-md font-medium"><?= e($cand['department_name']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($cand['cgpa'])): ?>
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-md font-bold">CGPA: <?= e($cand['cgpa']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($cand['graduation_year'])): ?>
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded-md font-medium">Batch <?= e($cand['graduation_year']) ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Skills Chips -->
                        <?php if (!empty($cand['skills'])): ?>
                        <div class="flex flex-wrap gap-1 mb-4">
                            <?php 
                            $skillsList = array_slice(array_map('trim', explode(',', $cand['skills'])), 0, 4);
                            foreach ($skillsList as $sk): 
                                if (!empty($sk)):
                            ?>
                                <span class="px-2 py-0.5 text-[10px] bg-purple-50 text-purple-700 rounded font-medium"><?= e($sk) ?></span>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                        <?php endif; ?>
                        <!-- Technical Links & Resume -->
                        <div class="flex items-center gap-2 mb-3 text-[11px] flex-wrap">
                            <?php if (!empty($cand['github_url'])): ?>
                                <a href="<?= e($cand['github_url']) ?>" target="_blank" class="px-2 py-0.5 bg-gray-900 text-white rounded font-medium hover:bg-black">
                                    GitHub ↗
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($cand['linkedin_url'])): ?>
                                <a href="<?= e($cand['linkedin_url']) ?>" target="_blank" class="px-2 py-0.5 bg-blue-600 text-white rounded font-medium hover:bg-blue-700">
                                    LinkedIn ↗
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($cand['resume_path'])): ?>
                                <a href="<?= upload_url($cand['resume_path']) ?>" target="_blank" class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded font-semibold hover:bg-emerald-100">
                                    📄 Resume ↗
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <a href="/profile/<?= $cand['id'] ?>" target="_blank" class="text-xs font-bold text-purple-600 hover:text-purple-700 flex items-center gap-1">
                            Review Portfolio &rarr;
                        </a>

                        <?php if (!empty($activeJobs)): ?>
                        <button type="button" onclick="openInviteModal(<?= $cand['id'] ?>, '<?= e(addslashes($cand['name'])) ?>')"
                                class="px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-xs rounded-lg transition-colors flex items-center gap-1">
                            <span>⚡</span> Invite to Job
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
            <div class="mt-8 flex items-center justify-center gap-2">
                <?php if ($pagination['current_page'] > 1): ?>
                    <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1])) ?>"
                       class="px-4 py-2 text-xs border border-gray-300 rounded-lg hover:bg-gray-50">← Previous</a>
                <?php endif; ?>
                <span class="px-4 py-2 text-xs font-bold bg-purple-600 text-white rounded-lg"><?= $pagination['current_page'] ?></span>
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                    <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1])) ?>"
                       class="px-4 py-2 text-xs border border-gray-300 rounded-lg hover:bg-gray-50">Next →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</main>

<!-- ─── Invite Candidate Modal ─── -->
<div id="invite-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-900">Invite <span id="modal-candidate-name">Candidate</span></h3>
            <button onclick="closeInviteModal()" class="text-gray-400 hover:text-gray-600 font-bold">✕</button>
        </div>

        <form id="invite-form" action="" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Select Open Job</label>
                <select name="job_id" required class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                    <?php foreach ($activeJobs as $job): ?>
                        <option value="<?= $job['id'] ?>"><?= e($job['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Personal Invitation Note</label>
                <textarea name="message" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 outline-none">We reviewed your technical background and would love for you to apply to our open opening!</textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeInviteModal()" class="px-4 py-2 text-xs text-gray-600 hover:bg-gray-100 rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow">Send Job Invite &rarr;</button>
            </div>
        </form>
    </div>
</div>

<script>
function openInviteModal(candidateId, candidateName) {
    document.getElementById('modal-candidate-name').innerText = candidateName;
    document.getElementById('invite-form').action = '/employer/candidates/' + candidateId + '/invite';
    document.getElementById('invite-modal').classList.remove('hidden');
}
function closeInviteModal() {
    document.getElementById('invite-modal').classList.add('hidden');
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
