<?php
/**
 * AuthController — Login, Register, Logout, Dashboard Redirect
 */
class AuthController
{
    /**
     * Show the student/candidate login form.
     */
    public function loginForm(): void
    {
        view('auth/login', ['pageTitle' => 'Student Login']);
    }

    /**
     * Handle student/candidate login POST.
     */
    public function login(): void
    {
        $v = new Validator($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/login');
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = "login_student_{$ip}";

        if (Auth::isThrottled($throttleKey, 5, 300)) {
            flash('error', 'Too many failed login attempts. Please wait 5 minutes before trying again.');
            redirect('/login');
        }

        $failReason = null;
        if (!Auth::attemptForRole($_POST['email'], $_POST['password'], 'student', $failReason)) {
            Auth::hitThrottle($throttleKey);
            preserve_input();

            if ($failReason === 'unauthorized_role') {
                // Check if user is admin or college to guide them to the proper portal
                $user = db()->fetch("SELECT r.name as role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?", [strtolower(trim($_POST['email']))]);
                if ($user && $user['role_name'] === 'admin') {
                    flash('error', 'This portal is for students only. Please use the secure <a href="/admin/login" class="underline font-bold">Admin Login Gateway</a>.');
                } elseif ($user && $user['role_name'] === 'college') {
                    flash('error', 'This portal is for students only. Please use the <a href="/college/login" class="underline font-bold">College Placement Portal</a>.');
                } elseif ($user && $user['role_name'] === 'employer') {
                    flash('error', 'This portal is for students only. Please use the <a href="/employer/login" class="underline font-bold">Recruiter Portal</a>.');
                } else {
                    flash('error', 'Access restricted to student accounts.');
                }
            } elseif ($failReason === 'inactive') {
                flash('error', 'Your account is currently inactive. Please contact support.');
            } else {
                flash('error', 'Invalid email or password.');
            }

            redirect('/login');
        }

        Auth::clearThrottle($throttleKey);
        clear_old_input();
        flash('success', 'Welcome back, ' . $_SESSION['user_name'] . '!');
        redirect(Middleware::intendedUrl('/student/dashboard'));
    }

    /**
     * Show the secure Admin Login gateway.
     */
    public function adminLoginForm(): void
    {
        view('auth/admin_login', ['pageTitle' => 'Admin Security Gateway']);
    }

    /**
     * Handle Admin login POST with strict security.
     */
    public function adminLogin(): void
    {
        $v = new Validator($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/admin/login');
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = "login_admin_{$ip}";

        if (Auth::isThrottled($throttleKey, 5, 300)) {
            flash('error', 'Security alert: Too many failed login attempts on admin gateway. Access temporarily blocked.');
            redirect('/admin/login');
        }

        $failReason = null;
        if (!Auth::attemptForRole($_POST['email'], $_POST['password'], 'admin', $failReason)) {
            Auth::hitThrottle($throttleKey);
            preserve_input();

            if ($failReason === 'unauthorized_role') {
                flash('error', 'Unauthorized Access: You do not have administrator privileges.');
            } elseif ($failReason === 'inactive') {
                flash('error', 'Administrator account is suspended. Contact system administrator.');
            } else {
                flash('error', 'Invalid administrator credentials.');
            }

            redirect('/admin/login');
        }

        Auth::clearThrottle($throttleKey);
        clear_old_input();
        flash('success', 'Administrator authentication verified. Welcome, ' . $_SESSION['user_name'] . '!');
        redirect(Middleware::intendedUrl('/admin/dashboard'));
    }

    /**
     * Show College Placement Cell login form.
     */
    public function collegeLoginForm(): void
    {
        view('auth/college_login', ['pageTitle' => 'College Placement Portal']);
    }

    /**
     * Handle College login POST.
     */
    public function collegeLogin(): void
    {
        $v = new Validator($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/college/login');
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = "login_college_{$ip}";

        if (Auth::isThrottled($throttleKey, 5, 300)) {
            flash('error', 'Too many failed login attempts. Please wait 5 minutes before trying again.');
            redirect('/college/login');
        }

        $failReason = null;
        if (!Auth::attemptForRole($_POST['email'], $_POST['password'], 'college', $failReason)) {
            Auth::hitThrottle($throttleKey);
            preserve_input();

            if ($failReason === 'unauthorized_role') {
                flash('error', 'Access restricted to verified College Placement Officer accounts.');
            } elseif ($failReason === 'inactive') {
                flash('error', 'College account is pending verification or deactivated.');
            } else {
                flash('error', 'Invalid college credentials.');
            }

            redirect('/college/login');
        }

        Auth::clearThrottle($throttleKey);
        clear_old_input();
        flash('success', 'Welcome, ' . $_SESSION['user_name'] . '!');
        redirect(Middleware::intendedUrl('/college/dashboard'));
    }

    /**
     * Show Employer login form.
     */
    public function employerLoginForm(): void
    {
        view('auth/employer_login', ['pageTitle' => 'Recruiter & Employer Login']);
    }

    /**
     * Handle Employer login POST.
     */
    public function employerLogin(): void
    {
        $v = new Validator($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/employer/login');
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = "login_employer_{$ip}";

        if (Auth::isThrottled($throttleKey, 5, 300)) {
            flash('error', 'Too many failed login attempts. Please wait 5 minutes before trying again.');
            redirect('/employer/login');
        }

        $failReason = null;
        if (!Auth::attemptForRole($_POST['email'], $_POST['password'], 'employer', $failReason)) {
            Auth::hitThrottle($throttleKey);
            preserve_input();

            if ($failReason === 'unauthorized_role') {
                flash('error', 'Access restricted to registered Employer/Recruiter accounts.');
            } elseif ($failReason === 'inactive') {
                flash('error', 'Employer account is inactive or pending approval.');
            } else {
                flash('error', 'Invalid recruiter credentials.');
            }

            redirect('/employer/login');
        }

        Auth::clearThrottle($throttleKey);
        clear_old_input();
        flash('success', 'Welcome back, ' . $_SESSION['user_name'] . '!');
        redirect(Middleware::intendedUrl('/employer/dashboard'));
    }

    /**
     * Show the company / employer registration form.
     */
    public function employerRegisterForm(): void
    {
        view('auth/employer_register', [
            'pageTitle' => 'Register Your Company — Recruiter Hub',
        ]);
    }

    /**
     * Handle company / employer registration POST.
     */
    public function employerRegister(): void
    {
        $v = new Validator($_POST, [
            'name'         => 'required|min:2|max:100',
            'company_name' => 'required|min:2|max:200',
            'email'        => 'required|email|unique:users,email',
            'phone'        => 'required|min:10|max:15',
            'headquarters' => 'required|min:2',
            'password'     => 'required|min:6|confirmed',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/employer/register');
        }

        $db = db();
        $employerRole = $db->fetch("SELECT * FROM roles WHERE name = 'employer' LIMIT 1");
        if (!$employerRole) {
            flash('error', 'Registration system error: employer role not found.');
            redirect('/employer/register');
        }

        $db->beginTransaction();
        try {
            $userId = $db->insert('users', [
                'name'              => trim($_POST['name']),
                'email'             => strtolower(trim($_POST['email'])),
                'phone'             => trim($_POST['phone']),
                'password_hash'     => Auth::hashPassword($_POST['password']),
                'role_id'           => (int) $employerRole['id'],
                'status'            => 'active',
                'is_email_verified' => 1,
            ]);

            $db->insert('employer_profiles', [
                'user_id'              => $userId,
                'company_name'         => trim($_POST['company_name']),
                'industry'             => trim($_POST['industry'] ?? ''),
                'website'              => trim($_POST['website'] ?? ''),
                'headquarters'         => trim($_POST['headquarters'] ?? ''),
                'employee_count'       => trim($_POST['employee_count'] ?? ''),
                'hiring_contact_phone' => trim($_POST['phone']),
            ]);

            // Allocate starter job posts
            $freePlan = $db->fetch("SELECT * FROM job_listing_plans WHERE price = 0 OR is_featured = 0 ORDER BY id ASC LIMIT 1");
            if ($freePlan) {
                $db->insert('purchased_plans', [
                    'employer_id'     => $userId,
                    'plan_id'         => $freePlan['id'],
                    'remaining_posts' => $freePlan['max_job_posts'] ?? 5,
                    'status'          => 'active',
                ]);
            }

            $db->commit();

            $user = $db->fetch("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?", [$userId]);
            Auth::loginUser($user);
            clear_old_input();

            flash('success', 'Company account created successfully! Welcome to your recruiter dashboard, ' . $user['name'] . '.');
            redirect('/employer/dashboard');

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Employer registration error: " . $e->getMessage());
            flash('error', 'Failed to register company account. Please try again.');
            redirect('/employer/register');
        }
    }

    /**
     * Show the candidate/student registration form.
     */
    public function registerForm(): void
    {
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name");
        $colleges    = db()->fetchAll("SELECT * FROM colleges ORDER BY name ASC");

        view('auth/register', [
            'pageTitle'   => 'Candidate Sign Up',
            'departments' => $departments,
            'colleges'    => $colleges,
        ]);
    }

    /**
     * Handle candidate/student registration POST — initiates OTP verification.
     */
    public function register(): void
    {
        $rules = [
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email|unique:users,email',
            'phone'                 => 'required|min:10|max:15',
            'college_name'          => 'required|min:2',
            'department_id'         => 'required',
            'password'              => 'required|min:6|confirmed',
        ];

        $v = new Validator($_POST, $rules);
        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/register');
        }

        // Generate 6-digit Email OTP
        $emailOtp = (string) mt_rand(100000, 999999);

        // Store pending registration in session
        $_SESSION['_pending_reg'] = [
            'name'          => trim($_POST['name']),
            'email'         => strtolower(trim($_POST['email'])),
            'phone'         => trim($_POST['phone'] ?? ''),
            'college_name'  => trim($_POST['college_name']),
            'department_id' => (int) $_POST['department_id'],
            'password_hash' => Auth::hashPassword($_POST['password']),
            'email_otp'     => $emailOtp,
            'expires_at'    => time() + 900, // 15 mins
        ];

        // Send Email OTP via SMTP / Mailer
        Mailer::sendOtp(
            trim($_POST['email']),
            $emailOtp,
            trim($_POST['name'])
        );

        flash('info', 'Please enter the 6-digit verification code sent to your email address.');
        redirect('/register/verify-otp');
    }

    /**
     * Show the OTP verification screen for newly registered candidates.
     */
    public function verifyOtpForm(): void
    {
        $pending = $_SESSION['_pending_reg'] ?? null;
        if (!$pending) {
            flash('error', 'No pending registration found. Please sign up below.');
            redirect('/register');
        }

        view('auth/register_verify_otp', [
            'pageTitle' => 'Verify Email Address',
            'pending'   => $pending,
        ]);
    }

    /**
     * Validate entered Email OTP and create the verified account.
     */
    public function verifyOtp(): void
    {
        $pending = $_SESSION['_pending_reg'] ?? null;
        if (!$pending) {
            flash('error', 'Session expired. Please fill out the registration form again.');
            redirect('/register');
        }

        $inputEmailOtp = trim($_POST['email_otp'] ?? '');

        if ($inputEmailOtp !== $pending['email_otp']) {
            flash('error', 'Incorrect verification code. Please check your email and try again.');
            redirect('/register/verify-otp');
        }

        // Get student role
        $studentRole = db()->fetch("SELECT * FROM roles WHERE name = 'student'");
        if (!$studentRole) {
            flash('error', 'Registration system error: student role not found.');
            redirect('/register');
        }

        $collegeName = $pending['college_name'];
        $collegeRecord = db()->fetch("SELECT * FROM colleges WHERE name = ? LIMIT 1", [$collegeName]);

        $db = db();
        $db->beginTransaction();

        try {
            // Create verified student user
            $userId = $db->insert('users', [
                'name'              => $pending['name'],
                'email'             => $pending['email'],
                'phone'             => $pending['phone'],
                'college_name'      => $collegeName,
                'college_id'        => $collegeRecord['id'] ?? null,
                'password_hash'     => $pending['password_hash'],
                'role_id'           => (int) $studentRole['id'],
                'status'            => 'active',
                'is_email_verified' => 1,
            ]);

            // Create student profile
            $db->insert('student_profiles', [
                'user_id'       => $userId,
                'department_id' => $pending['department_id'],
            ]);

            $db->commit();

            // Fetch user and auto-login
            $user = $db->fetch("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?", [$userId]);
            Auth::loginUser($user);

            unset($_SESSION['_pending_reg']);
            clear_old_input();

            flash('success', 'Email verified successfully! Welcome to your career hub, ' . $user['name'] . '.');
            redirect('/student/profile');

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Registration verification error: " . $e->getMessage());
            flash('error', 'Failed to create account. Please try again.');
            redirect('/register');
        }
    }

    /**
     * Resend / regenerate Email OTP code for registration.
     */
    public function resendOtp(): void
    {
        if (empty($_SESSION['_pending_reg'])) {
            redirect('/register');
        }

        $emailOtp = (string) mt_rand(100000, 999999);

        $_SESSION['_pending_reg']['email_otp']  = $emailOtp;
        $_SESSION['_pending_reg']['expires_at'] = time() + 900;

        Mailer::sendOtp(
            $_SESSION['_pending_reg']['email'],
            $emailOtp,
            $_SESSION['_pending_reg']['name']
        );

        flash('success', 'A new verification code has been sent to your email.');
        redirect('/register/verify-otp');
    }

    /**
     * Logout and redirect to home.
     */
    public function logout(): void
    {
        Auth::logout();
        // Start a fresh session for flash message
        session_start();
        flash('success', 'You have been logged out.');
        redirect('/');
    }

    /**
     * Role-based dashboard redirect.
     */
    public function dashboard(): void
    {
        redirect(Auth::dashboardUrl());
    }
}
