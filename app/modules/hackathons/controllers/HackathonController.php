<?php
/**
 * HackathonController — Public hackathons, registration, and submission
 */

require_once BASE_PATH . '/app/modules/hackathons/models/Hackathon.php';

class HackathonController
{
    /**
     * GET /hackathons — Public hackathons list
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $filters = ['q' => trim($_GET['q'] ?? '')];

        $result = Hackathon::search($filters, $page);

        view('hackathons/index', [
            'pageTitle'  => 'Hackathons & Coding Competitions',
            'hackathons' => $result['data'],
            'pagination' => $result,
            'filters'    => $filters,
        ]);
    }

    /**
     * GET /hackathons/{id} — Detail page & submission status
     */
    public function show(string $id): void
    {
        $hackathon = Hackathon::find((int) $id);
        if (!$hackathon || $hackathon['status'] !== 'active') {
            http_response_code(404);
            require BASE_PATH . '/app/shared/errors/404.php';
            exit;
        }

        $isRegistered = Auth::check() && Auth::isStudent() ? Hackathon::isRegistered((int) $id, Auth::id()) : false;
        $submission   = Auth::check() && Auth::isStudent() ? Hackathon::getSubmission((int) $id, Auth::id()) : null;

        if (Auth::check()) {
            ActivityLogger::log(Auth::id(), 'view', 'hackathon', (int) $id);
        }

        view('hackathons/show', [
            'pageTitle'    => $hackathon['title'],
            'hackathon'    => $hackathon,
            'isRegistered' => $isRegistered,
            'submission'   => $submission,
        ]);
    }

    /**
     * POST /hackathons/{id}/register — Student registers for hackathon
     */
    public function register(string $id): void
    {
        $hackathon = Hackathon::find((int) $id);
        if (!$hackathon || $hackathon['status'] !== 'active') {
            flash('error', 'Hackathon is unavailable.');
            redirect('/hackathons');
        }

        if (Hackathon::isRegistered((int) $id, Auth::id())) {
            flash('error', 'You are already registered.');
            redirect("/hackathons/{$id}");
        }

        $teamName = trim($_POST['team_name'] ?? '');
        Hackathon::register((int) $id, Auth::id(), $teamName ?: null);

        ActivityLogger::log(Auth::id(), 'register', 'hackathon', (int) $id);

        flash('success', 'Registration successful! Build and submit your project before the deadline.');
        redirect("/hackathons/{$id}");
    }

    /**
     * POST /hackathons/{id}/submit — Submit project repository
     */
    public function submit(string $id): void
    {
        $hackathon = Hackathon::find((int) $id);
        if (!$hackathon || $hackathon['status'] !== 'active') {
            flash('error', 'Hackathon is closed.');
            redirect('/hackathons');
        }

        if (!Hackathon::isRegistered((int) $id, Auth::id())) {
            flash('error', 'You must be registered to submit a project.');
            redirect("/hackathons/{$id}");
        }

        $v = new Validator($_POST, [
            'title'    => 'required|min:3|max:200',
            'repo_url' => 'required|url',
        ]);

        if ($v->fails()) {
            flash('error', $v->firstError());
            redirect("/hackathons/{$id}");
        }

        Hackathon::submitProject(
            (int) $id,
            Auth::id(),
            trim($_POST['title']),
            trim($_POST['repo_url']),
            trim($_POST['demo_url'] ?? ''),
            trim($_POST['description'] ?? '')
        );

        ActivityLogger::log(Auth::id(), 'submit', 'hackathon', (int) $id);

        flash('success', 'Project submission recorded! Good luck!');
        redirect("/hackathons/{$id}");
    }
}
