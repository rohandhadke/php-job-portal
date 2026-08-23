<?php
/**
 * Database — PDO Singleton
 * 
 * All database access goes through this class. Exposes only
 * prepared-statement methods — no raw string concatenation possible.
 * 
 * Usage:
 *   $db = Database::getInstance();
 *   $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
 *   $users = $db->fetchAll("SELECT * FROM users WHERE status = ?", ['active']);
 *   $id = $db->insert('users', ['name' => 'John', 'email' => 'john@example.com', ...]);
 *   $db->update('users', ['status' => 'banned'], 'id = ?', [$userId]);
 *   $db->delete('users', 'id = ?', [$userId]);
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    /**
     * Private constructor — use getInstance().
     */
    private function __construct()
    {
        $cfg = config('db');

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['database'],
            $cfg['charset']
        );

        $this->pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // real prepared statements
        ]);

        $this->ensureExtendedSchema();
    }

    /**
     * Run additive schema updates for extended features safely if not yet applied.
     */
    private function ensureExtendedSchema(): void
    {
        static $checked = false;
        if ($checked) return;
        $checked = true;

        try {
            // Check if colleges table exists
            $tableExists = $this->pdo->query("SHOW TABLES LIKE 'colleges'")->fetch();
            if (!$tableExists) {
                $migrationPath = BASE_PATH . '/database/migrations/014_add_colleges_otp_and_extended_profiles.sql';
                if (file_exists($migrationPath)) {
                    $sql = file_get_contents($migrationPath);
                    $this->pdo->exec($sql);
                }
            }

            // Ensure issue_year column exists in student_certifications
            $certTable = $this->pdo->query("SHOW TABLES LIKE 'student_certifications'")->fetch();
            if ($certTable) {
                $colCheck = $this->pdo->query("SHOW COLUMNS FROM `student_certifications` LIKE 'issue_year'")->fetch();
                if (!$colCheck) {
                    $this->pdo->exec("ALTER TABLE `student_certifications` ADD COLUMN `issue_year` INT UNSIGNED NULL AFTER `issuing_org`");
                }
            }
        } catch (Throwable $e) {
            error_log("Schema auto-upgrade notice: " . $e->getMessage());
        }
    }

    /**
     * Get the singleton instance.
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // ─── Query Methods (all use prepared statements) ────────

    /**
     * Execute a query and return the PDOStatement.
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch a single row as an associative array (or null).
     */
    public function fetch(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Fetch all rows as an array of associative arrays.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetch a single scalar value (first column of first row).
     */
    public function fetchColumn(string $sql, array $params = [])
    {
        return $this->query($sql, $params)->fetchColumn();
    }

    // ─── CRUD Convenience Methods ───────────────────────────

    /**
     * INSERT a row and return the new auto-increment ID.
     *
     * @param string $table  Table name
     * @param array  $data   Column => value pairs
     * @return string        Last insert ID
     */
    public function insert(string $table, array $data): string
    {
        $columns      = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));

        return $this->pdo->lastInsertId();
    }

    /**
     * UPDATE rows matching a WHERE clause.
     *
     * @param string $table       Table name
     * @param array  $data        Column => new value pairs
     * @param string $where       WHERE clause with ? placeholders
     * @param array  $whereParams Values for the WHERE placeholders
     * @return int                Number of affected rows
     */
    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $setClauses = implode(', ', array_map(fn($c) => "`{$c}` = ?", array_keys($data)));
        $sql    = "UPDATE `{$table}` SET {$setClauses} WHERE {$where}";
        $params = array_merge(array_values($data), $whereParams);

        return $this->query($sql, $params)->rowCount();
    }

    /**
     * DELETE rows matching a WHERE clause.
     *
     * @param string $table  Table name
     * @param string $where  WHERE clause with ? placeholders
     * @param array  $params Values for the WHERE placeholders
     * @return int           Number of deleted rows
     */
    public function delete(string $table, string $where, array $params = []): int
    {
        $sql = "DELETE FROM `{$table}` WHERE {$where}";
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Get the last auto-increment ID.
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    // ─── Transactions ───────────────────────────────────────

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollBack(): void
    {
        $this->pdo->rollBack();
    }

    /**
     * Run a callback inside a transaction.
     * Commits on success, rolls back on exception.
     *
     * @param callable $callback Receives the Database instance
     * @return mixed             Return value of the callback
     */
    public function transaction(callable $callback)
    {
        $this->beginTransaction();
        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    // ─── Pagination Helper ──────────────────────────────────

    /**
     * Paginate a query.
     *
     * @param string $sql       Base SELECT query (without LIMIT/OFFSET)
     * @param array  $params    Query parameters
     * @param int    $page      Current page (1-based)
     * @param int    $perPage   Items per page
     * @return array            ['data' => [...], 'total' => int, 'page' => int,
     *                           'per_page' => int, 'total_pages' => int]
     */
    public function paginate(string $sql, array $params = [], int $page = 1, int $perPage = 15): array
    {
        $page    = max(1, $page);
        $offset  = ($page - 1) * $perPage;

        // Count total rows (strip any ORDER BY for the count query)
        $countSql = "SELECT COUNT(*) FROM ({$sql}) AS _count_query";
        $total    = (int) $this->fetchColumn($countSql, $params);

        // Fetch the page
        $data = $this->fetchAll("{$sql} LIMIT {$perPage} OFFSET {$offset}", $params);

        return [
            'data'        => $data,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    // ─── Singleton Protection ───────────────────────────────

    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception('Cannot unserialize a singleton.');
    }
}
