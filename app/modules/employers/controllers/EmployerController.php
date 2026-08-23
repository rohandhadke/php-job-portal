<?php
/**
 * EmployerController — Employer dashboard, profile, job listings overview
 */

require_once BASE_PATH . '/app/modules/employers/models/EmployerProfile.php';

class EmployerController
{
    /**
     * GET /employer/dashboard
     */
    public function dashboard(): void
    {
        $userId = Auth::id();
        $profile = EmployerProfile::getByUserId($userId);
        $stats = EmployerProfile::getDashboardStats($userId);
        $recentApplicants = EmployerProfile::getRecentApplicants($userId, 5);
        $activePlan = EmployerProfile::getRemainingListings($userId);

        view('employers/dashboard', [
            'pageTitle'        => 'Employer Dashboard',
            'profile'          => $profile,
            'stats'            => $stats,
            'recentApplicants' => $recentApplicants,
            'activePlan'       => $activePlan,
        ]);
    }

    /**
     * GET /employer/profile
     */
    public function profile(): void
    {
        $profile = EmployerProfile::getByUserId(Auth::id());

        view('employers/profile', [
            'pageTitle' => 'Company Profile',
            'profile'   => $profile,
        ]);
    }

    /**
     * POST /employer/profile
     */
    public function updateProfile(): void
    {
        $userId = Auth::id();

        $v = new Validator($_POST, [
            'name'         => 'required|min:2|max:100',
            'company_name' => 'required|min:2|max:200',
        ]);
        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/employer/profile');
        }

        // Update user name
        db()->update('users', ['name' => trim($_POST['name'])], 'id = ?', [$userId]);
        $_SESSION['user_name'] = trim($_POST['name']);

        // Update employer profile
        $profileData = [
            'company_name'         => trim($_POST['company_name']),
            'company_desc'         => trim($_POST['company_desc'] ?? ''),
            'industry'             => trim($_POST['industry'] ?? ''),
            'website'              => trim($_POST['website'] ?? ''),
            'headquarters'         => trim($_POST['headquarters'] ?? ''),
            'employee_count'       => trim($_POST['employee_count'] ?? ''),
            'cin_or_gstin'         => trim($_POST['cin_or_gstin'] ?? ''),
            'founded_year'         => !empty($_POST['founded_year']) ? (int) $_POST['founded_year'] : null,
            'tech_stack'           => trim($_POST['tech_stack'] ?? ''),
            'hiring_contact_phone' => trim($_POST['hiring_contact_phone'] ?? ''),
        ];

        // Handle logo upload
        if (!empty($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $fileCheck = Validator::validateFile($_FILES['logo'], 'image');
            if ($fileCheck !== true) {
                flash('error', $fileCheck);
                redirect('/employer/profile');
            }
            $path = Validator::moveUploadedFile($_FILES['logo'], 'logos');
            if ($path) {
                $profileData['logo_path'] = $path;
            }
        }

        EmployerProfile::updateProfile($userId, $profileData);
        flash('success', 'Company profile updated.');
        redirect('/employer/profile');
    }

    /**
     * GET /employer/jobs — list of all employer's posted jobs with sorting and status filters
     */
    public function jobs(): void
    {
        $status = !empty($_GET['status']) ? trim($_GET['status']) : null;
        $sort   = trim($_GET['sort'] ?? 'newest');

        $jobs       = EmployerProfile::getJobs(Auth::id(), $status, $sort);
        $allJobs    = EmployerProfile::getJobs(Auth::id(), null, 'newest');
        $activePlan = EmployerProfile::getRemainingListings(Auth::id());

        $counts = [
            'all'    => count($allJobs),
            'active' => count(array_filter($allJobs, fn($j) => $j['status'] === 'active')),
            'paused' => count(array_filter($allJobs, fn($j) => $j['status'] === 'paused')),
            'closed' => count(array_filter($allJobs, fn($j) => $j['status'] === 'closed')),
        ];

        view('employers/jobs', [
            'pageTitle'     => 'My Job Listings',
            'jobs'          => $jobs,
            'activePlan'    => $activePlan,
            'counts'        => $counts,
            'currentStatus' => $status,
            'currentSort'   => $sort,
        ]);
    }

    /**
     * GET /employer/candidates — Talent Search & Discovery Hub with multi-parameter sorting
     */
    public function candidates(): void
    {
        $db = db();
        $q            = trim($_GET['q'] ?? '');
        $departmentId = !empty($_GET['department_id']) ? (int) $_GET['department_id'] : null;
        $collegeName  = trim($_GET['college_name'] ?? '');
        $gradYear     = !empty($_GET['graduation_year']) ? (int) $_GET['graduation_year'] : null;
        $minCgpa      = !empty($_GET['min_cgpa']) ? (float) $_GET['min_cgpa'] : null;
        $status       = !empty($_GET['status']) ? trim($_GET['status']) : null;
        $sort         = trim($_GET['sort'] ?? 'newest');
        $page         = max(1, (int) ($_GET['page'] ?? 1));

        $sql = "SELECT DISTINCT u.id, u.name, u.email, u.phone, u.college_name, u.avatar_url, u.is_email_verified, u.is_phone_verified,
                       sp.headline, sp.department_id, sp.skills, sp.bio, sp.cgpa, sp.graduation_year, sp.location, sp.resume_path, sp.github_url, sp.linkedin_url, sp.portfolio_url,
                       d.name AS department_name
                FROM users u
                JOIN student_profiles sp ON sp.user_id = u.id
                LEFT JOIN departments d ON d.id = sp.department_id";

        $params = [];

        if (!empty($status)) {
            $sql .= " JOIN job_applications ja ON ja.student_id = u.id
                      JOIN jobs j ON j.id = ja.job_id AND j.employer_id = ?";
            $params[] = Auth::id();
            $sql .= " WHERE u.status = 'active' AND ja.status = ?";
            $params[] = $status;
        } else {
            $sql .= " WHERE u.status = 'active'";
        }

        if (!empty($q)) {
            $sql .= " AND (u.name LIKE ? OR sp.skills LIKE ? OR sp.headline LIKE ?)";
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
        }

        if ($departmentId) {
            $sql .= " AND sp.department_id = ?";
            $params[] = $departmentId;
        }

        if (!empty($collegeName)) {
            $sql .= " AND u.college_name LIKE ?";
            $params[] = "%{$collegeName}%";
        }

        if ($gradYear) {
            $sql .= " AND sp.graduation_year = ?";
            $params[] = $gradYear;
        }

        if ($minCgpa) {
            $sql .= " AND CAST(sp.cgpa AS DECIMAL(4,2)) >= ?";
            $params[] = $minCgpa;
        }

        switch ($sort) {
            case 'oldest':
                $sql .= " ORDER BY u.created_at ASC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY u.name ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY u.name DESC";
                break;
            case 'cgpa_desc':
                $sql .= " ORDER BY CAST(sp.cgpa AS DECIMAL(4,2)) DESC, u.created_at DESC";
                break;
            case 'batch_desc':
                $sql .= " ORDER BY sp.graduation_year DESC, u.created_at DESC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY u.created_at DESC";
                break;
        }

        $pagination = $db->paginate($sql, $params, $page, 12);
        $departments = $db->fetchAll("SELECT * FROM departments ORDER BY name ASC");
        $activeJobs = $db->fetchAll("SELECT id, title FROM jobs WHERE employer_id = ? AND status = 'active'", [Auth::id()]);

        view('employers/candidates', [
            'pageTitle'    => 'Candidate Talent Discovery',
            'candidates'   => $pagination['data'],
            'pagination'   => $pagination,
            'departments'  => $departments,
            'activeJobs'   => $activeJobs,
            'currentSort'  => $sort,
            'currentStatus'=> $status,
            'filters'      => [
                'q'               => $q,
                'department_id'   => $departmentId,
                'college_name'    => $collegeName,
                'graduation_year' => $gradYear,
                'min_cgpa'        => $minCgpa,
                'status'          => $status,
            ],
        ]);
    }

    /**
     * GET /employer/candidates/{id} — Full Candidate Profile & Portfolio Inspection
     */
    public function candidateDetail(string $id): void
    {
        $db = db();
        $studentId = (int) $id;

        $candidate = $db->fetch(
            "SELECT u.id, u.name, u.email, u.phone, u.college_name, u.is_email_verified, u.is_phone_verified,
                    sp.headline, sp.department_id, sp.skills, sp.bio, sp.cgpa, sp.graduation_year, sp.location, sp.resume_path, sp.github_url, sp.linkedin_url, sp.portfolio_url,
                    d.name AS department_name
             FROM users u
             JOIN student_profiles sp ON sp.user_id = u.id
             LEFT JOIN departments d ON d.id = sp.department_id
             WHERE u.id = ?",
            [$studentId]
        );

        if (!$candidate) {
            flash('error', 'Candidate profile not found.');
            redirect('/employer/candidates');
        }

        $educations     = $db->fetchAll("SELECT * FROM student_educations WHERE student_id = ? ORDER BY id DESC", [$studentId]);
        $experiences    = $db->fetchAll("SELECT * FROM student_experiences WHERE student_id = ? ORDER BY id DESC", [$studentId]);
        $projects       = $db->fetchAll("SELECT * FROM student_projects WHERE student_id = ? ORDER BY id DESC", [$studentId]);
        $certifications = $db->fetchAll("SELECT * FROM student_certifications WHERE student_id = ? ORDER BY id DESC", [$studentId]);
        $activeJobs     = $db->fetchAll("SELECT id, title FROM jobs WHERE employer_id = ? AND status = 'active'", [Auth::id()]);

        view('employers/candidate_detail', [
            'pageTitle'      => $candidate['name'] . ' — Candidate Profile',
            'candidate'      => $candidate,
            'educations'     => $educations,
            'experiences'    => $experiences,
            'projects'       => $projects,
            'certifications' => $certifications,
            'activeJobs'     => $activeJobs,
        ]);
    }

    /**
     * POST /employer/candidates/{id}/invite — Send Direct Job Invitation
     */
    public function inviteCandidate(string $id): void
    {
        $db = db();
        $studentId = (int) $id;
        $jobId     = (int) ($_POST['job_id'] ?? 0);
        $message   = trim($_POST['message'] ?? 'We reviewed your profile and would love for you to apply to our open role!');

        $job = $db->fetch("SELECT * FROM jobs WHERE id = ? AND employer_id = ?", [$jobId, Auth::id()]);
        if (!$job) {
            flash('error', 'Please select a valid active job.');
            back();
        }

        // Check if student exists
        $student = $db->fetch("SELECT * FROM users WHERE id = ?", [$studentId]);
        if (!$student) {
            flash('error', 'Candidate not found.');
            back();
        }

        // Notify student
        NotificationService::send(
            $studentId,
            "🎉 Job Invitation: {$job['title']}",
            "An employer invited you to view and apply for {$job['title']}. Message: \"{$message}\"",
            "/jobs/{$job['id']}"
        );

        if (isAjax()) { jsonResponse(['success' => true, 'message' => 'Invitation sent to candidate!']); }
        flash('success', 'Invitation sent to ' . $student['name'] . '!');
        back();
    }
}
