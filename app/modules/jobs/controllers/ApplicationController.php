<?php
/**
 * ApplicationController — Employer manages applicants for a job
 */

require_once BASE_PATH . '/app/modules/jobs/models/Job.php';

class ApplicationController
{
    /**
     * GET /employer/jobs/{id}/applicants — View all applicants for a job
     */
    public function index(string $id): void
    {
        $job = Job::find((int) $id);
        if (!$job || $job['employer_id'] != Auth::id()) {
            flash('error', 'Job not found.');
            redirect('/employer/jobs');
        }

        $applicants = Job::getApplicants((int) $id);

        view('jobs/applicants', [
            'pageTitle'  => 'Applicants — ' . $job['title'],
            'job'        => $job,
            'applicants' => $applicants,
        ]);
    }

    /**
     * POST /employer/applications/{id}/status — Update applicant status
     */
    public function updateStatus(string $id): void
    {
        $app = db()->fetch(
            "SELECT ja.*, j.employer_id, j.title AS job_title
             FROM job_applications ja
             JOIN jobs j ON j.id = ja.job_id
             WHERE ja.id = ?",
            [(int) $id]
        );

        if (!$app || $app['employer_id'] != Auth::id()) {
            if (isAjax()) { jsonResponse(['error' => 'Not found'], 404); }
            flash('error', 'Application not found.');
            redirect('/employer/jobs');
        }

        $validStatuses = ['applied', 'shortlisted', 'interview', 'offer', 'rejected'];
        $newStatus = $_POST['status'] ?? '';

        if (!in_array($newStatus, $validStatuses)) {
            if (isAjax()) { jsonResponse(['error' => 'Invalid status'], 400); }
            flash('error', 'Invalid status.');
            back();
        }

        db()->update('job_applications', ['status' => $newStatus], 'id = ?', [(int) $id]);

        // Notify student about the status change
        NotificationService::applicationStatusChanged(
            $app['student_id'],
            $app['job_title'],
            $newStatus
        );

        if (isAjax()) {
            jsonResponse(['success' => true, 'status' => $newStatus]);
        }

        flash('success', 'Application status updated to ' . ucfirst($newStatus) . '.');
        back();
    }
}
