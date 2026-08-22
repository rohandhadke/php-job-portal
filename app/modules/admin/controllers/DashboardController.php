<?php
/**
 * Admin DashboardController — Admin overview, user management, and approval queues
 */
class DashboardController
{
    /**
     * GET /admin/dashboard
     */
    public function index(): void
    {
        $db = db();

        $stats = [
            'total_users'     => (int) $db->fetchColumn("SELECT COUNT(*) FROM users"),
            'total_students'  => (int) $db->fetchColumn("SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'student'"),
            'total_employers' => (int) $db->fetchColumn("SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'employer'"),
            'total_jobs'      => (int) $db->fetchColumn("SELECT COUNT(*) FROM jobs"),
            'active_jobs'     => (int) $db->fetchColumn("SELECT COUNT(*) FROM jobs WHERE status = 'active'"),
            'total_apps'      => (int) $db->fetchColumn("SELECT COUNT(*) FROM job_applications"),
            'total_revenue'   => (float) $db->fetchColumn("SELECT SUM(amount) FROM payments WHERE status = 'paid'"),
        ];

        $recentUsers = $db->fetchAll(
            "SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.created_at DESC LIMIT 5"
        );

        $pendingApprovalsCount = (int) $db->fetchColumn("SELECT COUNT(*) FROM jobs WHERE status = 'pending'");

        view('admin/dashboard', [
            'pageTitle'             => 'Admin Dashboard',
            'stats'                 => $stats,
            'recentUsers'           => $recentUsers,
            'pendingApprovalsCount' => $pendingApprovalsCount,
        ]);
    }

    /**
     * GET /admin/users — User management table
     */
    public function users(): void
    {
        $roleFilter = trim($_GET['role'] ?? '');
        $search     = trim($_GET['q'] ?? '');

        $where = ["1=1"];
        $params = [];

        if ($roleFilter) {
            $where[] = "r.name = ?";
            $params[] = $roleFilter;
        }

        if ($search) {
            $where[] = "(u.name LIKE ? OR u.email LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = implode(' AND ', $where);

        $users = db()->fetchAll(
            "SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE {$whereClause}
             ORDER BY u.created_at DESC",
            $params
        );

        $roles = db()->fetchAll("SELECT * FROM roles ORDER BY id");

        view('admin/users', [
            'pageTitle'  => 'User Management',
            'users'      => $users,
            'roles'      => $roles,
            'roleFilter' => $roleFilter,
            'search'     => $search,
        ]);
    }

    /**
     * POST /admin/users/{id}/status — Suspend or activate user
     */
    public function updateUserStatus(string $id): void
    {
        $userId = (int) $id;
        $status = $_POST['status'] ?? 'active';

        if (!in_array($status, ['active', 'suspended', 'inactive'])) {
            flash('error', 'Invalid status.');
            redirect('/admin/users');
        }

        db()->update('users', ['status' => $status], 'id = ?', [$userId]);

        flash('success', 'User status updated to ' . $status);
        redirect('/admin/users');
    }

    /**
     * GET /admin/approvals — Pending items queue
     */
    public function approvals(): void
    {
        $pendingJobs = db()->fetchAll(
            "SELECT j.*, ep.company_name FROM jobs j LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id WHERE j.status = 'pending' ORDER BY j.created_at ASC"
        );

        view('admin/approvals', [
            'pageTitle'   => 'Approvals Queue',
            'pendingJobs' => $pendingJobs,
        ]);
    }

    /**
     * POST /admin/approvals/{type}/{id}/approve
     */
    public function approve(string $type, string $id): void
    {
        $itemId = (int) $id;

        if ($type === 'job') {
            db()->update('jobs', ['status' => 'active'], 'id = ?', [$itemId]);
        }

        flash('success', ucfirst($type) . ' approved and published.');
        redirect('/admin/approvals');
    }

    /**
     * POST /admin/approvals/{type}/{id}/reject
     */
    public function reject(string $type, string $id): void
    {
        $itemId = (int) $id;

        if ($type === 'job') {
            db()->update('jobs', ['status' => 'closed'], 'id = ?', [$itemId]);
        }

        flash('success', ucfirst($type) . ' rejected.');
        redirect('/admin/approvals');
    }
}
