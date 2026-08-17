<?php
/**
 * Middleware — Request Guards
 * 
 * Provides CSRF validation, authentication checks, and role gating.
 * CSRF is enforced automatically on ALL POST requests in the front controller.
 * Auth and role middleware are applied per-route via the Router.
 *
 * Supported middleware strings (used in routes.php):
 *   'auth'               — user must be logged in
 *   'guest'              — user must NOT be logged in (login/register pages)
 *   'role:admin'         — user must have the admin role
 *   'role:admin|employer' — user must have admin OR employer role
 */
class Middleware
{
    /**
     * Run a list of middleware checks. Halts execution (redirect or 403) on failure.
     *
     * @param array $middlewares  e.g., ['auth', 'role:admin']
     */
    public static function handle(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            if ($middleware === 'auth') {
                self::requireAuth();
            } elseif ($middleware === 'guest') {
                self::requireGuest();
            } elseif (str_starts_with($middleware, 'role:')) {
                $role = substr($middleware, 5);
                self::requireRole($role);
            }
        }
    }

    // ─── CSRF Protection ────────────────────────────────────

    /**
     * Verify the CSRF token on the current POST request.
     * Called automatically from the front controller for every POST.
     */
    public static function verifyCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (empty($token) || !hash_equals($_SESSION['_csrf_token'] ?? '', $token)) {
            http_response_code(403);

            if (isAjax()) {
                jsonResponse(['error' => 'CSRF token mismatch. Please refresh and try again.'], 403);
            }

            // For regular forms, redirect back with an error
            flash('error', 'Your session has expired. Please try again.');
            back();
        }
    }

    // ─── Auth Middleware ─────────────────────────────────────

    /**
     * Require the user to be logged in. Redirects to /login if not.
     */
    private static function requireAuth(): void
    {
        if (!Auth::check()) {
            // Store the intended URL so we can redirect after login
            $_SESSION['_intended_url'] = $_SERVER['REQUEST_URI'];

            flash('error', 'Please log in to continue.');
            redirect('/login');
        }
    }

    /**
     * Require the user to NOT be logged in (for login/register pages).
     * Redirects to their dashboard if they're already authenticated.
     */
    private static function requireGuest(): void
    {
        if (Auth::check()) {
            redirect(Auth::dashboardUrl());
        }
    }

    // ─── Role Middleware ─────────────────────────────────────

    /**
     * Require the user to have a specific role (or one of several pipe-separated roles).
     * Returns 403 if the role doesn't match.
     *
     * @param string $role  e.g., 'admin' or 'admin|employer'
     */
    private static function requireRole(string $role): void
    {
        // Auth is a prerequisite for role checks
        self::requireAuth();

        if (!Auth::hasRole($role)) {
            http_response_code(403);

            if (isAjax()) {
                jsonResponse(['error' => 'You do not have permission to perform this action.'], 403);
            }

            flash('error', 'You do not have permission to access this page.');
            redirect(Auth::dashboardUrl());
        }
    }

    // ─── Intended URL ───────────────────────────────────────

    /**
     * Get and clear the intended URL (the page the user was trying to access before login).
     */
    public static function intendedUrl(string $default = '/'): string
    {
        $url = $_SESSION['_intended_url'] ?? $default;
        unset($_SESSION['_intended_url']);
        return $url;
    }
}
