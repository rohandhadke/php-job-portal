<?php
/**
 * Database Setup Script
 *
 * Creates the database (if needed), runs all migrations, then seeds.
 * Run from the project root:  php database/setup_database.php
 *
 * Reads DB credentials from .env via the env loader.
 */

// ─── Bootstrap ──────────────────────────────────────────────
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/app/core/env_loader.php';
loadEnv(BASE_PATH . '/.env');

// We can't use config() here because it depends on helpers.php which
// depends on Database.php — and the DB might not exist yet.
$host     = env('DB_HOST', '127.0.0.1');
$port     = (int) env('DB_PORT', 3306);
$database = env('DB_DATABASE', 'job_portal');
$username = env('DB_USERNAME', 'root');
$password = env('DB_PASSWORD', '');
$charset  = 'utf8mb4';

// ─── Output Helpers ─────────────────────────────────────────
function info(string $msg): void  { echo "  ✔  {$msg}\n"; }
function warn(string $msg): void  { echo "  ⚠  {$msg}\n"; }
function fail(string $msg): void  { echo "  ✖  {$msg}\n"; }

echo "\n╔══════════════════════════════════════════╗\n";
echo "║   Job Portal — Database Setup            ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

// ─── Step 1: Connect WITHOUT selecting a database ───────────
echo "[1/3] Connecting to MySQL at {$host}:{$port}...\n";
try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset={$charset}",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    info("Connected successfully.\n");
} catch (PDOException $e) {
    fail("Connection failed: " . $e->getMessage());
    echo "\n  Check your .env file DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD.\n\n";
    exit(1);
}

// ─── Step 2: Create Database If Missing ─────────────────────
echo "[2/3] Creating database '{$database}' if it doesn't exist...\n";
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$database}`");
    info("Database ready.\n");
} catch (PDOException $e) {
    fail("Could not create database: " . $e->getMessage());
    exit(1);
}

// ─── Step 3: Run Migrations ─────────────────────────────────
echo "[3/3] Running migrations and seeders...\n\n";

$migrationsDir = BASE_PATH . '/database/migrations';
$seedersDir    = BASE_PATH . '/database/seeders';

$migrationFiles = glob($migrationsDir . '/*.sql');
$seederFiles    = glob($seedersDir . '/*.sql');

sort($migrationFiles);
sort($seederFiles);

$errors = 0;

echo "── Migrations ─────────────────────────────\n";
if (empty($migrationFiles)) {
    warn("No migration files found in database/migrations/");
} else {
    foreach ($migrationFiles as $file) {
        $name = basename($file);
        try {
            $sql = file_get_contents($file);
            $pdo->exec($sql);
            info($name);
        } catch (PDOException $e) {
            // If table already exists, that's OK
            if (str_contains($e->getMessage(), 'already exists')) {
                warn("{$name} — table(s) already exist, skipped.");
            } else {
                fail("{$name} — " . $e->getMessage());
                $errors++;
            }
        }
    }

    // Ensure max_job_posts column exists in job_listing_plans for existing databases
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM `job_listing_plans` LIKE 'max_job_posts'")->fetchAll();
        if (empty($cols)) {
            $pdo->exec("ALTER TABLE `job_listing_plans` ADD COLUMN `max_job_posts` INT UNSIGNED NOT NULL DEFAULT 1 AFTER `currency`");
            info("Added missing column `max_job_posts` to `job_listing_plans`.");
        }
    } catch (PDOException $e) {
        // Table may not exist yet or error handled
    }

    // Ensure salary_range, requirements, and deadline columns exist on jobs table
    $jobPatches = [
        'salary_range' => "ALTER TABLE `jobs` ADD COLUMN `salary_range` VARCHAR(100) NULL AFTER `job_type`",
        'requirements' => "ALTER TABLE `jobs` ADD COLUMN `requirements` TEXT NULL AFTER `description`",
        'deadline'     => "ALTER TABLE `jobs` ADD COLUMN `deadline` DATE NULL AFTER `is_featured`",
    ];

    foreach ($jobPatches as $colName => $alterSql) {
        try {
            $cols = $pdo->query("SHOW COLUMNS FROM `jobs` LIKE '{$colName}'")->fetchAll();
            if (empty($cols)) {
                $pdo->exec($alterSql);
                info("Added missing column `{$colName}` to `jobs`.");
            }
        } catch (PDOException $e) {
            // Table may not exist yet or error handled
        }
    }
}

echo "\n── Seeders ────────────────────────────────\n";
if (empty($seederFiles)) {
    warn("No seeder files found in database/seeders/");
} else {
    foreach ($seederFiles as $file) {
        $name = basename($file);
        try {
            $sql = file_get_contents($file);
            $pdo->exec($sql);
            info($name);
        } catch (PDOException $e) {
            // Duplicate entry errors are OK for seeders (idempotent)
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                warn("{$name} — data already seeded, skipped.");
            } else {
                fail("{$name} — " . $e->getMessage());
                $errors++;
            }
        }
    }

    // Ensure default admin password hash is properly set to Admin@123
    try {
        $adminHash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE `users` SET `password_hash` = ? WHERE `email` = 'admin@jobportal.com'")->execute([$adminHash]);
        info("Admin account (admin@jobportal.com) password initialized to: Admin@123");
    } catch (PDOException $e) {
        // Table or user might not exist yet
    }
}

// ─── Summary ────────────────────────────────────────────────
echo "\n──────────────────────────────────────────\n";
if ($errors === 0) {
    echo "  ✔  All done! Database '{$database}' is ready.\n";
    echo "     Run: php -S localhost:8000 -t public/\n";
} else {
    echo "  ⚠  Completed with {$errors} error(s). Check messages above.\n";
}
echo "──────────────────────────────────────────\n\n";

exit($errors > 0 ? 1 : 0);
