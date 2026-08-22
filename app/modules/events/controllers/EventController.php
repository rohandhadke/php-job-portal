<?php
/**
 * EventController — Public campus events, student registration, college event creation
 */

require_once BASE_PATH . '/app/modules/events/models/Event.php';

class EventController
{
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $filters = ['q' => trim($_GET['q'] ?? '')];

        $result = Event::search($filters, $page);

        view('events/index', [
            'pageTitle'  => 'College Events & Seminars',
            'events'     => $result['data'],
            'pagination' => $result,
            'filters'    => $filters,
        ]);
    }

    public function show(string $id): void
    {
        $event = Event::find((int) $id);
        if (!$event || $event['status'] !== 'active') {
            http_response_code(404);
            require BASE_PATH . '/app/shared/errors/404.php';
            exit;
        }

        $isRegistered = Auth::check() && Auth::isStudent() ? Event::isRegistered((int) $id, Auth::id()) : false;

        if (Auth::check()) {
            ActivityLogger::log(Auth::id(), 'view', 'event', (int) $id);
        }

        view('events/show', [
            'pageTitle'    => $event['title'],
            'event'        => $event,
            'isRegistered' => $isRegistered,
        ]);
    }

    public function register(string $id): void
    {
        $event = Event::find((int) $id);
        if (!$event || $event['status'] !== 'active') {
            flash('error', 'Event is unavailable.');
            redirect('/events');
        }

        if (Event::isRegistered((int) $id, Auth::id())) {
            flash('error', 'You are already registered.');
            redirect("/events/{$id}");
        }

        Event::register((int) $id, Auth::id());

        ActivityLogger::log(Auth::id(), 'register', 'event', (int) $id);

        flash('success', 'Registered successfully for the event!');
        redirect("/events/{$id}");
    }

    public function create(): void
    {
        view('events/create', [
            'pageTitle' => 'Post College Event',
        ]);
    }

    public function store(): void
    {
        $v = new Validator($_POST, [
            'title'       => 'required|min:5|max:200',
            'event_date'  => 'required|date',
            'location'    => 'required',
            'description' => 'required|min:20',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/college/events/create');
        }

        $organizerType = Auth::roleName() ?? 'college';
        if (!in_array($organizerType, ['college', 'institute', 'employer'])) {
            $organizerType = 'college';
        }

        $startDate = $_POST['event_date'] . ' 09:00:00';
        $endDate   = $_POST['event_date'] . ' 17:00:00';

        $eventId = Event::create([
            'organizer_id'   => Auth::id(),
            'organizer_type' => $organizerType,
            'title'          => trim($_POST['title']),
            'description'    => Validator::sanitizeHtml($_POST['description']),
            'start_at'       => $startDate,
            'end_at'         => $endDate,
            'venue'          => trim($_POST['location']),
            'status'         => 'active',
        ]);

        clear_old_input();
        flash('success', 'Event published successfully!');
        redirect('/events/' . $eventId);
    }
}
