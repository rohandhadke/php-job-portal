<?php
/**
 * Department Model — CRUD operations for the departments reference table
 */
class Department
{
    /**
     * Get all departments ordered by name.
     */
    public static function all(): array
    {
        return db()->fetchAll("SELECT * FROM departments ORDER BY name");
    }

    /**
     * Find a department by ID.
     */
    public static function find(int $id): ?array
    {
        return db()->fetch("SELECT * FROM departments WHERE id = ?", [$id]);
    }

    /**
     * Create a new department. Returns the new ID.
     */
    public static function create(string $name, string $code): string
    {
        return db()->insert('departments', [
            'name' => trim($name),
            'code' => strtoupper(trim($code)),
        ]);
    }

    /**
     * Update an existing department.
     */
    public static function update(int $id, string $name, string $code): int
    {
        return db()->update('departments', [
            'name' => trim($name),
            'code' => strtoupper(trim($code)),
        ], 'id = ?', [$id]);
    }

    /**
     * Delete a department (only if no references exist).
     */
    public static function delete(int $id): bool
    {
        // Check for references
        $studentCount = db()->fetchColumn(
            "SELECT COUNT(*) FROM student_profiles WHERE department_id = ?", [$id]
        );
        $jobCount = db()->fetchColumn(
            "SELECT COUNT(*) FROM job_departments WHERE department_id = ?", [$id]
        );

        if ($studentCount > 0 || $jobCount > 0) {
            return false; // Cannot delete — in use
        }

        db()->delete('departments', 'id = ?', [$id]);
        return true;
    }
}
