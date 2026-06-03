<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/testimonial_helpers.php';

require_admin();

$pageTitle = 'Testimonials Management';
$currentPage = 'testimonials';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Your session expired. Please try again.');
        redirect(base_url('admin/testimonials/index.php'));
    }

    $id = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'toggle_status') {
        $statement = db()->prepare(
            "UPDATE testimonials
             SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END
             WHERE id = :id"
        );
        $statement->execute(['id' => $id]);
        flash_set('success', 'Testimonial status updated.');
    }

    if ($action === 'toggle_featured') {
        $statement = db()->prepare(
            'UPDATE testimonials SET is_featured = CASE WHEN is_featured = 1 THEN 0 ELSE 1 END WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        flash_set('success', 'Featured setting updated.');
    }

    redirect(base_url('admin/testimonials/index.php'));
}

$statement = db()->prepare('SELECT * FROM testimonials ORDER BY is_featured DESC, created_at DESC');
$statement->execute();
$testimonials = $statement->fetchAll();
$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">CMS</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Testimonials Management</h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/testimonials/create.php')); ?>">
                Create Testimonial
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
                            <th class="px-5 py-3 font-semibold">Person</th>
                            <th class="px-5 py-3 font-semibold">Testimonial</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Featured</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($testimonials === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="5">No testimonials yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <?php $testimonialStatus = valid_testimonial_status($testimonial['status'] ?? 'active'); ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <?php if ($testimonial['image']): ?>
                                            <img class="h-12 w-12 rounded-full object-cover" src="<?= e(base_url($testimonial['image'])); ?>" alt="">
                                        <?php else: ?>
                                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-100 text-xs font-semibold text-stone-600">
                                                <?= e(strtoupper(substr((string) $testimonial['full_name'], 0, 1))); ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-medium text-stone-900"><?= e($testimonial['full_name']); ?></p>
                                            <?php if ($testimonial['occupation']): ?>
                                                <p class="mt-1 text-xs text-stone-500"><?= e($testimonial['occupation']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="line-clamp-2 max-w-xl leading-6 text-stone-600"><?= e($testimonial['testimonial']); ?></p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e(testimonial_status_badge_class($testimonialStatus)); ?>">
                                        <?= e(ucfirst($testimonialStatus)); ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= (int) $testimonial['is_featured'] === 1 ? 'Yes' : 'No'; ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <form method="post">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="<?= e((string) $testimonial['id']); ?>">
                                            <button class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" type="submit">
                                                <?= e($testimonialStatus === 'active' ? 'Deactivate' : 'Activate'); ?>
                                            </button>
                                        </form>
                                        <form method="post">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="toggle_featured">
                                            <input type="hidden" name="id" value="<?= e((string) $testimonial['id']); ?>">
                                            <button class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" type="submit">
                                                <?= (int) $testimonial['is_featured'] === 1 ? 'Unfeature' : 'Feature'; ?>
                                            </button>
                                        </form>
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/testimonials/edit.php?id=' . $testimonial['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/testimonials/delete.php')); ?>" onsubmit="return confirm('Delete this testimonial?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $testimonial['id']); ?>">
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
