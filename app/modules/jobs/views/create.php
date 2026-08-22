<?php
$pageTitle = $pageTitle ?? 'Post a Job';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php 
    if (Auth::isAdmin()) {
        include BASE_PATH . '/app/shared/layouts/sidebar_admin.php';
    } else {
        include BASE_PATH . '/app/shared/layouts/sidebar_employer.php';
    }
    ?>

    <main class="flex-1 p-6 lg:p-8 max-w-4xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Post a New Job</h1>
            <p class="text-sm text-gray-500 mt-1">Fill in details to reach qualified candidates across departments</p>
        </div>

        <?php if (empty($activePlan)): ?>
            <!-- No Active Plan: Show Plan Selection & Razorpay Purchase -->
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-amber-900">Active Job Listing Plan Required</h3>
                        <p class="text-sm text-amber-700 mt-1">You currently have no active job posting credits. Select a plan below to unlock job postings immediately.</p>
                    </div>
                </div>
            </div>

            <?php
            $plans = db()->fetchAll("SELECT * FROM job_listing_plans WHERE is_active = 1 ORDER BY price ASC");
            ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php foreach ($plans as $plan): ?>
                    <div class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col justify-between hover:shadow-lg transition-all relative overflow-hidden">
                        <?php if ($plan['is_featured']): ?>
                            <div class="absolute top-0 right-0 bg-gradient-to-l from-amber-500 to-amber-400 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">
                                FEATURED
                            </div>
                        <?php endif; ?>

                        <div>
                            <h4 class="text-lg font-bold text-gray-900"><?= e($plan['name']) ?></h4>
                            <div class="mt-2 flex items-baseline gap-1">
                                <span class="text-3xl font-extrabold text-gray-900">₹<?= number_format($plan['price'], 0) ?></span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?= $plan['max_job_posts'] ?> Job Posts included</p>
                            <div class="mt-4 pt-4 border-t border-gray-100 space-y-2 text-sm text-gray-600">
                                <p class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Post up to <?= $plan['max_job_posts'] ?> jobs
                                </p>
                                <p class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Target specific departments
                                </p>
                                <?php if ($plan['is_featured']): ?>
                                    <p class="flex items-center gap-2 font-medium text-amber-700">
                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Featured Badge on Listings
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <button onclick="buyPlan(<?= $plan['id'] ?>)" id="buy-btn-<?= $plan['id'] ?>"
                                class="mt-6 w-full py-2.5 px-4 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg text-sm transition-colors text-center">
                            Purchase Plan
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Razorpay Checkout Script -->
            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
            <script>
            async function buyPlan(planId) {
                const btn = document.getElementById('buy-btn-' + planId);
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Processing...';

                try {
                    const formData = new FormData();
                    formData.append('plan_id', planId);
                    formData.append('_csrf_token', '<?= csrf_token() ?>');

                    const response = await fetch('/payment/create-order', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    const data = await response.json();
                    if (!response.ok || data.error) {
                        alert(data.error || 'Could not initiate payment.');
                        btn.disabled = false;
                        btn.textContent = originalText;
                        return;
                    }

                    const options = {
                        "key": data.key,
                        "amount": data.amount,
                        "currency": data.currency,
                        "name": data.name,
                        "description": data.description,
                        "order_id": data.order_id,
                        "handler": async function (res) {
                            // Verify payment on backend
                            const verifyData = new FormData();
                            verifyData.append('razorpay_order_id', res.razorpay_order_id);
                            verifyData.append('razorpay_payment_id', res.razorpay_payment_id);
                            verifyData.append('razorpay_signature', res.razorpay_signature);
                            verifyData.append('_csrf_token', '<?= csrf_token() ?>');

                            const vRes = await fetch('/payment/verify', {
                                method: 'POST',
                                body: verifyData,
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            const vData = await vRes.json();
                            if (vRes.ok && vData.success) {
                                alert('Payment successful! Reloading page to post your job...');
                                window.location.reload();
                            } else {
                                alert(vData.error || 'Payment verification failed.');
                                btn.disabled = false;
                                btn.textContent = originalText;
                            }
                        },
                        "modal": {
                            "ondismiss": function() {
                                btn.disabled = false;
                                btn.textContent = originalText;
                            }
                        }
                    };

                    const rzp = new Razorpay(options);
                    rzp.open();

                } catch (e) {
                    alert('Error creating payment order.');
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            }
            </script>

        <?php else: ?>
            <!-- Active Plan Exists: Render Job Creation Form -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 bg-emerald-500 rounded-full animate-ping"></span>
                    <p class="text-sm font-medium text-emerald-900">
                        Active Plan: <span class="font-bold"><?= e($activePlan['plan_name']) ?></span> — 
                        <span class="font-bold text-emerald-700">
                            <?= is_numeric($activePlan['remaining_posts']) ? $activePlan['remaining_posts'] . ' post(s) remaining' : $activePlan['remaining_posts'] ?>
                        </span>
                    </p>
                </div>
            </div>

            <form action="/employer/jobs/store" method="POST" class="space-y-6">
                <?= csrf_field() ?>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                    <!-- Title & Company Name (Admin) -->
                    <div class="grid grid-cols-1 <?= Auth::isAdmin() ? 'md:grid-cols-2' : '' ?> gap-5">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Job Title *</label>
                            <input type="text" id="title" name="title" value="<?= old('title') ?>" required
                                   placeholder="e.g. Senior Full Stack Developer"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                        <?php if (Auth::isAdmin()): ?>
                        <div>
                            <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1.5">Company Name *</label>
                            <input type="text" id="company_name" name="company_name" value="<?= old('company_name') ?>" required
                                   placeholder="e.g. Google India, Tech Corp"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Type & Category & Location -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1.5">Job Type *</label>
                            <select id="job_type" name="job_type" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                                <?php foreach ($jobTypes as $type): ?>
                                    <option value="<?= $type ?>" <?= old('job_type') === $type ? 'selected' : '' ?>><?= ucfirst($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                            <select id="category_id" name="category_id"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none bg-white">
                                <option value="">— Select Category —</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location *</label>
                            <input type="text" id="location" name="location" value="<?= old('location') ?>" required
                                   placeholder="e.g. Remote, Bangalore, Pune"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                    </div>

                    <!-- External URL & Admin Features -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="external_apply_url" class="block text-sm font-medium text-gray-700 mb-1.5">External Apply URL (Optional)</label>
                            <input type="url" id="external_apply_url" name="external_apply_url" value="<?= old('external_apply_url') ?>"
                                   placeholder="e.g. https://company.com/careers/apply"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                            <p class="text-xs text-gray-400 mt-1">If set, applicants will be redirected to this link in a new tab instead of applying locally.</p>
                        </div>
                        <?php if (Auth::isAdmin()): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Feature Job Listing</label>
                            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-sm">
                                <input type="checkbox" name="is_featured" value="1" class="rounded text-primary-600 focus:ring-primary-500">
                                <span class="text-gray-700 font-medium">Pin this job to the top (Featured)</span>
                            </label>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Salary & Deadline -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="salary_range" class="block text-sm font-medium text-gray-700 mb-1.5">Salary Display</label>
                            <input type="text" id="salary_range" name="salary_range" value="<?= old('salary_range') ?>"
                                   placeholder="e.g. ₹6-10 LPA, Competitive"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                        <div>
                            <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-1.5">Min Salary (Annual ₹)</label>
                            <input type="number" id="salary_min" name="salary_min" value="<?= old('salary_min') ?>" placeholder="600000"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700 mb-1.5">Application Deadline</label>
                            <input type="date" id="deadline" name="deadline" value="<?= old('deadline') ?>"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                    </div>

                    <!-- Target Departments -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700">Target Departments (Select all that apply)</label>
                            <label class="flex items-center gap-1.5 text-xs font-semibold text-primary-600 hover:text-primary-700 cursor-pointer">
                                <input type="checkbox" id="select-all-departments" class="rounded text-primary-600 focus:ring-primary-500 w-3.5 h-3.5">
                                Select All
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">Students in these departments will receive instant notifications when this job is published.</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <?php foreach ($departments as $dept): ?>
                                <label class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-sm">
                                    <input type="checkbox" name="department_ids[]" value="<?= $dept['id'] ?>" class="dept-checkbox rounded text-primary-600 focus:ring-primary-500">
                                    <span class="text-gray-700 font-medium"><?= e($dept['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Job Description *</label>
                        <textarea id="description" name="description" rows="6" required
                                  placeholder="Describe responsibilities, day-to-day work, role expectations..."
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= old('description') ?></textarea>
                    </div>

                    <!-- Requirements -->
                    <div>
                        <label for="requirements" class="block text-sm font-medium text-gray-700 mb-1.5">Requirements & Qualifications</label>
                        <textarea id="requirements" name="requirements" rows="4"
                                  placeholder="Key skills, degree requirements, tech stack required..."
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= old('requirements') ?></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="/employer/jobs" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md">
                        Publish Job
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all-departments');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function(e) {
            const isChecked = e.target.checked;
            document.querySelectorAll('.dept-checkbox').forEach(cb => {
                cb.checked = isChecked;
            });
        });
    }
});
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
