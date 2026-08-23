<?php
/**
 * Auth — Session Management & RBAC
 * 
 * Handles login/logout, session lifecycle, and role-based access checks.
 * Password security uses password_hash() / password_verify().
 * Session is regenerated on login to prevent fixation attacks.
 *
 * Usage:
 *   Auth::attempt($email, $password)  → true/false
 *   Auth::check()                     → bool
 *   Auth::user()                      → ['id' => ..., 'name' => ..., ...]
 *   Auth::id()                        → int|null
 *   Auth::role()                      → 'student'|'employer'|...
 *   Auth::hasRole('admin')            → bool
 *   Auth::isAdmin()                   → bool
 *   Auth::logout()
 */
class Auth
{
    /** Cached user record for the current request (avoids repeated DB hits). */
    private static ?array $currentUser = null;

    // ─── Login / Logout ─────────────────────────────────────

    /**
     * Attempt to log in with email and password.
     * On success: regenerates session, stores user data, returns true.
     * On failure: returns false.
     */
    public static function attempt(string $email, string $password): bool
    {
        return self::attemptForRole($email, $password, null);
    }

    /**
     * Attempt login strictly validating allowed role(s).
     * 
     * @param string $email
     * @param string $password
     * @param string|array|null $allowedRoles  e.g. 'admin', 'college', ['student', 'employer'], or null for any
     * @param string|null &$failReason         Out parameter detailing error type ('invalid_credentials', 'unauthorized_role', 'inactive')
     * @return bool
     */
    public static function attemptForRole(string $email, string $password, string|array|null $allowedRoles = null, ?string &$failReason = null): bool
    {
        $failReason = null;
        $user = db()->fetch(
            "SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?",
            [strtolower(trim($email))]
        );

        if (!$user) {
            $failReason = 'invalid_credentials';
            return false;
        }

        if ($user['status'] !== 'active') {
            $failReason = 'inactive';
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            $failReason = 'invalid_credentials';
            return false;
        }

        // Validate allowed roles if specified
        if ($allowedRoles !== null) {
            $allowed = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
            if (!in_array($user['role_name'], $allowed, true)) {
                $failReason = 'unauthorized_role';
                return false;
            }
        }

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        // Store minimal data in session
        $_SESSION['user_id']      = (int) $user['id'];
        $_SESSION['user_name']    = $user['name'];
        $_SESSION['user_email']   = $user['email'];
        $_SESSION['user_role']    = $user['role_name'];
        $_SESSION['user_role_id'] = (int) $user['role_id'];
        $_SESSION['logged_in_at'] = time();

        self::$currentUser = $user;

        return true;
    }

    /**
     * Directly log in a user array (used by OAuth, OTP registration, and automated sessions).
     */
    public static function loginUser(array $user): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        session_regenerate_id(true);

        $roleName = $user['role_name'] ?? null;
        if (!$roleName && !empty($user['role_id'])) {
            $roleName = db()->fetchColumn("SELECT name FROM roles WHERE id = ?", [(int) $user['role_id']]) ?: 'student';
        }

        $_SESSION['user_id']      = (int) $user['id'];
        $_SESSION['user_name']    = $user['name'];
        $_SESSION['user_email']   = $user['email'];
        $_SESSION['user_role']    = $roleName ?: 'student';
        $_SESSION['user_role_id'] = (int) ($user['role_id'] ?? 1);
        $_SESSION['logged_in_at'] = time();

        self::$currentUser = $user;
    }

    /**
     * Check if client IP / key is currently throttled due to too many failed attempts.
     */
    public static function isThrottled(string $key, int $maxAttempts = 5, int $decaySeconds = 300): bool
    {
        $sessionKey = 'throttle_' . md5($key);
        if (!isset($_SESSION[$sessionKey])) {
            return false;
        }

        $data = $_SESSION[$sessionKey];
        if (time() - $data['first_attempt'] > $decaySeconds) {
            unset($_SESSION[$sessionKey]);
            return false;
        }

        return $data['attempts'] >= $maxAttempts;
    }

    /**
     * Record a failed attempt for the throttle key.
     */
    public static function hitThrottle(string $key): void
    {
        $sessionKey = 'throttle_' . md5($key);
        if (!isset($_SESSION[$sessionKey]) || (time() - $_SESSION[$sessionKey]['first_attempt'] > 300)) {
            $_SESSION[$sessionKey] = [
                'attempts'      => 1,
                'first_attempt' => time(),
            ];
        } else {
            $_SESSION[$sessionKey]['attempts']++;
        }
    }

    /**
     * Clear throttle records after a successful login.
     */
    public static function clearThrottle(string $key): void
    {
        $sessionKey = 'throttle_' . md5($key);
        unset($_SESSION[$sessionKey]);
    }

    /**
     * Log the current user out. Destroys the session completely.
     */
    public static function logout(): void
    {
        self::$currentUser = null;

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();
    }

    // ─── Session Checks ─────────────────────────────────────

    /**
     * Check if a user is currently logged in.
     */
    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    /**
     * Check if no user is logged in.
     */
    public static function guest(): bool
    {
        return !self::check();
    }

    // ─── Current User Data ──────────────────────────────────

    /**
     * Get the current user's ID (or null if not logged in).
     */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get the current user's full record from the database.
     * Cached for the duration of the request.
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        if (self::$currentUser === null) {
            self::$currentUser = db()->fetch(
                "SELECT u.*, r.name AS role_name
                 FROM users u
                 JOIN roles r ON r.id = u.role_id
                 WHERE u.id = ?",
                [self::id()]
            );
        }

        return self::$currentUser;
    }

    /**
     * Get the current user's role name.
     */
    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Get the current user's role ID.
     */
    public static function roleId(): ?int
    {
        return $_SESSION['user_role_id'] ?? null;
    }

    // ─── Role Checks ────────────────────────────────────────

    /**
     * Check if the current user has the given role.
     * Supports checking multiple roles: Auth::hasRole('admin|employer')
     */
    public static function hasRole(string $role): bool
    {
        if (!self::check()) return false;

        $roles = explode('|', $role);
        return in_array(self::role(), $roles, true);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    public static function isStudent(): bool
    {
        return self::hasRole('student');
    }

    public static function isEmployer(): bool
    {
        return self::hasRole('employer');
    }

    public static function isCollege(): bool
    {
        return self::hasRole('college');
    }

    public static function isInstitute(): bool
    {
        return self::hasRole('institute');
    }

    // ─── Registration Helper ────────────────────────────────

    /**
     * Hash a plain-text password for storage.
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // ─── Dashboard Redirect ─────────────────────────────────

    /**
     * Get the appropriate dashboard URL for the current user's role.
     */
    public static function dashboardUrl(): string
    {
        return match (self::role()) {
            'admin'     => '/admin/dashboard',
            'employer'  => '/employer/dashboard',
            'student'   => '/student/dashboard',
            'college'   => '/college/dashboard',
            'institute' => '/institute/dashboard',
            default     => '/',
        };
    }
}
