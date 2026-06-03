<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'View Contact Message';
$currentPage = 'inquiries';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM inquiries WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$inquiry = $statement->fetch();

if (!$inquiry) {
    flash_set('error', 'Message not found.');
    redirect(base_url('admin/inquiries/index.php'));
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-4xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Contact Messages</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950"><?= e($inquiry['subject']); ?></h1>
            </div>
            <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/inquiries/index.php')); ?>">
                Back
            </a>
        </div>
    </div>

    <article class="mx-auto max-w-4xl px-5 py-8">
        <section class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-4 text-sm md:grid-cols-2">
                <div>
                    <dt class="font-medium text-stone-500">Full name</dt>
                    <dd class="mt-1 text-stone-950"><?= e($inquiry['full_name']); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Email</dt>
                    <dd class="mt-1 text-stone-950"><?= e($inquiry['email']); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Received</dt>
                    <dd class="mt-1 text-stone-950"><?= e(date('F j, Y g:i A', strtotime($inquiry['created_at']))); ?></dd>
                </div>
            </dl>
            <div class="mt-6 border-t border-stone-200 pt-6">
                <h2 class="text-lg font-semibold text-stone-950">Message</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-700"><?= e($inquiry['message']); ?></p>
            </div>
        </section>
    </article>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
