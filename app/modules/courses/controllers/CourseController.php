<?php
/**
 * CourseController — Public course browsing, detail, student enrollment, institute course creation
 */

require_once BASE_PATH . '/app/modules/courses/models/Course.php';

class CourseController
{
    /**
     * GET /courses — Public course catalog
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filters = [
            'q'           => trim($_GET['q'] ?? ''),
            'category_id' => (int) ($_GET['category_id'] ?? 0),
        ];

        $result     = Course::search($filters, $page);
        $categories = db()->fetchAll("SELECT * FROM job_categories ORDER BY name");

        view('courses/index', [
            'pageTitle'   => 'Explore Courses',
            'courses'     => $result['data'],
            'pagination'  => $result,
            'filters'     => $filters,
            'categories'  => $categories,
        ]);
    }

    /**
     * GET /courses/{id} — Course details & study materials
     */
    public function show(string $id): void
    {
        $course = Course::find((int) $id);
        if (!$course || $course['status'] !== 'active') {
            http_response_code(404);
            require BASE_PATH . '/app/shared/errors/404.php';
            exit;
        }

        $isEnrolled     = Auth::check() && Auth::isStudent() ? Course::isEnrolled((int) $id, Auth::id()) : false;
        $studyMaterials = Course::getStudyMaterials((int) $id);

        // Log course view for interest tracking
        if (Auth::check()) {
            ActivityLogger::log(Auth::id(), 'view', 'course', (int) $id);
        }

        view('courses/show', [
            'pageTitle'      => $course['title'],
            'course'         => $course,
            'isEnrolled'     => $isEnrolled,
            'studyMaterials' => $studyMaterials,
        ]);
    }

    /**
     * POST /courses/{id}/enroll — Student enroll action
     */
    public function enroll(string $id): void
    {
        $course = Course::find((int) $id);
        if (!$course || $course['status'] !== 'active') {
            flash('error', 'Course is unavailable.');
            redirect('/courses');
        }

        if (Course::isEnrolled((int) $id, Auth::id())) {
            flash('error', 'You are already enrolled in this course.');
            redirect("/courses/{$id}");
        }

        Course::enroll((int) $id, Auth::id());

        // Interest tracking log
        ActivityLogger::log(Auth::id(), 'enroll', 'course', (int) $id);

        flash('success', 'Successfully enrolled! You now have access to study materials.');
        redirect("/courses/{$id}");
    }

    /**
     * GET /institute/courses/create — Form for institutes to post a course
     */
    public function create(): void
    {
        $categories = db()->fetchAll("SELECT * FROM job_categories ORDER BY name");

        view('courses/create', [
            'pageTitle'  => 'Create New Course',
            'categories' => $categories,
        ]);
    }

    /**
     * POST /institute/courses/store — Save course & study material
     */
    public function store(): void
    {
        $v = new Validator($_POST, [
            'title'       => 'required|min:5|max:200',
            'description' => 'required|min:20',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/institute/courses/create');
        }

        $courseId = Course::create([
            'institute_id' => Auth::id(),
            'title'        => trim($_POST['title']),
            'description'  => Validator::sanitizeHtml($_POST['description']),
            'duration'     => trim($_POST['duration'] ?? ''),
            'price'        => !empty($_POST['price']) ? (float) $_POST['price'] : 0.00,
            'category_id'  => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'status'       => 'active',
        ]);

        // Upload study material if provided
        if (!empty($_FILES['study_material']) && $_FILES['study_material']['error'] === UPLOAD_ERR_OK) {
            $fileCheck = Validator::validateFile($_FILES['study_material'], 'document');
            if ($fileCheck === true) {
                $filePath = Validator::moveUploadedFile($_FILES['study_material'], 'study_materials');
                if ($filePath) {
                    Course::addStudyMaterial(
                        (int) $courseId,
                        trim($_POST['material_title'] ?? 'Course Materials'),
                        $filePath,
                        pathinfo($_FILES['study_material']['name'], PATHINFO_EXTENSION)
                    );
                }
            }
        }

        clear_old_input();
        flash('success', 'Course created successfully!');
        redirect('/institute/courses');
    }
}
