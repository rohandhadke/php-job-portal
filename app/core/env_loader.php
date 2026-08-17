<?php
/**
 * Environment Loader
 *
 * Lightweight .env parser — no Composer dependency required.
 * Reads KEY=VALUE pairs from the .env file, sets them into
 * $_ENV and putenv() so they're accessible everywhere.
 *
 * Loaded in public/index.php before anything else.
 */

/**
 * Load the .env file at the given path.
 * Skips blank lines and comments (#).
 * Supports quoted values (single and double quotes).
 */
function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return; // No .env file — rely on defaults in config.php
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        // Skip comments
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        // Split on first '='
        $eqPos = strpos($line, '=');
        if ($eqPos === false) {
            continue;
        }

        $key   = trim(substr($line, 0, $eqPos));
        $value = trim(substr($line, $eqPos + 1));

        // Remove surrounding quotes
        if (
            (strlen($value) >= 2) &&
            (($value[0] === '"' && $value[-1] === '"') ||
             ($value[0] === "'" && $value[-1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        // Handle special string values
        $lower = strtolower($value);
        if ($lower === 'true')  $value = 'true';
        if ($lower === 'false') $value = 'false';
        if ($lower === 'null')  $value = '';

        // Don't overwrite existing environment variables
        // (allows server/Docker env vars to take precedence)
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

/**
 * Get an environment variable with an optional default.
 *
 * Usage:
 *   env('DB_HOST')            → value or null
 *   env('DB_HOST', '127.0.0.1') → value or '127.0.0.1'
 *   env('APP_DEBUG', false)   → value or false
 */
function env(string $key, $default = null)
{
    $value = $_ENV[$key] ?? getenv($key);

    if ($value === false || $value === null) {
        return $default;
    }

    // Cast common string representations
    switch (strtolower((string) $value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'null':
        case '(null)':
            return null;
        case 'empty':
        case '(empty)':
            return '';
    }

    return $value;
}
