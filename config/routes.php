<?php
/**
 * Route Definitions
 * 
 * All application routes are registered here.
 * $router is created in public/index.php before this file is included.
 *
 * Handler format: 'module.ControllerName@action'
 * Middleware:     'auth', 'guest', 'role:admin', 'role:admin|employer'
 */

// ─── Public Pages ───────────────────────────────────────────
$router->get('/', 'pages.PageController@home');
$router->get('/page/{slug}', 'pages.PageController@show');

// ─── Auth (guests only for login/register) ──────────────────
// Candidate / Student Auth
$router->get('/login', 'auth.AuthController@loginForm', ['guest']);
$router->post('/login', 'auth.AuthController@login', ['guest']);
$router->get('/register', 'auth.AuthController@registerForm', ['guest']);
$router->post('/register', 'auth.AuthController@register', ['guest']);
$router->get('/register/verify-otp', 'auth.AuthController@verifyOtpForm', ['guest']);
$router->post('/register/verify-otp', 'auth.AuthController@verifyOtp', ['guest']);
$router->get('/register/resend-otp', 'auth.AuthController@resendOtp', ['guest']);

// Google One-Click OAuth
$router->get('/auth/google', 'auth.GoogleAuthController@redirect');
$router->get('/auth/google/callback', 'auth.GoogleAuthController@callback');

// Secure Admin Gateway
$router->get('/admin/login', 'auth.AuthController@adminLoginForm', ['guest']);
$router->post('/admin/login', 'auth.AuthController@adminLogin', ['guest']);

// College Placement Portal
$router->get('/college/login', 'auth.AuthController@collegeLoginForm', ['guest']);
$router->post('/college/login', 'auth.AuthController@collegeLogin', ['guest']);

// Employer / Recruiter Hub
$router->get('/employer/login', 'auth.AuthController@employerLoginForm', ['guest']);
$router->post('/employer/login', 'auth.AuthController@employerLogin', ['guest']);
$router->get('/employer/register', 'auth.AuthController@employerRegisterForm', ['guest']);
$router->post('/employer/register', 'auth.AuthController@employerRegister', ['guest']);

$router->get('/logout', 'auth.AuthController@logout', ['auth']);

// ─── Dashboard (redirects based on role) ────────────────────
$router->get('/dashboard', 'auth.AuthController@dashboard', ['auth']);

// ─── Student Routes ─────────────────────────────────────────
$router->group(['auth', 'role:student'], function($router) {
    $router->get('/student/dashboard', 'students.StudentController@dashboard');
    $router->get('/student/profile', 'students.StudentController@profile');
    $router->post('/student/profile', 'students.StudentController@updateProfile');
    $router->post('/student/profile/add-education', 'students.StudentController@addEducation');
    $router->post('/student/profile/delete-education', 'students.StudentController@deleteEducation');
    $router->post('/student/profile/add-project', 'students.StudentController@addProject');
    $router->post('/student/profile/delete-project', 'students.StudentController@deleteProject');
    $router->post('/student/profile/add-experience', 'students.StudentController@addExperience');
    $router->post('/student/profile/delete-experience', 'students.StudentController@deleteExperience');
    $router->post('/student/profile/add-certification', 'students.StudentController@addCertification');
    $router->post('/student/profile/delete-certification', 'students.StudentController@deleteCertification');
    $router->get('/student/applications', 'students.StudentController@applications');
    $router->get('/student/saved-jobs', 'students.StudentController@savedJobs');
    $router->get('/student/notifications', 'students.StudentController@notifications');
});

// ─── Employer Dashboard & Profile ───────────────────────────
$router->group(['auth', 'role:employer'], function($router) {
    $router->get('/employer/dashboard', 'employers.EmployerController@dashboard');
    $router->get('/employer/profile', 'employers.EmployerController@profile');
    $router->post('/employer/profile', 'employers.EmployerController@updateProfile');
});

// ─── Employer & Admin Job & Candidate Management Routes ──────
$router->group(['auth', 'role:admin|employer'], function($router) {
    $router->get('/employer/jobs', 'employers.EmployerController@jobs');
    $router->get('/employer/jobs/create', 'jobs.JobController@create');
    $router->post('/employer/jobs/store', 'jobs.JobController@store');
    $router->get('/employer/jobs/{id}/edit', 'jobs.JobController@edit');
    $router->post('/employer/jobs/{id}/update', 'jobs.JobController@update');
    $router->get('/employer/jobs/{id}/applicants', 'jobs.ApplicationController@index');
    $router->post('/employer/applications/{id}/status', 'jobs.ApplicationController@updateStatus');

    // Recruiter Candidate Discovery & Engagement
    $router->get('/employer/candidates', 'employers.EmployerController@candidates');
    $router->get('/employer/candidates/{id}', 'employers.EmployerController@candidateDetail');
    $router->post('/employer/candidates/{id}/invite', 'employers.EmployerController@inviteCandidate');
});

// ─── Shareable Candidate Public Profiles ────────────────────
$router->get('/profile/{id}', 'students.StudentController@publicProfile');
$router->get('/candidate/{id}', 'students.StudentController@publicProfile');

// ─── Jobs (public browsing) ─────────────────────────────────
$router->get('/jobs', 'jobs.JobController@index');
$router->get('/jobs/{id}', 'jobs.JobController@show');
$router->post('/jobs/{id}/apply', 'jobs.JobController@apply', ['auth', 'role:student']);
$router->post('/jobs/{id}/save', 'jobs.JobController@save', ['auth', 'role:student']);
$router->post('/jobs/{id}/unsave', 'jobs.JobController@unsave', ['auth', 'role:student']);

// ─── Hackathons (public browsing) ───────────────────────────
$router->get('/hackathons', 'hackathons.HackathonController@index');
$router->get('/hackathons/{id}', 'hackathons.HackathonController@show');
$router->post('/hackathons/{id}/register', 'hackathons.HackathonController@register', ['auth', 'role:student']);
$router->post('/hackathons/{id}/submit', 'hackathons.HackathonController@submit', ['auth', 'role:student']);

// ─── Events (public browsing) ───────────────────────────────
$router->get('/events', 'events.EventController@index');
$router->get('/events/{id}', 'events.EventController@show');
$router->post('/events/{id}/register', 'events.EventController@register', ['auth', 'role:student']);

// ─── Courses (public browsing) ──────────────────────────────
$router->get('/courses', 'courses.CourseController@index');
$router->get('/courses/{id}', 'courses.CourseController@show');
$router->post('/courses/{id}/enroll', 'courses.CourseController@enroll', ['auth', 'role:student']);

// ─── College Routes ─────────────────────────────────────────
$router->group(['auth', 'role:college'], function($router) {
    $router->get('/college/dashboard', 'colleges.CollegeController@dashboard');
    $router->get('/college/profile', 'colleges.CollegeController@profile');
    $router->post('/college/profile', 'colleges.CollegeController@updateProfile');
    $router->get('/college/students', 'colleges.CollegeController@students');
    $router->post('/college/students/import', 'colleges.CollegeController@importStudents');
    $router->get('/college/events/create', 'events.EventController@create');
    $router->post('/college/events/store', 'events.EventController@store');
});

// ─── Institute Routes ───────────────────────────────────────
$router->group(['auth', 'role:institute'], function($router) {
    $router->get('/institute/dashboard', 'institutes.InstituteController@dashboard');
    $router->get('/institute/profile', 'institutes.InstituteController@profile');
    $router->post('/institute/profile', 'institutes.InstituteController@updateProfile');
    $router->get('/institute/courses', 'institutes.InstituteController@courses');
    $router->get('/institute/courses/create', 'courses.CourseController@create');
    $router->post('/institute/courses/store', 'courses.CourseController@store');
});

// ─── Payment / Razorpay ─────────────────────────────────────
$router->post('/payment/create-order', 'jobs.PaymentController@createOrder', ['auth', 'role:employer']);
$router->post('/payment/verify', 'jobs.PaymentController@verify', ['auth', 'role:employer']);
$router->post('/webhook/razorpay', 'jobs.PaymentController@webhook');  // No auth — Razorpay server-to-server

// ─── Notifications API (AJAX polling) ───────────────────────
$router->get('/api/notifications', 'auth.NotificationApiController@userBell', ['auth']);
$router->post('/api/notifications/{id}/read', 'auth.NotificationApiController@markRead', ['auth']);
$router->post('/api/notifications/read-all', 'auth.NotificationApiController@markAllRead', ['auth']);
$router->get('/api/admin/notifications', 'admin.NotificationApiController@adminBell', ['auth', 'role:admin']);
$router->post('/api/admin/notifications/read-all', 'admin.NotificationApiController@markAllRead', ['auth', 'role:admin']);

// ─── Contact Form ───────────────────────────────────────────
$router->get('/contact', 'pages.ContactController@showForm');
$router->post('/contact', 'pages.ContactController@submit');

// ─── Admin Routes ───────────────────────────────────────────
$router->group(['auth', 'role:admin'], function($router) {
    // Dashboard
    $router->get('/admin/dashboard', 'admin.DashboardController@index');

    // User management
    $router->get('/admin/users', 'admin.DashboardController@users');
    $router->post('/admin/users/{id}/status', 'admin.DashboardController@updateUserStatus');

    // Approvals queue
    $router->get('/admin/approvals', 'admin.DashboardController@approvals');
    $router->post('/admin/approvals/{type}/{id}/approve', 'admin.DashboardController@approve');
    $router->post('/admin/approvals/{type}/{id}/reject', 'admin.DashboardController@reject');

    // Interest tracking dashboard
    $router->get('/admin/tracking', 'admin.TrackingController@index');
    $router->get('/admin/tracking/user/{id}', 'admin.TrackingController@userTimeline');
    $router->get('/admin/tracking/segments', 'admin.TrackingController@segments');

    // Job listing plans (CRUD)
    $router->get('/admin/plans', 'admin.PlanController@index');
    $router->get('/admin/plans/create', 'admin.PlanController@create');
    $router->post('/admin/plans/store', 'admin.PlanController@store');
    $router->get('/admin/plans/{id}/edit', 'admin.PlanController@edit');
    $router->post('/admin/plans/{id}/update', 'admin.PlanController@update');
    $router->post('/admin/plans/{id}/toggle', 'admin.PlanController@toggleActive');

    // Departments management
    $router->get('/admin/departments', 'departments.DepartmentController@index');
    $router->post('/admin/departments/store', 'departments.DepartmentController@store');
    $router->post('/admin/departments/{id}/update', 'departments.DepartmentController@update');
    $router->post('/admin/departments/{id}/delete', 'departments.DepartmentController@delete');

    // CMS pages
    $router->get('/admin/pages', 'admin.PageController@index');
    $router->get('/admin/pages/{id}/edit', 'admin.PageController@edit');
    $router->post('/admin/pages/{id}/update', 'admin.PageController@update');

    // Contact messages
    $router->get('/admin/messages', 'admin.PageController@messages');
    $router->post('/admin/messages/{id}/status', 'admin.PageController@updateMessageStatus');

    // Trigger rules
    $router->get('/admin/trigger-rules', 'admin.TrackingController@triggerRules');
    $router->post('/admin/trigger-rules/{id}/update', 'admin.TrackingController@updateTriggerRule');
});
