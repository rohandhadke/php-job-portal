<?php
$pageTitle = $pageTitle ?? 'Create Account';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-lg">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-500 to-purple-600 px-8 py-8 text-center">
                <div class="w-16 h-16 mx-auto bg-white/20 rounded-2xl flex items-center justify-center mb-4 backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">Create Your Account</h1>
                <p class="text-purple-100 text-sm mt-1">Join as a student, employer, college, or institute</p>
            </div>

            <!-- Form -->
            <form action="/register" method="POST" class="px-8 py-8 space-y-5" id="register-form">
                <?= csrf_field() ?>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" id="name" name="name" value="<?= old('name') ?>" required autofocus
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Your full name">
                </div>

                <!-- Email -->
                <div>
                    <label for="reg-email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" id="reg-email" name="email" value="<?= old('email') ?>" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="you@example.com">
                </div>

                <!-- Role Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">I am a...</label>
                    <div class="grid grid-cols-2 gap-3" id="role-selector">
                        <?php foreach ($roles as $role): ?>
                            <?php
                            $roleIcon = match($role['name']) {
                                'student'   => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222',
                                'employer'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                                'college'   => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
                                'institute' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                                default     => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                            };
                            $checked = old('role_id') == $role['id'] ? 'checked' : '';
                            ?>
                            <label class="role-card relative cursor-pointer">
                                <input type="radio" name="role_id" value="<?= $role['id'] ?>" <?= $checked ?> required class="sr-only peer">
                                <div class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-gray-200 peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300 transition-all">
                                    <svg class="w-6 h-6 text-gray-400 peer-checked:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $roleIcon ?>"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700"><?= ucfirst(e($role['name'])) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Conditional Fields (shown via JS based on role) -->
                <div id="student-fields" class="hidden space-y-4">
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1.5">Department</label>
                        <select id="department_id" name="department_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all bg-white">
                            <option value="">— Select Department —</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= old('department_id') == $dept['id'] ? 'selected' : '' ?>>
                                    <?= e($dept['name']) ?> (<?= e($dept['code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div id="employer-fields" class="hidden">
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1.5">Company Name</label>
                    <input type="text" id="company_name" name="company_name" value="<?= old('company_name') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Your company name">
                </div>

                <div id="college-fields" class="hidden">
                    <label for="college_name" class="block text-sm font-medium text-gray-700 mb-1.5">College Name</label>
                    <input type="text" id="college_name" name="college_name" value="<?= old('college_name') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Your college name">
                </div>

                <div id="institute-fields" class="hidden">
                    <label for="institute_name" class="block text-sm font-medium text-gray-700 mb-1.5">Institute Name</label>
                    <input type="text" id="institute_name" name="institute_name" value="<?= old('institute_name') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Your institute / coaching center name">
                </div>

                <!-- Password -->
                <div>
                    <label for="reg-password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="reg-password" name="password" required minlength="6"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Min. 6 characters">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="Repeat password">
                </div>

                <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Create Account
                </button>
            </form>

            <div class="px-8 pb-8 text-center">
                <p class="text-sm text-gray-500">
                    Already have an account?
                    <a href="/login" class="font-semibold text-primary-600 hover:text-primary-700">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</main>

<script>
// Show/hide role-specific fields based on selected role
document.querySelectorAll('input[name="role_id"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const roleMap = {};
        <?php foreach ($roles as $role): ?>
            roleMap['<?= $role['id'] ?>'] = '<?= $role['name'] ?>';
        <?php endforeach; ?>

        const roleName = roleMap[this.value];
        ['student', 'employer', 'college', 'institute'].forEach(r => {
            const el = document.getElementById(r + '-fields');
            if (el) el.classList.toggle('hidden', r !== roleName);
        });

        // Update card visuals
        document.querySelectorAll('.role-card > div').forEach(card => {
            card.classList.remove('border-primary-500', 'bg-primary-50');
            card.classList.add('border-gray-200');
        });
        this.closest('.role-card').querySelector('div').classList.add('border-primary-500', 'bg-primary-50');
        this.closest('.role-card').querySelector('div').classList.remove('border-gray-200');
    });

    // Trigger on page load for preserved old input
    if (radio.checked) radio.dispatchEvent(new Event('change'));
});
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
