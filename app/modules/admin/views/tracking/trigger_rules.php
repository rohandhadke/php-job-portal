<?php
$pageTitle = $pageTitle ?? 'Trigger Rules';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<div class="flex min-h-[calc(100vh-4rem)]">
    <?php include BASE_PATH . '/app/shared/layouts/sidebar_admin.php'; ?>

    <main class="flex-1 p-6 lg:p-8 max-w-5xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Trigger Rules Configuration</h1>
                <p class="text-sm text-gray-500 mt-1">Configure threshold rules that trigger admin notifications on specific user actions</p>
            </div>
            <a href="/admin/tracking" class="text-sm font-medium text-gray-600 hover:text-gray-900">← Back to Heatmap</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Rule Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Event / Entity</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Threshold</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Time Window</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($rules as $rule): ?>
                    <tr class="hover:bg-gray-50" id="rule-row-<?= $rule['id'] ?>">
                        <!-- View Mode -->
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900 rule-view-<?= $rule['id'] ?>"><?= e($rule['name']) ?></td>
                        <td class="px-6 py-4 text-xs text-gray-600 rule-view-<?= $rule['id'] ?>">
                            <span class="font-bold text-primary-700"><?= e($rule['event_type']) ?></span>
                            <?php if ($rule['entity_type']): ?> (<?= e($rule['entity_type']) ?>)<?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-900 font-bold rule-view-<?= $rule['id'] ?>"><?= $rule['threshold'] ?> event(s)</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500 rule-view-<?= $rule['id'] ?>">
                            <?= $rule['time_window_hours'] ? $rule['time_window_hours'] . ' hours' : 'Instant (No window)' ?>
                        </td>
                        <td class="px-6 py-4 text-center rule-view-<?= $rule['id'] ?>">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full <?= $rule['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' ?>">
                                <?= $rule['is_active'] ? 'Active' : 'Disabled' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right rule-view-<?= $rule['id'] ?>">
                            <button onclick="toggleRuleEdit(<?= $rule['id'] ?>)" class="text-sm font-medium text-primary-600 hover:underline">Edit Rule</button>
                        </td>

                        <!-- Edit Mode (hidden) -->
                        <td colspan="6" class="px-6 py-4 hidden rule-edit-<?= $rule['id'] ?>">
                            <form action="/admin/trigger-rules/<?= $rule['id'] ?>/update" method="POST" class="space-y-4">
                                <?= csrf_field() ?>
                                <h4 class="font-bold text-sm text-gray-900">Editing: <?= e($rule['name']) ?></h4>
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Threshold (Count)</label>
                                        <input type="number" name="threshold" value="<?= $rule['threshold'] ?>" min="1" required
                                               class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm outline-none focus:ring-2 focus:ring-primary-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Window (Hours)</label>
                                        <input type="number" name="time_window_hours" value="<?= $rule['time_window_hours'] ?>" min="0" placeholder="Empty = Instant"
                                               class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm outline-none focus:ring-2 focus:ring-primary-500">
                                    </div>
                                    <div class="flex items-center gap-2 pt-5">
                                        <input type="checkbox" name="is_active" value="1" <?= $rule['is_active'] ? 'checked' : '' ?> id="act-<?= $rule['id'] ?>" class="rounded text-primary-600">
                                        <label for="act-<?= $rule['id'] ?>" class="text-xs font-semibold text-gray-700">Active Rule</label>
                                    </div>
                                    <div class="flex items-center gap-2 pt-5">
                                        <input type="checkbox" name="notify_admin" value="1" <?= $rule['notify_admin'] ? 'checked' : '' ?> id="notif-<?= $rule['id'] ?>" class="rounded text-primary-600">
                                        <label for="notif-<?= $rule['id'] ?>" class="text-xs font-semibold text-gray-700">Notify Admin</label>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                                    <button type="button" onclick="toggleRuleEdit(<?= $rule['id'] ?>)" class="px-3 py-1.5 text-xs text-gray-600 rounded border hover:bg-gray-100">Cancel</button>
                                    <button type="submit" class="px-4 py-1.5 text-xs bg-primary-600 text-white font-medium rounded hover:bg-primary-700">Save Rule</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
function toggleRuleEdit(id) {
    document.querySelectorAll('.rule-view-' + id).forEach(el => el.classList.toggle('hidden'));
    document.querySelectorAll('.rule-edit-' + id).forEach(el => el.classList.toggle('hidden'));
}
</script>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
