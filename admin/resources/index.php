<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/resource_helpers.php';

require_admin();

$pageTitle = 'Resource Management';
$currentPage = 'resources';
$resources = db()
    ->query('SELECT * FROM resources ORDER BY created_at DESC')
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
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Resource Management</h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/resources/create.php')); ?>">
                Add Resource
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
                            <th class="px-5 py-3 font-semibold">Resource</th>
                            <th class="px-5 py-3 font-semibold">File</th>
                            <th class="px-5 py-3 font-semibold">Downloads</th>
                            <th class="px-5 py-3 font-semibold">Created</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($resources === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="5">No resources yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($resources as $resource): ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900"><?= e($resource['title']); ?></p>
                                    <p class="mt-1 line-clamp-2 max-w-xl text-xs leading-5 text-stone-500"><?= e($resource['description']); ?></p>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= e(resource_file_label($resource['file_path'])); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e((string) ($resource['download_count'] ?? 0)); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e(date('F j, Y', strtotime($resource['created_at']))); ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('download-resource.php?id=' . $resource['id'])); ?>">Download</a>
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/resources/edit.php?id=' . $resource['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/resources/delete.php')); ?>" onsubmit="return confirm('Delete this resource?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $resource['id']); ?>">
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
