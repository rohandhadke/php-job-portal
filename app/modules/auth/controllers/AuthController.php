<?php
/**
 * AuthController — Login, Register, Logout, Dashboard Redirect
 */
class AuthController
{
    /**
     * Show the login form.
     */
    public function loginForm(): void
    {
        view('auth/login', ['pageTitle' => 'Log In']);
    }

    /**
     * Handle login POST.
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

        if (!Auth::attempt($_POST['email'], $_POST['password'])) {
            preserve_input();
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }

        clear_old_input();
        flash('success', 'Welcome back, ' . $_SESSION['user_name'] . '!');
        redirect(Middleware::intendedUrl(Auth::dashboardUrl()));
    }

    /**
     * Show the registration form.
     */
    public function registerForm(): void
    {
        $roles = db()->fetchAll(
            "SELECT * FROM roles WHERE name != 'admin' ORDER BY id"
        );
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name");

        view('auth/register', [
            'pageTitle'   => 'Create Account',
            'roles'       => $roles,
            'departments' => $departments,
        ]);
    }

    /**
     * Handle registration POST.
     */
    public function register(): void
    {
        // Base validation
        $rules = [
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6|confirmed',
            'role_id'               => 'required|integer',
        ];

        $v = new Validator($_POST, $rules);
        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/register');
        }

        // Verify role is valid (and not admin)
        $role = db()->fetch(
            "SELECT * FROM roles WHERE id = ? AND name != 'admin'",
            [$_POST['role_id']]
        );
        if (!$role) {
            flash('error', 'Invalid role selected.');
            redirect('/register');
        }

        $db = db();
        $db->beginTransaction();

        try {
            // Create user
            $userId = $db->insert('users', [
                'name'          => trim($_POST['name']),
                'email'         => strtolower(trim($_POST['email'])),
                'password_hash' => Auth::hashPassword($_POST['password']),
                'role_id'       => (int) $_POST['role_id'],
                'status'        => 'active',
            ]);

            // Create role-specific profile
            switch ($role['name']) {
                case 'student':
                    $profileData = [
                        'user_id'       => $userId,
                        'department_id' => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
                    ];
                    $db->insert('student_profiles', $profileData);
                    break;

                case 'employer':
                    $db->insert('employer_profiles', [
                        'user_id'      => $userId,
                        'company_name' => trim($_POST['company_name'] ?? 'My Company'),
                    ]);
                    break;

                case 'college':
                    $db->insert('college_profiles', [
                        'user_id'      => $userId,
                        'college_name' => trim($_POST['college_name'] ?? 'My College'),
                    ]);
                    break;

                case 'institute':
                    $db->insert('institute_profiles', [
                        'user_id'        => $userId,
                        'institute_name' => trim($_POST['institute_name'] ?? 'My Institute'),
                    ]);
                    break;
            }

            $db->commit();

            // Auto-login after registration
            Auth::attempt($_POST['email'], $_POST['password']);
            clear_old_input();
            flash('success', 'Account created successfully! Welcome to ' . config('app.name') . '.');
            redirect(Auth::dashboardUrl());

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Registration error: " . $e->getMessage());
            preserve_input();
            flash('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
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
