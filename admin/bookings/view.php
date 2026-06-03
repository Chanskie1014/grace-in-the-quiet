<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/booking_helpers.php';

require_admin();

$pageTitle = 'View Booking';
$currentPage = 'bookings';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare(
    'SELECT b.*, s.title AS service_title
     FROM bookings b
     LEFT JOIN services s ON s.id = b.service_id
     WHERE b.id = :id
     LIMIT 1'
);
$statement->execute(['id' => $id]);
$booking = $statement->fetch();

if (!$booking) {
    flash_set('error', 'Booking not found.');
    redirect(base_url('admin/bookings/index.php'));
}

$bookingStatus = valid_booking_status($booking['status']);

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-4xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Bookings</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950"><?= e($booking['full_name']); ?></h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/bookings/edit.php?id=' . $booking['id'])); ?>">
                Update Status
            </a>
        </div>
    </div>

    <article class="mx-auto max-w-4xl px-5 py-8">
        <section class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-4 text-sm md:grid-cols-2">
                <div>
                    <dt class="font-medium text-stone-500">Email</dt>
                    <dd class="mt-1 text-stone-950"><?= e($booking['email']); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Phone</dt>
                    <dd class="mt-1 text-stone-950"><?= e($booking['phone'] ?: 'Not provided'); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Service</dt>
                    <dd class="mt-1 text-stone-950"><?= e($booking['service_title'] ?? 'Service removed'); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Preferred Date</dt>
                    <dd class="mt-1 text-stone-950"><?= e(format_booking_date($booking['preferred_date'])); ?></dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Status</dt>
                    <dd class="mt-1">
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e(booking_status_badge_class($bookingStatus)); ?>"><?= e(ucfirst($bookingStatus)); ?></span>
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-500">Submitted</dt>
                    <dd class="mt-1 text-stone-950"><?= e(date('F j, Y g:i A', strtotime($booking['created_at']))); ?></dd>
                </div>
            </dl>
            <div class="mt-6 border-t border-stone-200 pt-6">
                <h2 class="text-lg font-semibold text-stone-950">Notes</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-700"><?= e($booking['notes'] ?: 'No notes provided.'); ?></p>
            </div>
            <a class="mt-6 inline-flex rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/bookings/index.php')); ?>">Back</a>
        </section>
    </article>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
