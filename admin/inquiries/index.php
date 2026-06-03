<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Contact Messages';
$currentPage = 'inquiries';
$inquiries = db()
    ->query('SELECT * FROM inquiries ORDER BY created_at DESC')
    ->fetchAll();
$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-6xl">
            <p class="text-sm font-medium text-emerald-800">CMS</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Contact Messages</h1>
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
                            <th class="px-5 py-3 font-semibold">Sender</th>
                            <th class="px-5 py-3 font-semibold">Subject</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($inquiries === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="4">No contact messages yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($inquiries as $inquiry): ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900"><?= e($inquiry['full_name']); ?></p>
                                    <p class="mt-1 text-xs text-stone-500"><?= e($inquiry['email']); ?></p>
                                </td>
                                <td class="px-5 py-4 text-stone-700"><?= e($inquiry['subject']); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e(date('F j, Y', strtotime($inquiry['created_at']))); ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/inquiries/view.php?id=' . $inquiry['id'])); ?>">View</a>
                                        <form method="post" action="<?= e(base_url('admin/inquiries/delete.php')); ?>" onsubmit="return confirm('Delete this message?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $inquiry['id']); ?>">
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
