<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/prayer_request_helpers.php';

require_admin();

$pageTitle = 'View Prayer Request';
$currentPage = 'prayers';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM prayer_requests WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$prayerRequest = $statement->fetch();

if (!$prayerRequest) {
    flash_set('error', 'Prayer request not found.');
    redirect(base_url('admin/prayer-requests/index.php'));
}

$status = valid_prayer_status($prayerRequest['status'] ?? 'new');

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-4xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Prayer Requests</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950"><?= e(prayer_request_name($prayerRequest)); ?></h1>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/prayer-requests/edit.php?id=' . $prayerRequest['id'])); ?>">
                    Update Status
                </a>
                <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/prayer-requests/index.php')); ?>">
                    Back
                </a>
            </div>
        </div>
    </div>

    <article class="mx-auto max-w-4xl px-5 py-8">
        <section class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-4 text-sm md:grid-cols-2">
                <div>
                    <dt class="font-medium text-stone-500">Full name</dt>
                    <dd class="mt-1 text-stone-950"><?= e(prayer_request_name($prayerRequest)); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Email</dt>
                    <dd class="mt-1 text-stone-950"><?= e((int) $prayerRequest['is_anonymous'] === 1 ? 'Anonymous' : ($prayerRequest['email'] ?: 'Not provided')); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Status</dt>
                    <dd class="mt-1">
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e(prayer_status_badge_class($status)); ?>">
                            <?= e(prayer_status_label($status)); ?>
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Received</dt>
                    <dd class="mt-1 text-stone-950"><?= e(format_prayer_date($prayerRequest['created_at'])); ?></dd>
                </div>
            </dl>
            <div class="mt-6 border-t border-stone-200 pt-6">
                <h2 class="text-lg font-semibold text-stone-950">Prayer request</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-700"><?= e($prayerRequest['request']); ?></p>
            </div>
        </section>
    </article>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
