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

        // Fetch recommended jobs matching student department or latest
        $deptId = $profile['department_id'] ?? null;
        if ($deptId) {
            $recommendedJobs = db()->fetchAll(
                "SELECT j.*, COALESCE(j.company_name, ep.company_name) AS company_name, ep.logo_path
                 FROM jobs j
                 LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
                 LEFT JOIN job_departments jd ON jd.job_id = j.id
                 WHERE j.status = 'active' AND jd.department_id = ?
                 ORDER BY j.created_at DESC
                 LIMIT 2",
                [$deptId]
            );
        } else {
            $recommendedJobs = [];
        }

        if (empty($recommendedJobs)) {
            $recommendedJobs = db()->fetchAll(
                "SELECT j.*, COALESCE(j.company_name, ep.company_name) AS company_name, ep.logo_path
                 FROM jobs j
                 LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
                 WHERE j.status = 'active'
                 ORDER BY j.is_featured DESC, j.created_at DESC
                 LIMIT 2"
            );
        }

        // Live Hackathons
        $liveHackathons = db()->fetchAll(
            "SELECT h.*, u.name AS organizer_name,
                    (SELECT COUNT(*) FROM hackathon_participants hp WHERE hp.hackathon_id = h.id) AS participant_count
             FROM hackathons h
             JOIN users u ON u.id = h.organizer_id
             WHERE h.status IN ('active', 'approved')
             ORDER BY h.start_date ASC
             LIMIT 3"
        );

        // Upcoming Events
        $upcomingEvents = db()->fetchAll(
            "SELECT e.*, u.name AS organizer_name
             FROM events e
             JOIN users u ON u.id = e.organizer_id
             WHERE e.status IN ('active', 'approved')
             ORDER BY e.start_at ASC
             LIMIT 3"
        );

        view('students/dashboard', [
            'pageTitle'        => 'Student Dashboard',
            'profile'          => $profile,
            'stats'            => $stats,
            'recentApps'       => $recentApps,
            'unreadNotifs'     => $unreadNotifs,
            'recommendedJobs'  => $recommendedJobs,
            'liveHackathons'   => $liveHackathons,
            'upcomingEvents'   => $upcomingEvents,
        ]);
    }

    /**
     * GET /student/profile — Integrated Full Career Profile Builder
     */
    public function profile(): void
    {
        $userId = Auth::id();
        $db = db();

        $profile = StudentProfile::getByUserId($userId);
        $departments = $db->fetchAll("SELECT * FROM departments ORDER BY name ASC");
        $colleges    = $db->fetchAll("SELECT * FROM colleges ORDER BY name ASC");

        $educations     = $db->fetchAll("SELECT * FROM student_educations WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $experiences    = $db->fetchAll("SELECT * FROM student_experiences WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $projects       = $db->fetchAll("SELECT * FROM student_projects WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $certifications = $db->fetchAll("SELECT * FROM student_certifications WHERE student_id = ? ORDER BY id DESC", [$userId]);

        view('students/profile', [
            'pageTitle'      => 'My Career Profile',
            'profile'        => $profile,
            'departments'    => $departments,
            'colleges'       => $colleges,
            'educations'     => $educations,
            'experiences'    => $experiences,
            'projects'       => $projects,
            'certifications' => $certifications,
        ]);
    }

    /**
     * GET /profile/{id} — Public Shareable Candidate Profile & Portfolio
     */
    public function publicProfile(string $id): void
    {
        $userId = (int) $id;
        $db = db();

        $profile = StudentProfile::getByUserId($userId);
        if (!$profile) {
            flash('error', 'Candidate profile not found.');
            redirect('/');
        }

        $educations     = $db->fetchAll("SELECT * FROM student_educations WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $experiences    = $db->fetchAll("SELECT * FROM student_experiences WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $projects       = $db->fetchAll("SELECT * FROM student_projects WHERE student_id = ? ORDER BY id DESC", [$userId]);
        $certifications = $db->fetchAll("SELECT * FROM student_certifications WHERE student_id = ? ORDER BY id DESC", [$userId]);

        $activeJobs = [];
        if (Auth::check() && Auth::hasRole('employer')) {
            $activeJobs = $db->fetchAll("SELECT id, title FROM jobs WHERE employer_id = ? AND status = 'active'", [Auth::id()]);
        }

        view('students/public_profile', [
            'pageTitle'      => $profile['name'] . ' — Portfolio & Resume',
            'profile'        => $profile,
            'educations'     => $educations,
            'experiences'    => $experiences,
            'projects'       => $projects,
            'certifications' => $certifications,
            'activeJobs'     => $activeJobs,
            'isOwner'        => (Auth::id() === $userId),
        ]);
    }

    /**
     * POST /student/profile — Update Core Profile & Career Information
     */
    public function updateProfile(): void
    {
        $userId = Auth::id();
        $db = db();

        // Update user base info
        $v = new Validator($_POST, [
            'name'  => 'required|min:2|max:100',
            'phone' => 'required|min:10|max:15',
        ]);
        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/student/profile');
        }

        $collegeName = trim($_POST['college_name'] ?? '');
        $collegeRecord = null;
        if (!empty($collegeName)) {
            $collegeRecord = $db->fetch("SELECT * FROM colleges WHERE name = ? LIMIT 1", [$collegeName]);
        }

        $db->update('users', [
            'name'         => trim($_POST['name']),
            'phone'        => trim($_POST['phone']),
            'college_name' => $collegeName,
            'college_id'   => $collegeRecord['id'] ?? null,
        ], 'id = ?', [$userId]);

        $_SESSION['user_name'] = trim($_POST['name']);

        // Update profile fields
        $profileData = [
            'department_id'    => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            'headline'         => trim($_POST['headline'] ?? ''),
            'bio'              => trim($_POST['bio'] ?? ''),
            'cgpa'             => trim($_POST['cgpa'] ?? ''),
            'graduation_year'  => !empty($_POST['graduation_year']) ? (int) $_POST['graduation_year'] : null,
            'location'         => trim($_POST['location'] ?? ''),
            'skills'           => trim($_POST['skills'] ?? ''),
            'github_url'       => trim($_POST['github_url'] ?? ''),
            'linkedin_url'     => trim($_POST['linkedin_url'] ?? ''),
            'portfolio_url'    => trim($_POST['portfolio_url'] ?? ''),
            'is_onboarded'     => 1,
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
        ActivityLogger::log($userId, 'profile_complete', 'student', $userId);

        flash('success', 'Career profile updated successfully.');
        redirect('/student/profile');
    }

    /**
     * POST /student/profile/add-education
     */
    public function addEducation(): void
    {
        $userId = Auth::id();
        $db = db();

        $degree = trim($_POST['degree'] ?? '');
        $field  = trim($_POST['field_of_study'] ?? '');
        $inst   = trim($_POST['institution_name'] ?? '');

        if (!empty($degree) && !empty($inst)) {
            $db->insert('student_educations', [
                'student_id'       => $userId,
                'degree'           => $degree,
                'field_of_study'   => $field,
                'institution_name' => $inst,
                'start_year'       => !empty($_POST['start_year']) ? (int) $_POST['start_year'] : null,
                'end_year'         => !empty($_POST['end_year']) ? (int) $_POST['end_year'] : null,
                'grade_or_cgpa'    => trim($_POST['grade_or_cgpa'] ?? ''),
            ]);
            flash('success', 'Education record added.');
        } else {
            flash('error', 'Please fill in degree and institution name.');
        }
        redirect('/student/profile#tab-education');
    }

    /**
     * POST /student/profile/delete-education
     */
    public function deleteEducation(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        db()->query("DELETE FROM student_educations WHERE id = ? AND student_id = ?", [$id, Auth::id()]);
        flash('success', 'Education record removed.');
        redirect('/student/profile#tab-education');
    }

    /**
     * POST /student/profile/add-project
     */
    public function addProject(): void
    {
        $userId = Auth::id();
        $title  = trim($_POST['title'] ?? '');

        if (!empty($title)) {
            db()->insert('student_projects', [
                'student_id'  => $userId,
                'title'       => $title,
                'tech_stack'  => trim($_POST['tech_stack'] ?? ''),
                'project_url' => trim($_POST['project_url'] ?? ''),
                'github_url'  => trim($_POST['github_url'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ]);
            flash('success', 'Project added.');
        } else {
            flash('error', 'Project title is required.');
        }
        redirect('/student/profile#tab-projects');
    }

    /**
     * POST /student/profile/delete-project
     */
    public function deleteProject(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        db()->query("DELETE FROM student_projects WHERE id = ? AND student_id = ?", [$id, Auth::id()]);
        flash('success', 'Project removed.');
        redirect('/student/profile#tab-projects');
    }

    /**
     * POST /student/profile/add-experience
     */
    public function addExperience(): void
    {
        $userId = Auth::id();
        $title   = trim($_POST['job_title'] ?? '');
        $company = trim($_POST['company_name'] ?? '');

        if (!empty($title) && !empty($company)) {
            db()->insert('student_experiences', [
                'student_id'      => $userId,
                'job_title'       => $title,
                'company_name'    => $company,
                'employment_type' => trim($_POST['employment_type'] ?? 'Internship'),
                'location'        => trim($_POST['location'] ?? ''),
                'description'     => trim($_POST['description'] ?? ''),
            ]);
            flash('success', 'Experience record added.');
        } else {
            flash('error', 'Job title and company name are required.');
        }
        redirect('/student/profile#tab-experience');
    }

    /**
     * POST /student/profile/delete-experience
     */
    public function deleteExperience(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        db()->query("DELETE FROM student_experiences WHERE id = ? AND student_id = ?", [$id, Auth::id()]);
        flash('success', 'Experience removed.');
        redirect('/student/profile#tab-experience');
    }

    /**
     * POST /student/profile/add-certification
     */
    public function addCertification(): void
    {
        $userId = Auth::id();
        $title  = trim($_POST['title'] ?? '');
        $org    = trim($_POST['issuing_org'] ?? '');

        if (!empty($title)) {
            db()->insert('student_certifications', [
                'student_id'     => $userId,
                'title'          => $title,
                'issuing_org'    => $org,
                'issue_year'     => !empty($_POST['issue_year']) ? (int) $_POST['issue_year'] : null,
                'credential_url' => trim($_POST['credential_url'] ?? ''),
            ]);
            flash('success', 'Certification added.');
        } else {
            flash('error', 'Certification title is required.');
        }
        redirect('/student/profile#tab-skills');
    }

    /**
     * POST /student/profile/delete-certification
     */
    public function deleteCertification(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        db()->query("DELETE FROM student_certifications WHERE id = ? AND student_id = ?", [$id, Auth::id()]);
        flash('success', 'Certification removed.');
        redirect('/student/profile#tab-skills');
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
