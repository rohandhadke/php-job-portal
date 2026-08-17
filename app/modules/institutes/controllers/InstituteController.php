<?php
/**
 * InstituteController — Dashboard, Profile, and Course Management for Training Institutes
 */
class InstituteController
{
    /**
     * GET /institute/dashboard
     */
    public function dashboard(): void
    {
        $userId = Auth::id();

        $profile = db()->fetch(
            "SELECT u.name, u.email, ip.* FROM users u JOIN institute_profiles ip ON ip.user_id = u.id WHERE u.id = ?",
            [$userId]
        );

        $stats = [
            'total_courses' => (int) db()->fetchColumn("SELECT COUNT(*) FROM courses WHERE institute_id = ?", [$userId]),
            'active_courses'=> (int) db()->fetchColumn("SELECT COUNT(*) FROM courses WHERE institute_id = ? AND status = 'active'", [$userId]),
            'total_students'=> (int) db()->fetchColumn("SELECT COUNT(ce.id) FROM course_enrollments ce JOIN courses c ON c.id = ce.course_id WHERE c.institute_id = ?", [$userId]),
        ];

        $recentCourses = db()->fetchAll(
            "SELECT c.*, COUNT(ce.id) AS student_count
             FROM courses c
             LEFT JOIN course_enrollments ce ON ce.course_id = c.id
             WHERE c.institute_id = ?
             GROUP BY c.id
             ORDER BY c.created_at DESC LIMIT 5",
            [$userId]
        );

        view('institutes/dashboard', [
            'pageTitle'    => 'Institute Dashboard',
            'profile'      => $profile,
            'stats'        => $stats,
            'recentCourses'=> $recentCourses,
        ]);
    }

    /**
     * GET /institute/profile
     */
    public function profile(): void
    {
        $profile = db()->fetch(
            "SELECT u.name, u.email, ip.* FROM users u JOIN institute_profiles ip ON ip.user_id = u.id WHERE u.id = ?",
            [Auth::id()]
        );

        view('institutes/profile', [
            'pageTitle' => 'Institute Profile',
            'profile'   => $profile,
        ]);
    }

    /**
     * POST /institute/profile
     */
    public function updateProfile(): void
    {
        $userId = Auth::id();

        $v = new Validator($_POST, [
            'name'           => 'required|min:2|max:100',
            'institute_name' => 'required|min:2|max:200',
        ]);
        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/institute/profile');
        }

        db()->update('users', ['name' => trim($_POST['name'])], 'id = ?', [$userId]);
        $_SESSION['user_name'] = trim($_POST['name']);

        $profileData = [
            'institute_name' => trim($_POST['institute_name']),
            'description'    => trim($_POST['description'] ?? ''),
            'website'        => trim($_POST['website'] ?? ''),
            'location'       => trim($_POST['location'] ?? ''),
        ];

        if (!empty($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $fileCheck = Validator::validateFile($_FILES['logo'], 'image');
            if ($fileCheck === true) {
                $path = Validator::moveUploadedFile($_FILES['logo'], 'logos');
                if ($path) { $profileData['logo_path'] = $path; }
            }
        }

        db()->update('institute_profiles', $profileData, 'user_id = ?', [$userId]);
        flash('success', 'Institute profile updated.');
        redirect('/institute/profile');
    }

    /**
     * GET /institute/courses
     */
    public function courses(): void
    {
        $courses = db()->fetchAll(
            "SELECT c.*, COUNT(ce.id) AS student_count
             FROM courses c
             LEFT JOIN course_enrollments ce ON ce.course_id = c.id
             WHERE c.institute_id = ?
             GROUP BY c.id
             ORDER BY c.created_at DESC",
            [Auth::id()]
        );

        view('institutes/courses', [
            'pageTitle' => 'My Courses',
            'courses'   => $courses,
        ]);
    }
}
