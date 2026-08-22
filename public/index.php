<?php
/**
 * Front Controller — Single Entry Point
 * 
 * ALL requests are funnelled through public/index.php.
 * This file bootstraps the application: loads config, starts the session,
 * includes core classes, enforces CSRF on POST, and dispatches the router.
 */

// ─── 1. Base Path ───────────────────────────────────────────
// Everything is relative to the project root (one level up from public/)
define('BASE_PATH', dirname(__DIR__));

// ─── 2. Error Reporting ─────────────────────────────────────
// Will be adjusted after config is loaded
error_reporting(E_ALL);
ini_set('display_errors', '1');

// ─── 3. Load Environment Variables ─────────────────────────
require_once BASE_PATH . '/app/core/env_loader.php';
loadEnv(BASE_PATH . '/.env');

// ─── 4. Load Core Files ────────────────────────────────────
require_once BASE_PATH . '/app/core/helpers.php';
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/Auth.php';
require_once BASE_PATH . '/app/core/Middleware.php';
require_once BASE_PATH . '/app/core/Router.php';
require_once BASE_PATH . '/app/core/Validator.php';
require_once BASE_PATH . '/app/core/ActivityLogger.php';
require_once BASE_PATH . '/app/core/NotificationService.php';
require_once BASE_PATH . '/app/core/Mailer.php';

// ─── 5. Environment Setup ──────────────────────────────────
$appConfig = config('app');
if ($appConfig['env'] === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

// ─── 6. Session Start ──────────────────────────────────────
$sessionConfig = config('session');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');

if ($appConfig['env'] === 'production') {
    ini_set('session.cookie_secure', '1');
}

session_name($sessionConfig['name']);
session_set_cookie_params([
    'lifetime' => $sessionConfig['lifetime'],
    'path'     => '/',
    'httponly'  => true,
    'samesite'  => 'Lax',
]);
session_start();

// ─── 7. CSRF Token Bootstrap ───────────────────────────────
// Ensure a CSRF token exists in the session for all requests
csrf_token();

// ─── 8. CSRF Verification on ALL POST Requests ─────────────
// Enforced globally — no state-changing request can skip this.
// Exception: webhook endpoints that use their own signature verification.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Webhook endpoints verify authenticity via their own signatures, not CSRF
    $csrfExemptPaths = [
        '/webhook/razorpay',
    ];

    if (!in_array($uri, $csrfExemptPaths, true)) {
        Middleware::verifyCsrf();
    }
}

// ─── 9. Clear Old Input After Non-POST ──────────────────────
// Old input is only useful for the redirect back after a POST fails.
// Clear it on any non-POST request so stale data doesn't persist.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    clear_old_input();
}

// ─── 10. Create Router & Load Routes ───────────────────────
$router = new Router();
require_once BASE_PATH . '/config/routes.php';

// ─── 11. Dispatch ───────────────────────────────────────────
$router->dispatch();
