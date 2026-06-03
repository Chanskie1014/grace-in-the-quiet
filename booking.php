<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/booking_helpers.php';

$pageTitle = 'Book a Session';
$currentPage = 'services';
$errors = [];
$selectedServiceId = (int) ($_GET['service_id'] ?? 0);
$form = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'service_id' => (string) $selectedServiceId,
    'preferred_date' => '',
    'notes' => '',
];

$servicesStatement = db()->prepare("SELECT id, title FROM services WHERE status = 'active' ORDER BY title ASC");
$servicesStatement->execute();
$services = $servicesStatement->fetchAll();
$validServiceIds = array_map(static fn (array $service): int => (int) $service['id'], $services);
$hasActiveServices = $services !== [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = clean_input($_POST['full_name'] ?? '');
    $form['email'] = clean_input($_POST['email'] ?? '');
    $form['phone'] = clean_input($_POST['phone'] ?? '');
    $form['service_id'] = (string) (int) ($_POST['service_id'] ?? 0);
    $form['preferred_date'] = clean_input($_POST['preferred_date'] ?? '');
    $form['notes'] = clean_input($_POST['notes'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['full_name'] === '' || strlen($form['full_name']) > 120) {
        $errors[] = 'Full name is required and must be 120 characters or fewer.';
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) {
        $errors[] = 'A valid email address is required.';
    }

    if ($form['phone'] !== '' && strlen($form['phone']) > 60) {
        $errors[] = 'Phone must be 60 characters or fewer.';
    }

    if (!in_array((int) $form['service_id'], $validServiceIds, true)) {
        $errors[] = 'Please select an active service.';
    }

    if ($form['preferred_date'] === '' || strtotime($form['preferred_date']) === false) {
        $errors[] = 'Preferred date is required.';
    }

    if ($errors === []) {
        $statement = db()->prepare(
            'INSERT INTO bookings (full_name, email, phone, service_id, preferred_date, notes, status)
             VALUES (:full_name, :email, :phone, :service_id, :preferred_date, :notes, :status)'
        );
        $statement->execute([
            'full_name' => $form['full_name'],
            'email' => $form['email'],
            'phone' => $form['phone'] ?: null,
            'service_id' => (int) $form['service_id'],
            'preferred_date' => date('Y-m-d', strtotime($form['preferred_date'])),
            'notes' => $form['notes'],
            'status' => 'pending',
        ]);

        flash_set('success', 'Your booking request has been submitted.');
        redirect(base_url('booking.php'));
    }
}

$flash = flash_get();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Booking</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Request a coaching session</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Choose an active service and send your preferred date for follow-up.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-10">
        <?php if ($flash): ?>
            <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <?= e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$hasActiveServices): ?>
            <div class="mb-5 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                Booking is temporarily unavailable because there are no active services yet.
            </div>
        <?php endif; ?>

        <form class="space-y-5 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post">
            <?= csrf_field(); ?>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="full_name">Full name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="full_name" name="full_name" value="<?= e($form['full_name']); ?>" maxlength="120" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="email">Email</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="email" name="email" type="email" value="<?= e($form['email']); ?>" maxlength="190" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="phone">Phone</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="phone" name="phone" value="<?= e($form['phone']); ?>" maxlength="60">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="preferred_date">Preferred date</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="preferred_date" name="preferred_date" type="date" value="<?= e($form['preferred_date']); ?>" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="service_id">Service</label>
                <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="service_id" name="service_id" required <?= !$hasActiveServices ? 'disabled' : ''; ?>>
                    <option value="">Select a service</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= e((string) $service['id']); ?>" <?= (int) $form['service_id'] === (int) $service['id'] ? 'selected' : ''; ?>>
                            <?= e($service['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="notes">Notes</label>
                <textarea class="mt-2 min-h-36 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="notes" name="notes"><?= e($form['notes']); ?></textarea>
            </div>

            <button class="rounded-md bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900 disabled:cursor-not-allowed disabled:bg-stone-300" type="submit" <?= !$hasActiveServices ? 'disabled' : ''; ?>>
                Submit Booking Request
            </button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
