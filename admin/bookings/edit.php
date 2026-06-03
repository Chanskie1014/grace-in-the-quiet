<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/booking_helpers.php';

require_admin();

$pageTitle = 'Update Booking Status';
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

$errors = [];
$status = valid_booking_status($booking['status']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = valid_booking_status($_POST['status'] ?? 'pending');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($errors === []) {
        $update = db()->prepare('UPDATE bookings SET status = :status WHERE id = :id');
        $update->execute([
            'status' => $status,
            'id' => $id,
        ]);

        flash_set('success', 'Booking status updated successfully.');
        redirect(base_url('admin/bookings/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm font-medium text-emerald-800">Bookings</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Update Booking Status</h1>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-8">
        <?php if ($errors !== []): ?>
            <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="space-y-5 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post">
            <?= csrf_field(); ?>
            <div class="rounded-md bg-stone-50 p-4 text-sm text-stone-700">
                <p class="font-semibold text-stone-950"><?= e($booking['full_name']); ?></p>
                <p class="mt-1"><?= e($booking['service_title'] ?? 'Service removed'); ?></p>
                <p class="mt-1"><?= e(format_booking_date($booking['preferred_date'])); ?></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="status">Status</label>
                <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="status" name="status">
                    <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $option): ?>
                        <option value="<?= e($option); ?>" <?= $status === $option ? 'selected' : ''; ?>><?= e(ucfirst($option)); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Update Status</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/bookings/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
