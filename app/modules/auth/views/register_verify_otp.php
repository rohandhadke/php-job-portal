<?php
$pageTitle = $pageTitle ?? 'Verify Email Address';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-12 px-4 bg-gradient-to-b from-gray-50 to-gray-100">
    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-600 via-purple-600 to-indigo-600 px-8 py-8 text-center text-white">
                <div class="w-16 h-16 mx-auto bg-white/20 rounded-2xl flex items-center justify-center mb-4 backdrop-blur-sm shadow-inner text-2xl">
                    ✉️
                </div>
                <h1 class="text-2xl font-black tracking-tight">Verify Your Email</h1>
                <p class="text-purple-100 text-xs mt-1 font-medium">
                    We sent a 6-digit code to your inbox
                </p>
            </div>

            <!-- Target Contact Info Banner -->
            <div class="p-4 bg-purple-50/60 border-b border-purple-100 text-xs text-gray-700 flex items-center justify-between">
                <div>
                    <span class="text-gray-500 block text-[11px]">Verification code sent to:</span>
                    <strong class="text-sm font-bold text-gray-900"><?= e($pending['email'] ?? '') ?></strong>
                </div>
                <a href="/register" class="text-purple-600 hover:text-purple-700 font-bold underline">Edit Email</a>
            </div>

            <!-- Form -->
            <form action="/register/verify-otp" method="POST" class="p-6 space-y-4">
                <?= csrf_field() ?>

                <!-- Email OTP Input -->
                <div>
                    <label for="email_otp" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 text-center">
                        Enter 6-Digit Email Code
                    </label>
                    <input type="text" id="email_otp" name="email_otp" required maxlength="6" autofocus
                           class="w-full text-center tracking-widest text-2xl font-mono px-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"
                           placeholder="000000">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full mt-2 py-3.5 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-bold text-sm rounded-xl hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Verify Email &amp; Create Account &rarr;
                </button>
            </form>

            <!-- Resend / Help -->
            <div class="px-6 pb-6 text-center border-t border-gray-100 pt-4 bg-gray-50/50">
                <p class="text-xs text-gray-600">
                    Didn't receive the email? Check spam or
                    <a href="/register/resend-otp" class="font-bold text-purple-600 hover:text-purple-700 underline">Resend Code</a>
                </p>
            </div>
        </div>

    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
