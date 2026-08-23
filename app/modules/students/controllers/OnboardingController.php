<?php
/**
 * OnboardingController — Phased Multi-Step Student Profile Builder
 * 
 * Guides students through 4 intuitive, bite-sized phases:
 *  Phase 1: Personal, Phone & AICTE College Selection
 *  Phase 2: Academic & Education Records
 *  Phase 3: Work Experience, Internships & Technical Projects
 *  Phase 4: Skills, Certifications, Links & Resume
 */
class OnboardingController
{
    /**
     * GET /student/onboarding — Render Wizard
     */
    public function show(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db = db();
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [Auth::id()]);
        $profile = $db->fetch("SELECT * FROM student_profiles WHERE user_id = ?", [Auth::id()]);

        if (!$profile) {
            $db->insert('student_profiles', ['user_id' => Auth::id()]);
            $profile = $db->fetch("SELECT * FROM student_profiles WHERE user_id = ?", [Auth::id()]);
        }

        // Fetch AICTE / Top colleges for datalist autocomplete
        $colleges = $db->fetchAll("SELECT * FROM colleges ORDER BY name ASC");
        $departments = $db->fetchAll("SELECT * FROM departments ORDER BY name ASC");

        // Fetch user's career records
        $educations = $db->fetchAll("SELECT * FROM student_educations WHERE student_id = ? ORDER BY id DESC", [Auth::id()]);
        $experiences = $db->fetchAll("SELECT * FROM student_experiences WHERE student_id = ? ORDER BY id DESC", [Auth::id()]);
        $projects = $db->fetchAll("SELECT * FROM student_projects WHERE student_id = ? ORDER BY id DESC", [Auth::id()]);
        $certifications = $db->fetchAll("SELECT * FROM student_certifications WHERE student_id = ? ORDER BY id DESC", [Auth::id()]);

        view('students/onboarding', [
            'pageTitle'      => 'Student Career Profile Setup',
            'user'           => $user,
            'profile'        => $profile,
            'colleges'       => $colleges,
            'departments'    => $departments,
            'educations'     => $educations,
            'experiences'    => $experiences,
            'projects'       => $projects,
            'certifications' => $certifications,
            'currentPhase'   => (int) ($profile['onboarding_phase'] ?? 1),
        ]);
    }

    /**
     * POST /student/onboarding/phase1 — Personal, Phone & AICTE College
     */
    public function savePhase1(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db = db();
        $name          = trim($_POST['name'] ?? '');
        $phone         = trim($_POST['phone'] ?? '');
        $collegeName   = trim($_POST['college_name'] ?? '');
        $departmentId  = !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null;
        $headline      = trim($_POST['headline'] ?? '');
        $location      = trim($_POST['location'] ?? '');
        $graduationYear= !empty($_POST['graduation_year']) ? (int) $_POST['graduation_year'] : null;

        // Try matching college in master table
        $collegeRecord = null;
        if (!empty($collegeName)) {
            $collegeRecord = $db->fetch("SELECT * FROM colleges WHERE name = ? LIMIT 1", [$collegeName]);
        }

        // Update users table
        $db->update('users', [
            'name'         => $name ?: Auth::user()['name'],
            'phone'        => $phone,
            'college_name' => $collegeName,
            'college_id'   => $collegeRecord['id'] ?? null,
        ], 'id = ?', [Auth::id()]);

        // Update student_profiles table
        $db->update('student_profiles', [
            'headline'         => $headline,
            'department_id'    => $departmentId,
            'location'         => $location,
            'graduation_year'  => $graduationYear,
            'onboarding_phase' => 2,
        ], 'user_id = ?', [Auth::id()]);

        if (isAjax()) { jsonResponse(['success' => true, 'next_phase' => 2]); }
        flash('success', 'Phase 1 saved successfully! Now let\'s add your education.');
        redirect('/student/onboarding?phase=2');
    }

    /**
     * POST /student/onboarding/phase2 — Add Education Record
     */
    public function savePhase2(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db = db();
        $degree      = trim($_POST['degree'] ?? '');
        $field       = trim($_POST['field_of_study'] ?? '');
        $institution = trim($_POST['institution_name'] ?? '');
        $startYear   = !empty($_POST['start_year']) ? (int) $_POST['start_year'] : null;
        $endYear     = !empty($_POST['end_year']) ? (int) $_POST['end_year'] : null;
        $grade       = trim($_POST['grade_or_cgpa'] ?? '');

        if (!empty($degree) && !empty($institution)) {
            $db->insert('student_educations', [
                'student_id'       => Auth::id(),
                'degree'           => $degree,
                'field_of_study'   => $field ?: 'Technical Studies',
                'institution_name' => $institution,
                'start_year'       => $startYear,
                'end_year'         => $endYear,
                'grade_or_cgpa'    => $grade,
            ]);

            // Update primary CGPA in profile
            if (!empty($grade)) {
                $db->update('student_profiles', ['cgpa' => $grade], 'user_id = ?', [Auth::id()]);
            }
        }

        $db->update('student_profiles', ['onboarding_phase' => 3], 'user_id = ?', [Auth::id()]);

        if (isAjax()) { jsonResponse(['success' => true, 'next_phase' => 3]); }
        flash('success', 'Academic records updated! Next, add any internships or technical projects.');
        redirect('/student/onboarding?phase=3');
    }

    /**
     * POST /student/onboarding/phase3 — Work Experience & Projects
     */
    public function savePhase3(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db = db();
        
        // Handle adding a Project
        $projTitle = trim($_POST['project_title'] ?? '');
        if (!empty($projTitle)) {
            $db->insert('student_projects', [
                'student_id'  => Auth::id(),
                'title'       => $projTitle,
                'tech_stack'  => trim($_POST['project_tech_stack'] ?? ''),
                'project_url' => trim($_POST['project_url'] ?? ''),
                'github_url'  => trim($_POST['github_url'] ?? ''),
                'description' => trim($_POST['project_description'] ?? ''),
            ]);
        }

        // Handle adding an Experience / Internship
        $expTitle = trim($_POST['exp_job_title'] ?? '');
        $expCompany = trim($_POST['exp_company_name'] ?? '');
        if (!empty($expTitle) && !empty($expCompany)) {
            $db->insert('student_experiences', [
                'student_id'      => Auth::id(),
                'job_title'       => $expTitle,
                'company_name'    => $expCompany,
                'employment_type' => $_POST['employment_type'] ?? 'Internship',
                'location'        => trim($_POST['exp_location'] ?? ''),
                'description'     => trim($_POST['exp_description'] ?? ''),
            ]);
        }

        $db->update('student_profiles', ['onboarding_phase' => 4], 'user_id = ?', [Auth::id()]);

        if (isAjax()) { jsonResponse(['success' => true, 'next_phase' => 4]); }
        flash('success', 'Projects & Experience saved! Final phase: skills, certifications & resume.');
        redirect('/student/onboarding?phase=4');
    }

    /**
     * POST /student/onboarding/phase4 — Skills, Certifications, Socials & Resume
     */
    public function savePhase4(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db = db();
        $skills      = trim($_POST['skills'] ?? '');
        $bio         = trim($_POST['bio'] ?? '');
        $githubUrl   = trim($_POST['github_url'] ?? '');
        $linkedinUrl = trim($_POST['linkedin_url'] ?? '');
        $portfolioUrl= trim($_POST['portfolio_url'] ?? '');

        $updateData = [
            'skills'           => $skills,
            'bio'              => $bio,
            'github_url'       => $githubUrl,
            'linkedin_url'     => $linkedinUrl,
            'portfolio_url'    => $portfolioUrl,
            'is_onboarded'     => 1,
            'onboarding_phase' => 4,
        ];

        // Resume file upload
        if (!empty($_FILES['resume']['name']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $allowedExts = ['pdf', 'doc', 'docx'];
            $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $allowedExts)) {
                $uploadDir = BASE_PATH . '/public/uploads/resumes';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $filename = 'resume_' . Auth::id() . '_' . time() . '.' . $ext;
                $dest = $uploadDir . '/' . $filename;

                if (move_uploaded_file($_FILES['resume']['tmp_name'], $dest)) {
                    $updateData['resume_path'] = 'resumes/' . $filename;
                }
            }
        }

        // Add Certification if provided
        $certTitle = trim($_POST['cert_title'] ?? '');
        $certOrg   = trim($_POST['cert_issuing_org'] ?? '');
        if (!empty($certTitle) && !empty($certOrg)) {
            $db->insert('student_certifications', [
                'student_id'     => Auth::id(),
                'title'          => $certTitle,
                'issuing_org'    => $certOrg,
                'credential_url' => trim($_POST['cert_url'] ?? ''),
            ]);
        }

        $db->update('student_profiles', $updateData, 'user_id = ?', [Auth::id()]);

        if (isAjax()) { jsonResponse(['success' => true, 'redirect' => '/student/dashboard']); }
        flash('success', '🎉 Your profile is now 100% complete and ready for recruiters!');
        redirect('/student/dashboard');
    }

    /**
     * POST /student/onboarding/delete-item
     */
    public function deleteItem(): void
    {
        Middleware::handle(['auth', 'role:student']);

        $db    = db();
        $type  = $_POST['type'] ?? '';
        $id    = (int) ($_POST['id'] ?? 0);

        if ($type === 'education') {
            $db->delete('student_educations', 'id = ? AND student_id = ?', [$id, Auth::id()]);
        } elseif ($type === 'experience') {
            $db->delete('student_experiences', 'id = ? AND student_id = ?', [$id, Auth::id()]);
        } elseif ($type === 'project') {
            $db->delete('student_projects', 'id = ? AND student_id = ?', [$id, Auth::id()]);
        } elseif ($type === 'certification') {
            $db->delete('student_certifications', 'id = ? AND student_id = ?', [$id, Auth::id()]);
        }

        if (isAjax()) { jsonResponse(['success' => true]); }
        flash('success', 'Item removed.');
        back();
    }
}
