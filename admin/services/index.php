<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/service_helpers.php';

require_admin();

$pageTitle = 'Service Management';
$currentPage = 'services';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Your session expired. Please try again.');
        redirect(base_url('admin/services/index.php'));
    }

    $id = (int) ($_POST['id'] ?? 0);
    $statement = db()->prepare(
        "UPDATE services
         SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END
         WHERE id = :id"
    );
    $statement->execute(['id' => $id]);

    flash_set('success', 'Service status updated.');
    redirect(base_url('admin/services/index.php'));
}

$services = db()
    ->query('SELECT * FROM services ORDER BY created_at DESC')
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
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Service Management</h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/services/create.php')); ?>">
                New Service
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
                            <th class="px-5 py-3 font-semibold">Service</th>
                            <th class="px-5 py-3 font-semibold">Price</th>
                            <th class="px-5 py-3 font-semibold">Duration</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($services === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="5">No services yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($services as $service): ?>
                            <?php $serviceStatus = valid_service_status($service['status'] ?? 'active'); ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900"><?= e($service['title']); ?></p>
                                    <p class="mt-1 line-clamp-2 max-w-xl text-xs leading-5 text-stone-500"><?= e($service['description']); ?></p>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= e(format_price($service['price'])); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e($service['duration']); ?></td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e(service_status_badge_class($serviceStatus)); ?>">
                                        <?= e(ucfirst($serviceStatus)); ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <form method="post">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= e((string) $service['id']); ?>">
                                            <button class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" type="submit">
                                                <?= e($serviceStatus === 'active' ? 'Deactivate' : 'Activate'); ?>
                                            </button>
                                        </form>
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/services/edit.php?id=' . $service['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/services/delete.php')); ?>" onsubmit="return confirm('Delete this service?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $service['id']); ?>">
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
