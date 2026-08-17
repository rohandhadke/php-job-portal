<?php
/**
 * DepartmentController — Admin CRUD for departments
 * 
 * Routes are all under /admin/departments (role:admin middleware in routes.php).
 */

require_once BASE_PATH . '/app/modules/departments/models/Department.php';

class DepartmentController
{
    /**
     * GET /admin/departments — list all departments
     */
    public function index(): void
    {
        $departments = Department::all();

        // Get usage counts for each department
        foreach ($departments as &$dept) {
            $dept['student_count'] = db()->fetchColumn(
                "SELECT COUNT(*) FROM student_profiles WHERE department_id = ?", [$dept['id']]
            );
            $dept['job_count'] = db()->fetchColumn(
                "SELECT COUNT(*) FROM job_departments WHERE department_id = ?", [$dept['id']]
            );
        }

        view('departments/index', [
            'pageTitle'   => 'Manage Departments',
            'departments' => $departments,
        ]);
    }

    /**
     * POST /admin/departments/store — create new department
     */
    public function store(): void
    {
        $v = new Validator($_POST, [
            'name' => 'required|min:2|max:100',
            'code' => 'required|min:2|max:20|alpha_num',
        ]);

        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/admin/departments');
        }

        // Check uniqueness
        $exists = db()->fetch(
            "SELECT id FROM departments WHERE name = ? OR code = ?",
            [trim($_POST['name']), strtoupper(trim($_POST['code']))]
        );
        if ($exists) {
            flash('error', 'A department with that name or code already exists.');
            redirect('/admin/departments');
        }

        Department::create($_POST['name'], $_POST['code']);
        flash('success', 'Department created successfully.');
        redirect('/admin/departments');
    }

    /**
     * POST /admin/departments/{id}/update
     */
    public function update(string $id): void
    {
        $dept = Department::find((int) $id);
        if (!$dept) {
            flash('error', 'Department not found.');
            redirect('/admin/departments');
        }

        $v = new Validator($_POST, [
            'name' => 'required|min:2|max:100',
            'code' => 'required|min:2|max:20|alpha_num',
        ]);

        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/admin/departments');
        }

        Department::update((int) $id, $_POST['name'], $_POST['code']);
        flash('success', 'Department updated.');
        redirect('/admin/departments');
    }

    /**
     * POST /admin/departments/{id}/delete
     */
    public function delete(string $id): void
    {
        if (!Department::delete((int) $id)) {
            flash('error', 'Cannot delete — this department is in use by students or jobs.');
            redirect('/admin/departments');
        }

        flash('success', 'Department deleted.');
        redirect('/admin/departments');
    }
}
