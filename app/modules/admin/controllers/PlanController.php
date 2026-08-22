<?php
/**
 * Admin PlanController — Manage Job Listing Pricing Plans
 */
class PlanController
{
    public function index(): void
    {
        $plans = db()->fetchAll("SELECT * FROM job_listing_plans ORDER BY price ASC");

        view('admin/plans/index', [
            'pageTitle' => 'Pricing Plans Management',
            'plans'     => $plans,
        ]);
    }

    public function create(): void
    {
        view('admin/plans/create', [
            'pageTitle' => 'Create Pricing Plan',
        ]);
    }

    public function store(): void
    {
        $v = new Validator($_POST, [
            'name'           => 'required|min:2|max:100',
            'price'          => 'required|numeric',
            'max_job_posts'  => 'required|integer|min:1',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect('/admin/plans/create');
        }

        db()->insert('job_listing_plans', [
            'name'          => trim($_POST['name']),
            'price'         => (float) $_POST['price'],
            'max_job_posts' => (int) $_POST['max_job_posts'],
            'is_featured'   => !empty($_POST['is_featured']) ? 1 : 0,
            'is_active'     => !empty($_POST['is_active']) ? 1 : 0,
        ]);

        clear_old_input();
        flash('success', 'Plan created successfully.');
        redirect('/admin/plans');
    }

    public function edit(string $id): void
    {
        $plan = db()->fetch("SELECT * FROM job_listing_plans WHERE id = ?", [(int) $id]);
        if (!$plan) {
            flash('error', 'Plan not found.');
            redirect('/admin/plans');
        }

        view('admin/plans/edit', [
            'pageTitle' => 'Edit Plan',
            'plan'      => $plan,
        ]);
    }

    public function update(string $id): void
    {
        $planId = (int) $id;
        $v = new Validator($_POST, [
            'name'           => 'required|min:2|max:100',
            'price'          => 'required|numeric',
            'max_job_posts'  => 'required|integer|min:1',
        ]);

        if ($v->fails()) {
            preserve_input();
            flash('error', $v->firstError());
            redirect("/admin/plans/{$planId}/edit");
        }

        db()->update('job_listing_plans', [
            'name'          => trim($_POST['name']),
            'price'         => (float) $_POST['price'],
            'max_job_posts' => (int) $_POST['max_job_posts'],
            'is_featured'   => !empty($_POST['is_featured']) ? 1 : 0,
            'is_active'     => !empty($_POST['is_active']) ? 1 : 0,
        ], 'id = ?', [$planId]);

        clear_old_input();
        flash('success', 'Plan updated successfully.');
        redirect('/admin/plans');
    }

    public function toggleActive(string $id): void
    {
        $planId = (int) $id;
        $plan = db()->fetch("SELECT is_active FROM job_listing_plans WHERE id = ?", [$planId]);
        if ($plan) {
            $newStatus = $plan['is_active'] ? 0 : 1;
            db()->update('job_listing_plans', ['is_active' => $newStatus], 'id = ?', [$planId]);
        }
        flash('success', 'Plan status updated.');
        redirect('/admin/plans');
    }
}
