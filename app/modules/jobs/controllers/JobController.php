<?php
/**
 * JobController — Public browse/search, job detail, employer create/edit, student apply/save
 */

require_once BASE_PATH . '/app/modules/jobs/models/Job.php';

class JobController
{
    /**
     * GET /jobs — Public job listing with search/filters
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filters = [
            'q'             => trim($_GET['q'] ?? ''),
            'location'      => trim($_GET['location'] ?? ''),
            'job_type'      => $_GET['job_type'] ?? '',
            'department_id' => is_array($_GET['department_id'] ?? null) ? $_GET['department_id'] : (int) ($_GET['department_id'] ?? 0),
            'category_id'   => is_array($_GET['category_id'] ?? null) ? $_GET['category_id'] : (int) ($_GET['category_id'] ?? 0),
            'min_salary'    => (int) ($_GET['min_salary'] ?? 0),
        ];

        $result      = Job::search($filters, $page);
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name");
        $categories  = Job::getCategories();

        view('jobs/index', [
            'pageTitle'   => 'Browse Jobs',
            'jobs'        => $result['data'],
            'pagination'  => $result,
            'filters'     => $filters,
            'departments' => $departments,
            'categories'  => $categories,
            'jobTypes'    => Job::getJobTypes(),
        ]);
    }

    /**
     * GET /jobs/{id} — Job detail page
     */
    public function show(string $id): void
    {
        $job = Job::find((int) $id);
        if (!$job || $job['status'] !== 'active') {
            http_response_code(404);
            require BASE_PATH . '/app/shared/errors/404.php';
            exit;
        }

        $departments = Job::getDepartments((int) $id);
        $hasApplied  = Auth::check() && Auth::isStudent() ? Job::hasApplied((int) $id, Auth::id()) : false;
        $hasSaved    = Auth::check() && Auth::isStudent() ? Job::hasSaved((int) $id, Auth::id()) : false;

        // Log view for interest tracking
        if (Auth::check()) {
            ActivityLogger::log(Auth::id(), 'view', 'job', (int) $id);
        }

        view('jobs/show', [
            'pageTitle'       => $job['title'] . ' — ' . ($job['company_name'] ?? 'Job'),
            'pageDescription' => substr(strip_tags($job['description'] ?? ''), 0, 160),
            'job'             => $job,
            'departments'     => $departments,
            'hasApplied'      => $hasApplied,
            'hasSaved'        => $hasSaved,
        ]);
    }

    /**
     * GET /employer/jobs/create — Job posting form
     */
    public function create(): void
    {
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name");
        $categories  = Job::getCategories();

        // Check if user is admin, if so bypass plan credits check
        if (Auth::isAdmin()) {
            $activePlan = [
                'id' => null,
                'plan_name' => 'Admin Unlimited',
                'max_job_posts' => 9999,
                'remaining_posts' => 'Unlimited',
                'is_featured' => 0
            ];
        } else {
            // Check if employer has remaining listing credits
            require_once BASE_PATH . '/app/modules/employers/models/EmployerProfile.php';
            $activePlan = EmployerProfile::getRemainingListings(Auth::id());
        }

        view('jobs/create', [
            'pageTitle'   => 'Post a Job',
            'departments' => $departments,
            'categories'  => $categories,
            'jobTypes'    => Job::getJobTypes(),
            'activePlan'  => $activePlan,
        ]);
    }

    /**
     * POST /employer/jobs/store — Create job listing
     */
    public function store(): void
    {
        // Validate
        $v = new Validator($_POST, [
            'title'        => 'required|min:5|max:200',
            'description'  => 'required|min:20',
            'job_type'     => 'required',
            'location'     => 'required|min:2',
            'external_apply_url' => 'nullable|url',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/employer/jobs/create');
        }

        $plan = null;
        if (Auth::isAdmin()) {
            $plan = [
                'id' => null,
                'is_featured' => !empty($_POST['is_featured']) ? 1 : 0
            ];
        } else {
            // Check plan quota
            require_once BASE_PATH . '/app/modules/employers/models/EmployerProfile.php';
            $plan = EmployerProfile::getRemainingListings(Auth::id());

            if (empty($plan)) {
                flash('error', 'You need an active listing plan to post jobs. Please purchase a plan first.');
                redirect('/employer/jobs/create');
            }
        }

        $db = db();
        $db->beginTransaction();

        try {
        $jobData = [
            'employer_id'  => Auth::id(),
            'title'        => trim($_POST['title']),
            'description'  => Validator::sanitizeHtml($_POST['description']),
            'job_type'     => $_POST['job_type'],
            'location'     => trim($_POST['location']),
            'salary_range' => trim($_POST['salary_range'] ?? ''),
            'salary_min'   => !empty($_POST['salary_min']) ? (int) $_POST['salary_min'] : null,
            'salary_max'   => !empty($_POST['salary_max']) ? (int) $_POST['salary_max'] : null,
            'category_id'  => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'requirements' => trim($_POST['requirements'] ?? ''),
            'external_apply_url' => !empty($_POST['external_apply_url']) ? trim($_POST['external_apply_url']) : null,
            'is_featured'  => Auth::isAdmin() ? (!empty($_POST['is_featured']) ? 1 : 0) : (!empty($plan['is_featured']) ? 1 : 0),
            'status'       => 'active',
            'deadline'     => !empty($_POST['deadline']) ? $_POST['deadline'] : null,
        ];

        if (Auth::isAdmin() && !empty($_POST['company_name'])) {
            $jobData['company_name'] = trim($_POST['company_name']);
        }

        // Create the job
        $jobId = Job::create($jobData);

            // Sync departments
            if (!empty($_POST['department_ids']) && is_array($_POST['department_ids'])) {
                Job::syncDepartments((int) $jobId, $_POST['department_ids']);
            }

            // Decrement plan quota (only for employers)
            if (!Auth::isAdmin() && !empty($plan['id'])) {
                $db->query(
                    "UPDATE purchased_plans SET remaining_posts = remaining_posts - 1 WHERE id = ?",
                    [$plan['id']]
                );

                // Deactivate plan if no posts remaining
                $remaining = $db->fetchColumn("SELECT remaining_posts FROM purchased_plans WHERE id = ?", [$plan['id']]);
                if ($remaining <= 0) {
                    $db->update('purchased_plans', ['status' => 'exhausted'], 'id = ?', [$plan['id']]);
                }
            }

            $db->commit();

            // Notify department-matched students
            if (!empty($_POST['department_ids'])) {
                NotificationService::notifyDepartmentStudents(
                    $_POST['department_ids'], 'job', $_POST['title'], "/jobs/{$jobId}"
                );
            }

            clear_old_input();
            flash('success', 'Job posted successfully!');
            redirect('/employer/jobs');

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Job creation error: " . $e->getMessage());
            preserve_input();
            flash('error', 'Failed to post job: ' . $e->getMessage());
            redirect('/employer/jobs/create');
        }
    }

    /**
     * GET /employer/jobs/{id}/edit
     */
    public function edit(string $id): void
    {
        $job = Job::find((int) $id);
        if (!$job || ($job['employer_id'] != Auth::id() && !Auth::isAdmin())) {
            flash('error', 'Job not found.');
            redirect('/employer/jobs');
        }

        $departments    = db()->fetchAll("SELECT * FROM departments ORDER BY name");
        $categories     = Job::getCategories();
        $jobDepartments = Job::getDepartments((int) $id);
        $jobDeptIds     = array_column($jobDepartments, 'id');

        view('jobs/edit', [
            'pageTitle'      => 'Edit Job',
            'job'            => $job,
            'departments'    => $departments,
            'categories'     => $categories,
            'jobTypes'       => Job::getJobTypes(),
            'jobDeptIds'     => $jobDeptIds,
        ]);
    }

    /**
     * POST /employer/jobs/{id}/update
     */
    public function update(string $id): void
    {
        $job = Job::find((int) $id);
        if (!$job || ($job['employer_id'] != Auth::id() && !Auth::isAdmin())) {
            flash('error', 'Job not found.');
            redirect('/employer/jobs');
        }

        $v = new Validator($_POST, [
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:20',
            'job_type'    => 'required',
            'location'    => 'required|min:2',
            'external_apply_url' => 'nullable|url',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect("/employer/jobs/{$id}/edit");
        }

        $updateData = [
            'title'        => trim($_POST['title']),
            'description'  => Validator::sanitizeHtml($_POST['description']),
            'job_type'     => $_POST['job_type'],
            'location'     => trim($_POST['location']),
            'salary_range' => trim($_POST['salary_range'] ?? ''),
            'salary_min'   => !empty($_POST['salary_min']) ? (int) $_POST['salary_min'] : null,
            'salary_max'   => !empty($_POST['salary_max']) ? (int) $_POST['salary_max'] : null,
            'category_id'  => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'requirements' => trim($_POST['requirements'] ?? ''),
            'external_apply_url' => !empty($_POST['external_apply_url']) ? trim($_POST['external_apply_url']) : null,
            'status'       => $_POST['status'] ?? $job['status'],
            'deadline'     => !empty($_POST['deadline']) ? $_POST['deadline'] : null,
        ];

        if (Auth::isAdmin()) {
            $updateData['is_featured'] = !empty($_POST['is_featured']) ? 1 : 0;
            $updateData['company_name'] = !empty($_POST['company_name']) ? trim($_POST['company_name']) : null;
        }

        Job::update((int) $id, $updateData);

        if (isset($_POST['department_ids']) && is_array($_POST['department_ids'])) {
            Job::syncDepartments((int) $id, $_POST['department_ids']);
        }

        clear_old_input();
        flash('success', 'Job updated successfully.');
        redirect('/employer/jobs');
    }

    /**
     * POST /jobs/{id}/apply — Student applies to a job
     */
    public function apply(string $id): void
    {
        $job = Job::find((int) $id);
        if (!$job || $job['status'] !== 'active') {
            flash('error', 'This job is no longer accepting applications.');
            redirect('/jobs');
        }

        if (Job::hasApplied((int) $id, Auth::id())) {
            flash('error', 'You have already applied to this job.');
            redirect("/jobs/{$id}");
        }

        // Check deadline
        if (!empty($job['deadline']) && strtotime($job['deadline']) < time()) {
            flash('error', 'The deadline for this job has passed.');
            redirect("/jobs/{$id}");
        }

        db()->insert('job_applications', [
            'job_id'     => (int) $id,
            'student_id' => Auth::id(),
            'status'     => 'applied',
            'applied_at' => date('Y-m-d H:i:s'),
        ]);

        // Interest tracking
        ActivityLogger::log(Auth::id(), 'apply', 'job', (int) $id);

        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }

        flash('success', 'Application submitted successfully!');
        redirect("/jobs/{$id}");
    }

    /**
     * POST /jobs/{id}/save — Student saves/bookmarks a job
     */
    public function save(string $id): void
    {
        if (Job::hasSaved((int) $id, Auth::id())) {
            if (isAjax()) { jsonResponse(['success' => true, 'saved' => true]); }
            redirect("/jobs/{$id}");
        }

        db()->insert('saved_jobs', [
            'job_id'     => (int) $id,
            'student_id' => Auth::id(),
            'saved_at'   => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::log(Auth::id(), 'bookmark', 'job', (int) $id);

        if (isAjax()) { jsonResponse(['success' => true, 'saved' => true]); }
        flash('success', 'Job saved.');
        redirect("/jobs/{$id}");
    }

    /**
     * POST /jobs/{id}/unsave — Student removes a saved job
     */
    public function unsave(string $id): void
    {
        db()->delete('saved_jobs', 'job_id = ? AND student_id = ?', [(int) $id, Auth::id()]);

        if (isAjax()) { jsonResponse(['success' => true, 'saved' => false]); }
        flash('success', 'Job removed from saved.');
        back();
    }
}
