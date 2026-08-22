<?php
/**
 * StudentController — Student dashboard, profile, applications, saved jobs, notifications
 */

require_once BASE_PATH . '/app/modules/students/models/StudentProfile.php';

class StudentController
{
    /**
     * GET /student/dashboard
     */
    public function dashboard(): void
    {
        $userId = Auth::id();
        $profile = StudentProfile::getByUserId($userId);
        $stats = StudentProfile::getApplicationStats($userId);
        $recentApps = StudentProfile::getRecentApplications($userId, 5);
        $unreadNotifs = NotificationService::getUnreadCount($userId);

        view('students/dashboard', [
            'pageTitle'    => 'Dashboard',
            'profile'      => $profile,
            'stats'        => $stats,
            'recentApps'   => $recentApps,
            'unreadNotifs' => $unreadNotifs,
        ]);
    }

    /**
     * GET /student/profile
     */
    public function profile(): void
    {
        $profile = StudentProfile::getByUserId(Auth::id());
        $departments = db()->fetchAll("SELECT * FROM departments ORDER BY name");

        view('students/profile', [
            'pageTitle'   => 'My Profile',
            'profile'     => $profile,
            'departments' => $departments,
        ]);
    }

    /**
     * POST /student/profile
     */
    public function updateProfile(): void
    {
        $userId = Auth::id();

        // Update user name
        $v = new Validator($_POST, [
            'name'   => 'required|min:2|max:100',
        ]);
        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/student/profile');
        }

        db()->update('users', ['name' => trim($_POST['name'])], 'id = ?', [$userId]);
        $_SESSION['user_name'] = trim($_POST['name']);

        // Update profile fields
        $profileData = [
            'department_id'    => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            'dob'              => !empty($_POST['dob']) ? $_POST['dob'] : null,
            'education'        => trim($_POST['education'] ?? ''),
            'experience_years' => (int) ($_POST['experience_years'] ?? 0),
            'location'         => trim($_POST['location'] ?? ''),
            'skills'           => trim($_POST['skills'] ?? ''),
            'portfolio_url'    => trim($_POST['portfolio_url'] ?? ''),
        ];

        // Handle resume upload
        if (!empty($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $fileCheck = Validator::validateFile($_FILES['resume'], 'resume');
            if ($fileCheck !== true) {
                flash('error', $fileCheck);
                redirect('/student/profile');
            }
            $path = Validator::moveUploadedFile($_FILES['resume'], 'resumes');
            if ($path) {
                $profileData['resume_path'] = $path;
            }
        }

        StudentProfile::updateProfile($userId, $profileData);

        // Check profile completion for interest tracking
        $profile = StudentProfile::getByUserId($userId);
        $filled = array_filter([$profile['education'], $profile['location'], $profile['skills'], $profile['resume_path']]);
        if (count($filled) >= 3) {
            ActivityLogger::log($userId, 'profile_complete', 'student', $userId);
        }

        flash('success', 'Profile updated successfully.');
        redirect('/student/profile');
    }

    /**
     * GET /student/applications
     */
    public function applications(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = db()->paginate(
            "SELECT ja.*, j.title AS job_title, j.location, j.job_type, ep.company_name
             FROM job_applications ja
             JOIN jobs j ON j.id = ja.job_id
             LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
             WHERE ja.student_id = ?
             ORDER BY ja.applied_at DESC",
            [Auth::id()],
            $page,
            10
        );

        view('students/applications', [
            'pageTitle'    => 'My Applications',
            'applications' => $result['data'],
            'pagination'   => $result,
        ]);
    }

    /**
     * GET /student/saved-jobs
     */
    public function savedJobs(): void
    {
        $jobs = StudentProfile::getSavedJobs(Auth::id());

        view('students/saved_jobs', [
            'pageTitle' => 'Saved Jobs',
            'jobs'      => $jobs,
        ]);
    }

    /**
     * GET /student/notifications
     */
    public function notifications(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = NotificationService::getAll(Auth::id(), $page);

        view('students/notifications', [
            'pageTitle'     => 'Notifications',
            'notifications' => $result['data'],
            'pagination'    => $result,
        ]);
    }
}
