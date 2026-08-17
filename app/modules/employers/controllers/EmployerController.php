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
            'company_name'   => trim($_POST['company_name']),
            'company_desc'   => trim($_POST['company_desc'] ?? ''),
            'industry'       => trim($_POST['industry'] ?? ''),
            'website'        => trim($_POST['website'] ?? ''),
            'headquarters'   => trim($_POST['headquarters'] ?? ''),
            'employee_count' => trim($_POST['employee_count'] ?? ''),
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
     * GET /employer/jobs — list of all employer's posted jobs
     */
    public function jobs(): void
    {
        $jobs = EmployerProfile::getJobs(Auth::id());
        $activePlan = EmployerProfile::getRemainingListings(Auth::id());

        view('employers/jobs', [
            'pageTitle'  => 'My Job Listings',
            'jobs'       => $jobs,
            'activePlan' => $activePlan,
        ]);
    }
}
