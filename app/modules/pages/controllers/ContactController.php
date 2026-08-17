<?php
/**
 * ContactController — Contact form (public page + submission)
 */
class ContactController
{
    /**
     * GET /contact
     */
    public function showForm(): void
    {
        view('pages/contact', ['pageTitle' => 'Contact Us']);
    }

    /**
     * POST /contact
     */
    public function submit(): void
    {
        $v = new Validator($_POST, [
            'name'    => 'required|min:2|max:100',
            'email'   => 'required|email',
            'subject' => 'required|min:3|max:200',
            'message' => 'required|min:10|max:5000',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/contact');
        }

        // Save to contact_messages table
        db()->insert('contact_messages', [
            'name'    => trim($_POST['name']),
            'email'   => trim($_POST['email']),
            'subject' => trim($_POST['subject']),
            'message' => trim($_POST['message']),
            'status'  => 'unread',
        ]);

        // Email admin
        Mailer::sendContactNotification(
            $_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message']
        );

        clear_old_input();
        flash('success', 'Your message has been sent! We\'ll get back to you soon.');
        redirect('/contact');
    }
}
