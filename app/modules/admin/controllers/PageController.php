<?php
/**
 * Admin PageController — CMS Pages Management & Contact Messages Viewer
 */
class PageController
{
    public function index(): void
    {
        $pages = db()->fetchAll("SELECT * FROM cms_pages ORDER BY title ASC");

        view('admin/pages/index', [
            'pageTitle' => 'CMS Pages Management',
            'pages'     => $pages,
        ]);
    }

    public function edit(string $id): void
    {
        $page = db()->fetch("SELECT * FROM cms_pages WHERE id = ?", [(int) $id]);
        if (!$page) {
            flash('error', 'Page not found.');
            redirect('/admin/pages');
        }

        view('admin/pages/edit', [
            'pageTitle' => 'Edit CMS Page: ' . $page['title'],
            'page'      => $page,
        ]);
    }

    public function update(string $id): void
    {
        $pageId = (int) $id;

        $v = new Validator($_POST, [
            'title'   => 'required|min:2|max:200',
            'content' => 'required',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect("/admin/pages/{$pageId}/edit");
        }

        db()->update('cms_pages', [
            'title'      => trim($_POST['title']),
            'content'    => Validator::sanitizeHtml($_POST['content']),
            'status'     => $_POST['status'] ?? 'published',
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$pageId]);

        clear_old_input();
        flash('success', 'CMS page updated successfully.');
        redirect('/admin/pages');
    }

    public function messages(): void
    {
        $messages = db()->fetchAll("SELECT * FROM contact_messages ORDER BY created_at DESC");

        view('admin/pages/messages', [
            'pageTitle' => 'Contact Form Submissions',
            'messages'  => $messages,
        ]);
    }

    public function updateMessageStatus(string $id): void
    {
        $msgId = (int) $id;
        $status = $_POST['status'] ?? 'read';

        db()->update('contact_messages', ['status' => $status], 'id = ?', [$msgId]);

        flash('success', 'Message status updated.');
        redirect('/admin/messages');
    }
}
