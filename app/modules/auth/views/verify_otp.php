<?php
$pageTitle = $pageTitle ?? 'Security & Verification';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 bg-gray-50/70 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto space-y-8">

        <!-- Header -->
        <div class="text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Two-Factor &amp; Profile Trust
            </div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Security &amp; OTP Verification</h1>
            <p class="text-sm text-gray-500 mt-2 max-w-lg mx-auto">
                Verified candidates receive priority placement visibility, verified badges on applications, and direct recruiter outreach.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- ─── 1. Email Verification Card ─── -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xl">
                            ✉️
                        </div>
                        <?php if (!empty($user['is_email_verified'])): ?>
                            <span class="px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full text-xs font-bold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Email Verified
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-xs font-bold">
                                Pending Verification
                            </span>
                        <?php endif; ?>
                    </div>

                    <h2 class="text-base font-bold text-gray-900">Email Verification</h2>
                    <p class="text-xs text-gray-500 mt-1">Official communications, job alerts, and interview invites.</p>

                    <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <span class="text-xs text-gray-400 block font-medium">Registered Email:</span>
                        <span class="text-sm font-semibold text-gray-800 break-all"><?= e($user['email']) ?></span>
                    </div>

                    <?php if (empty($user['is_email_verified'])): ?>
                        <div id="email-otp-box" class="mt-5 space-y-3">
                            <button type="button" onclick="sendOtp('email', '<?= e($user['email']) ?>')" id="btn-send-email-otp"
                                    class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                                Send 6-Digit Email OTP
                            </button>

                            <div id="email-verify-form" class="hidden space-y-3 pt-3 border-t border-gray-100">
                                <label class="block text-xs font-semibold text-gray-700">Enter 6-Digit Code:</label>
                                <div class="flex gap-2">
                                    <input type="text" id="email_otp_input" maxlength="6" placeholder="123456"
                                           class="flex-1 px-4 py-2 border border-gray-300 rounded-xl text-center text-base tracking-widest font-mono font-bold focus:ring-2 focus:ring-blue-500 outline-none">
                                    <button type="button" onclick="checkOtp('email', '<?= e($user['email']) ?>', document.getElementById('email_otp_input').value)"
                                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                                        Verify
                                    </button>
                                </div>
                                <div id="email-dev-hint" class="text-xs text-blue-600 bg-blue-50 p-2 rounded-lg font-mono"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="mt-6 p-3 bg-emerald-50/60 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                            <span class="text-base">🛡️</span>
                            <span>Your email is securely verified.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ─── 2. Mobile Phone Verification Card ─── -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xl">
                            📱
                        </div>
                        <?php if (!empty($user['is_phone_verified'])): ?>
                            <span class="px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full text-xs font-bold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Phone Verified
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-xs font-bold">
                                Pending Verification
                            </span>
                        <?php endif; ?>
                    </div>

                    <h2 class="text-base font-bold text-gray-900">Mobile SMS Verification</h2>
                    <p class="text-xs text-gray-500 mt-1">Instant interview SMS notifications and direct recruiter contact.</p>

                    <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <label class="text-xs text-gray-400 block font-medium mb-1">Mobile Phone Number:</label>
                        <?php if (!empty($user['is_phone_verified'])): ?>
                            <span class="text-sm font-semibold text-gray-800"><?= e($user['phone']) ?></span>
                        <?php else: ?>
                            <input type="tel" id="phone_number_input" value="<?= e($user['phone'] ?? '') ?>" placeholder="e.g. +91 9876543210"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                        <?php endif; ?>
                    </div>

                    <?php if (empty($user['is_phone_verified'])): ?>
                        <div id="phone-otp-box" class="mt-5 space-y-3">
                            <button type="button" onclick="sendOtp('phone', document.getElementById('phone_number_input').value)" id="btn-send-phone-otp"
                                    class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                                Send 6-Digit Mobile OTP
                            </button>

                            <div id="phone-verify-form" class="hidden space-y-3 pt-3 border-t border-gray-100">
                                <label class="block text-xs font-semibold text-gray-700">Enter Mobile Code:</label>
                                <div class="flex gap-2">
                                    <input type="text" id="phone_otp_input" maxlength="6" placeholder="123456"
                                           class="flex-1 px-4 py-2 border border-gray-300 rounded-xl text-center text-base tracking-widest font-mono font-bold focus:ring-2 focus:ring-purple-500 outline-none">
                                    <button type="button" onclick="checkOtp('phone', document.getElementById('phone_number_input').value, document.getElementById('phone_otp_input').value)"
                                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                                        Verify
                                    </button>
                                </div>
                                <div id="phone-dev-hint" class="text-xs text-purple-600 bg-purple-50 p-2 rounded-lg font-mono"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="mt-6 p-3 bg-emerald-50/60 rounded-xl text-xs text-emerald-800 flex items-center gap-2">
                            <span class="text-base">🛡️</span>
                            <span>Your mobile number is securely verified.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Back to Dashboard -->
        <div class="text-center pt-4">
            <a href="<?= Auth::dashboardUrl() ?>" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl shadow-sm transition-all">
                &larr; Return to Dashboard
            </a>
        </div>

    </div>
</main>

<script>
function sendOtp(type, target) {
    if (!target || target.trim() === '') {
        alert('Please provide a valid target (email or phone).');
        return;
    }

    const btn = document.getElementById('btn-send-' + type + '-otp');
    btn.disabled = true;
    btn.innerText = 'Sending Code...';

    const formData = new FormData();
    formData.append('_csrf_token', '<?= csrf_token() ?>');
    formData.append('type', type);
    formData.append('target', target);

    fetch('/verify-otp/send', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerText = 'Resend Code';
        if (data.success) {
            const formBox = document.getElementById(type + '-verify-form');
            if (formBox) formBox.classList.remove('hidden');
            const hintBox = document.getElementById(type + '-dev-hint');
            if (hintBox && data.dev_otp) {
                hintBox.innerHTML = '⚡ <strong>Test Mode Code:</strong> ' + data.dev_otp;
            }
            alert(data.message);
        } else {
            alert(data.message || 'Failed to send OTP.');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerText = 'Send Code';
        alert('Error connecting to verification server.');
    });
}

function checkOtp(type, target, code) {
    if (!code || code.trim().length !== 6) {
        alert('Please enter a valid 6-digit code.');
        return;
    }

    const formData = new FormData();
    formData.append('_csrf_token', '<?= csrf_token() ?>');
    formData.append('type', type);
    formData.append('target', target);
    formData.append('otp_code', code);

    fetch('/verify-otp/check', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Verification code failed.');
        }
    })
    .catch(err => {
        alert('Error validating code.');
    });
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
