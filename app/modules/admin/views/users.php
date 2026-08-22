<?php
$pageTitle = $pageTitle ?? 'User Management';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-6xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
            <p class="text-sm text-gray-500 mt-1">Manage accounts, filter by role, and suspend/activate users</p>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-6">
            <form action="/admin/users" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name or email..."
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm outline-none">
                <select name="role" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                    <option value="">All Roles</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= e($r['name']) ?>" <?= $roleFilter === $r['name'] ? 'selected' : '' ?>><?= ucfirst(e($r['name'])) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700">Search</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase">
                        <th class="px-6 py-3 text-left">User</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-center">Role</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php foreach ($users as $u): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-900"><?= e($u['name']) ?></td>
                        <td class="px-6 py-4 text-gray-600"><?= e($u['email']) ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-primary-50 text-primary-700">
                                <?= ucfirst(e($u['role_name'])) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full <?= $u['status'] === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' ?>">
                                <?= ucfirst(e($u['status'])) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <?php if ($u['role_name'] !== 'admin'): ?>
                                <form action="/admin/users/<?= $u['id'] ?>/status" method="POST" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'suspended' : 'active' ?>">
                                    <button type="submit" class="text-xs font-semibold text-primary-600 hover:underline">
                                        <?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
