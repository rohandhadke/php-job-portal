<?php
/**
 * Global Helper Functions
 * 
 * Utility functions available everywhere in the application.
 * Loaded once in the front controller before anything else runs.
 */

// ─── Configuration ───────────────────────────────────────────

/**
 * Get a configuration value using dot notation.
 * Example: config('db.host'), config('app.name')
 */
function config(string $key = null)
{
    static $config = null;
    if ($config === null) {
        $config = require BASE_PATH . '/config/config.php';
    }
    if ($key === null) {
        return $config;
    }
    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return null;
        }
        $value = $value[$segment];
    }
    return $value;
}

// ─── Database shortcut ──────────────────────────────────────

/**
 * Get the Database singleton instance.
 */
function db(): Database
{
    return Database::getInstance();
}

// ─── Output & Security ──────────────────────────────────────

/**
 * Escape a string for safe HTML output.
 * Wraps htmlspecialchars with ENT_QUOTES and UTF-8.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// ─── URLs & Redirects ───────────────────────────────────────

/**
 * Generate an absolute URL for a given path.
 */
function url(string $path = ''): string
{
    $base = rtrim(config('app.url'), '/');
    $path = ltrim($path, '/');
    return $path ? "{$base}/{$path}" : $base;
}

/**
 * Generate a URL for a public asset.
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Generate a URL for an uploaded file.
 */
function upload_url(string $path): string
{
    return url('uploads/' . ltrim($path, '/'));
}

/**
 * Redirect to a URL and terminate.
 */
function redirect(string $url, int $statusCode = 302): void
{
    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Redirect back to the previous page.
 */
function back(): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    redirect($referer);
}

// ─── CSRF Protection ────────────────────────────────────────

/**
 * Get the current CSRF token (generates one if none exists).
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Generate a hidden input field with the CSRF token.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

// ─── Session Helpers ────────────────────────────────────────

/**
 * Set or get a flash message.
 * Call with value to set: flash('success', 'Done!')
 * Call without value to get: flash('success') — returns and clears.
 */
function flash(string $key, ?string $value = null)
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

/**
 * Check if a flash message exists.
 */
function has_flash(string $key): bool
{
    return isset($_SESSION['_flash'][$key]);
}

/**
 * Get old form input (preserved across redirects for repopulating forms).
 */
function old(string $key, string $default = ''): string
{
    $value = $_SESSION['_old_input'][$key] ?? $default;
    return e($value);
}

/**
 * Preserve current POST data in session for old() usage.
 * Call this before redirecting back on validation failure.
 */
function preserve_input(): void
{
    $_SESSION['_old_input'] = $_POST;
}

/**
 * Clear old input from session (call after successful form submission).
 */
function clear_old_input(): void
{
    unset($_SESSION['_old_input']);
}

// ─── View Rendering ─────────────────────────────────────────

/**
 * Render a module view and exit.
 * 
 * Path format: 'module/viewname' 
 *   e.g., 'auth/login'  → app/modules/auth/views/login.php
 *   e.g., 'admin/dashboard' → app/modules/admin/views/dashboard.php
 *   e.g., 'jobs/show'   → app/modules/jobs/views/show.php
 *
 * $data is extracted into local variables available in the view.
 */
function view(string $path, array $data = []): void
{
    // Split: first segment = module, rest = view path within module
    $slashPos = strpos($path, '/');
    if ($slashPos === false) {
        throw new Exception("View path must be in 'module/view' format, got: {$path}");
    }

    $module   = substr($path, 0, $slashPos);
    $viewPath = substr($path, $slashPos + 1);

    $file = BASE_PATH . "/app/modules/{$module}/views/{$viewPath}.php";

    if (!file_exists($file)) {
        throw new Exception("View not found: {$file}");
    }

    extract($data);
    require $file;
    exit;
}

/**
 * Include a shared component (no exit).
 * 
 * e.g., component('job_card', ['job' => $job])
 *   → app/shared/components/job_card.php
 */
function component(string $name, array $data = []): void
{
    $file = BASE_PATH . "/app/shared/components/{$name}.php";
    if (!file_exists($file)) {
        throw new Exception("Component not found: {$file}");
    }
    extract($data);
    require $file;
}

/**
 * Include a shared layout partial (no exit).
 *
 * e.g., layout('header') → app/shared/layouts/header.php
 */
function layout(string $name, array $data = []): void
{
    $file = BASE_PATH . "/app/shared/layouts/{$name}.php";
    if (!file_exists($file)) {
        throw new Exception("Layout not found: {$file}");
    }
    extract($data);
    require $file;
}

// ─── JSON Response ──────────────────────────────────────────

/**
 * Send a JSON response and exit.
 */
function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ─── Request Helpers ────────────────────────────────────────

/**
 * Check if the current request is an AJAX/fetch request.
 */
function isAjax(): bool
{
    return (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) || (
        isset($_SERVER['HTTP_ACCEPT']) &&
        str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')
    );
}

/**
 * Get a sanitized input value from GET or POST.
 */
function input(string $key, $default = null)
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

// ─── Formatting ─────────────────────────────────────────────

/**
 * Format a currency amount.
 */
function formatCurrency(float $amount, string $currency = 'INR'): string
{
    $symbol = match ($currency) {
        'INR' => '₹',
        'USD' => '₹',
        'EUR' => '₹',
        default => '₹',
    };
    return $symbol . number_format($amount, 2);
}

/**
 * Format a job salary string ensuring Rupee (₹) symbol.
 */
function formatSalary(?string $salary): string
{
    if (!$salary || trim($salary) === '') return '';
    $s = trim($salary);

    // Replace dollar signs with rupee
    $s = str_replace('$', '₹', $s);
    $s = preg_replace('/\bUSD\b/i', '₹', $s);
    $s = preg_replace('/\bdollars?\b/i', '₹', $s);

    // If pure number like 35000 or 600000, add ₹ and number format
    if (preg_match('/^\d+$/', $s)) {
        return '₹' . number_format((float)$s);
    }

    // If numeric range like 35000-50000 or 35000 - 50000
    if (preg_match('/^(\d+)\s*[-–]\s*(\d+)$/', $s, $matches)) {
        return '₹' . number_format((float)$matches[1]) . ' - ₹' . number_format((float)$matches[2]);
    }

    // If starts with digit like 6-10 LPA or 25000/month
    if (preg_match('/^\d/', $s)) {
        return '₹' . $s;
    }

    return $s;
}

/**
 * Format a date string.
 */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '—';
    return date($format, strtotime($date));
}

/**
 * Format a datetime string.
 */
function formatDateTime(?string $datetime, string $format = 'd M Y, h:i A'): string
{
    if (!$datetime) return '—';
    return date($format, strtotime($datetime));
}

/**
 * Generate a time-ago string (e.g., "2 hours ago").
 */
function timeAgo(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return formatDate($datetime);
}
