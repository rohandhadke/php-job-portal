<?php
/**
 * CollegeController — Dashboard, Profile, Student Management & Bulk CSV Import
 */
class CollegeController
{
    public function dashboard(): void
    {
        $userId = Auth::id();

        $profile = db()->fetch(
            "SELECT u.name, u.email, cp.* FROM users u JOIN college_profiles cp ON cp.user_id = u.id WHERE u.id = ?",
            [$userId]
        );

        $collegeProfileId = $profile ? (int) $profile['id'] : null;

        $stats = [
            'total_students' => (int) db()->fetchColumn("SELECT COUNT(*) FROM student_profiles WHERE college_id = ?", [$collegeProfileId]),
            'total_events'   => (int) db()->fetchColumn("SELECT COUNT(*) FROM events WHERE organizer_id = ?", [$userId]),
        ];

        view('colleges/dashboard', [
            'pageTitle' => 'College Dashboard',
            'profile'   => $profile,
            'stats'     => $stats,
        ]);
    }

    public function profile(): void
    {
        $profile = db()->fetch(
            "SELECT u.name, u.email, cp.* FROM users u JOIN college_profiles cp ON cp.user_id = u.id WHERE u.id = ?",
            [Auth::id()]
        );

        view('colleges/profile', [
            'pageTitle' => 'College Profile',
            'profile'   => $profile,
        ]);
    }

    public function updateProfile(): void
    {
        $userId = Auth::id();

        $v = new Validator($_POST, [
            'name'         => 'required|min:2|max:100',
            'college_name' => 'required|min:2|max:200',
        ]);
        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect('/college/profile');
        }

        db()->update('users', ['name' => trim($_POST['name'])], 'id = ?', [$userId]);
        $_SESSION['user_name'] = trim($_POST['name']);

        $profileData = [
            'college_name'              => trim($_POST['college_name']),
            'location'                  => trim($_POST['location'] ?? ''),
            'website'                   => trim($_POST['website'] ?? ''),
            'aicte_code'                => trim($_POST['aicte_code'] ?? ''),
            'affiliation_university'    => trim($_POST['affiliation_university'] ?? ''),
            'tpo_name'                  => trim($_POST['tpo_name'] ?? ''),
            'tpo_email'                 => trim($_POST['tpo_email'] ?? ''),
            'tpo_phone'                 => trim($_POST['tpo_phone'] ?? ''),
            'placement_record_summary'  => trim($_POST['placement_record_summary'] ?? ''),
        ];

        if (!empty($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $fileCheck = Validator::validateFile($_FILES['logo'], 'image');
            if ($fileCheck === true) {
                $path = Validator::moveUploadedFile($_FILES['logo'], 'logos');
                if ($path) { $profileData['logo_path'] = $path; }
            }
        }

        db()->update('college_profiles', $profileData, 'user_id = ?', [$userId]);
        flash('success', 'College profile updated.');
        redirect('/college/profile');
    }

    public function students(): void
    {
        $collegeProfileId = (int) db()->fetchColumn("SELECT id FROM college_profiles WHERE user_id = ?", [Auth::id()]);

        $students = db()->fetchAll(
            "SELECT u.id, u.name, u.email, sp.education, d.name AS department_name
             FROM student_profiles sp
             JOIN users u ON u.id = sp.user_id
             LEFT JOIN departments d ON d.id = sp.department_id
             WHERE sp.college_id = ?
             ORDER BY u.name ASC",
            [$collegeProfileId]
        );

        view('colleges/students', [
            'pageTitle' => 'Registered Students Roster',
            'students'  => $students,
        ]);
    }

    /**
     * POST /college/students/import — Bulk CSV Import of Students
     */
    public function importStudents(): void
    {
        if (empty($_FILES['student_csv']) || $_FILES['student_csv']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Please upload a valid CSV file.');
            redirect('/college/students');
        }

        $file = $_FILES['student_csv']['tmp_name'];
        $handle = fopen($file, 'r');
        if (!$handle) {
            flash('error', 'Could not open uploaded CSV.');
            redirect('/college/students');
        }

        // Read header line (name, email, password, department_code)
        $header = fgetcsv($handle);
        $importedCount = 0;
        $errorCount = 0;

        $db = db();
        $studentRoleId    = (int) $db->fetchColumn("SELECT id FROM roles WHERE name = 'student'");
        $collegeProfileId = (int) $db->fetchColumn("SELECT id FROM college_profiles WHERE user_id = ?", [Auth::id()]);

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) < 2) continue;

            $name     = trim($data[0]);
            $email    = strtolower(trim($data[1]));
            $password = !empty($data[2]) ? trim($data[2]) : 'Student@123';
            $deptCode = !empty($data[3]) ? strtoupper(trim($data[3])) : '';

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorCount++;
                continue;
            }

            // Check if email exists
            $exists = $db->fetchColumn("SELECT COUNT(*) FROM users WHERE email = ?", [$email]);
            if ($exists) {
                $errorCount++;
                continue;
            }

            $deptId = null;
            if ($deptCode) {
                $deptId = $db->fetchColumn("SELECT id FROM departments WHERE code = ?", [$deptCode]);
            }

            $db->beginTransaction();
            try {
                $userId = $db->insert('users', [
                    'name'          => $name ?: 'Student',
                    'email'         => $email,
                    'password_hash' => Auth::hashPassword($password),
                    'role_id'       => $studentRoleId,
                    'status'        => 'active',
                ]);

                $db->insert('student_profiles', [
                    'user_id'       => $userId,
                    'college_id'    => $collegeProfileId ?: null,
                    'department_id' => $deptId ?: null,
                ]);

                $db->commit();
                $importedCount++;
            } catch (Throwable $e) {
                $db->rollBack();
                $errorCount++;
            }
        }

        fclose($handle);

        flash('success', "Bulk import complete! Successfully added {$importedCount} student(s)." . ($errorCount > 0 ? " ({$errorCount} skipped/duplicates)" : ""));
        redirect('/college/students');
    }
}
