<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/event_helpers.php';

require_admin();

$pageTitle = 'Event Management';
$currentPage = 'events';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Your session expired. Please try again.');
        redirect(base_url('admin/events/index.php'));
    }

    $id = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'toggle_status') {
        $statement = db()->prepare(
            "UPDATE events
             SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END
             WHERE id = :id"
        );
        $statement->execute(['id' => $id]);
        flash_set('success', 'Event status updated.');
    }

    if ($action === 'toggle_featured') {
        $statement = db()->prepare(
            'UPDATE events SET is_featured = CASE WHEN is_featured = 1 THEN 0 ELSE 1 END WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        flash_set('success', 'Featured setting updated.');
    }

    redirect(base_url('admin/events/index.php'));
}

$events = db()
    ->query('SELECT * FROM events ORDER BY event_date DESC, created_at DESC')
    ->fetchAll();
$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">CMS</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Event Management</h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/events/create.php')); ?>">
                Create Event
            </a>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-8">
        <?php if ($flash): ?>
            <div class="mb-5 rounded-md border px-4 py-3 text-sm <?= e($flash['type'] === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800'); ?>">
                <?= e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <section class="rounded-lg border border-stone-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Event</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold">Location</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Featured</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($events === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="6">No events yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($events as $event): ?>
                            <?php $eventStatus = valid_event_status($event['status'] ?? 'active'); ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900"><?= e($event['title']); ?></p>
                                    <p class="mt-1 line-clamp-2 max-w-xl text-xs leading-5 text-stone-500"><?= e($event['description']); ?></p>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= e(format_event_date($event['event_date'])); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e($event['location'] ?: 'Online'); ?></td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e(event_status_badge_class($eventStatus)); ?>">
                                        <?= e(ucfirst($eventStatus)); ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= (int) $event['is_featured'] === 1 ? 'Yes' : 'No'; ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <form method="post">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="<?= e((string) $event['id']); ?>">
                                            <button class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" type="submit">
                                                <?= e($eventStatus === 'active' ? 'Deactivate' : 'Activate'); ?>
                                            </button>
                                        </form>
                                        <form method="post">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="toggle_featured">
                                            <input type="hidden" name="id" value="<?= e((string) $event['id']); ?>">
                                            <button class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" type="submit">
                                                <?= (int) $event['is_featured'] === 1 ? 'Unfeature' : 'Feature'; ?>
                                            </button>
                                        </form>
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/events/edit.php?id=' . $event['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/events/delete.php')); ?>" onsubmit="return confirm('Delete this event?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $event['id']); ?>">
                                            <button class="rounded-md border border-rose-200 px-3 py-1.5 font-medium text-rose-700 hover:bg-rose-50" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
