<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/donation_helpers.php';

require_admin();

$pageTitle = 'Donation Settings';
$currentPage = 'donations';
$errors = [];
$settings = donation_settings();
$form = [
    'gcash_name' => (string) ($settings['gcash_name'] ?? ''),
    'gcash_number' => (string) ($settings['gcash_number'] ?? ''),
    'gcash_qr' => $settings['gcash_qr'],
    'paypal_link' => (string) ($settings['paypal_link'] ?? ''),
    'bank_details' => (string) ($settings['bank_details'] ?? ''),
    'donation_message' => (string) ($settings['donation_message'] ?? DEFAULT_DONATION_MESSAGE),
    'is_active' => (string) (int) ($settings['is_active'] ?? 0),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['gcash_name'] = clean_input($_POST['gcash_name'] ?? '');
    $form['gcash_number'] = clean_input($_POST['gcash_number'] ?? '');
    $form['paypal_link'] = clean_input($_POST['paypal_link'] ?? '');
    $form['bank_details'] = clean_input($_POST['bank_details'] ?? '');
    $form['donation_message'] = clean_input($_POST['donation_message'] ?? '');
    $form['is_active'] = valid_donation_status($_POST['is_active'] ?? '0');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if (strlen($form['gcash_name']) > 120) {
        $errors[] = 'GCash name must be 120 characters or fewer.';
    }

    if (strlen($form['gcash_number']) > 60) {
        $errors[] = 'GCash number must be 60 characters or fewer.';
    }

    if ($form['paypal_link'] !== '' && !filter_var($form['paypal_link'], FILTER_VALIDATE_URL)) {
        $errors[] = 'PayPal link must be a valid URL.';
    }

    if ($form['donation_message'] === '') {
        $errors[] = 'Donation message is required.';
    }

    $qrUpload = upload_gcash_qr($_FILES['gcash_qr'] ?? [], $form['gcash_qr']);

    if ($qrUpload['error']) {
        $errors[] = $qrUpload['error'];
    }

    if ($errors === []) {
        $newQr = $qrUpload['path'];
        $qrChanged = $newQr !== $form['gcash_qr'];
        $update = db()->prepare(
            'UPDATE donation_settings
             SET gcash_name = :gcash_name,
                 gcash_number = :gcash_number,
                 gcash_qr = :gcash_qr,
                 paypal_link = :paypal_link,
                 bank_details = :bank_details,
                 donation_message = :donation_message,
                 is_active = :is_active
             WHERE id = :id'
        );
        $update->execute([
            'gcash_name' => $form['gcash_name'] ?: null,
            'gcash_number' => $form['gcash_number'] ?: null,
            'gcash_qr' => $newQr,
            'paypal_link' => $form['paypal_link'] ?: null,
            'bank_details' => $form['bank_details'] ?: null,
            'donation_message' => $form['donation_message'],
            'is_active' => (int) $form['is_active'],
            'id' => (int) $settings['id'],
        ]);

        if ($qrChanged) {
            delete_gcash_qr($form['gcash_qr']);
        }

        flash_set('success', 'Donation settings updated successfully.');
        redirect(base_url('admin/donations/index.php'));
    }
}

$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-4xl">
            <p class="text-sm font-medium text-emerald-800">Admin CMS</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Donation Settings</h1>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-5 py-8">
        <?php if ($flash): ?>
            <div class="mb-5 rounded-md border px-4 py-3 text-sm <?= e($flash['type'] === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800'); ?>">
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

        <form class="space-y-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="gcash_name">GCash Name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="gcash_name" name="gcash_name" value="<?= e($form['gcash_name']); ?>" maxlength="120">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="gcash_number">GCash Number</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="gcash_number" name="gcash_number" value="<?= e($form['gcash_number']); ?>" maxlength="60">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="gcash_qr">GCash QR Upload</label>
                <?php if ($form['gcash_qr']): ?>
                    <img class="mt-2 h-40 w-40 rounded-md border border-stone-200 object-cover" src="<?= e(base_url($form['gcash_qr'])); ?>" alt="">
                <?php endif; ?>
                <input class="mt-3 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="gcash_qr" name="gcash_qr" type="file" accept="image/jpeg,image/png,image/webp">
                <p class="mt-2 text-xs text-stone-500">JPG, PNG, or WebP. Maximum file size: 3MB.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="paypal_link">PayPal Link</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="paypal_link" name="paypal_link" type="url" value="<?= e($form['paypal_link']); ?>">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="bank_details">Bank Details</label>
                <textarea class="mt-2 min-h-32 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="bank_details" name="bank_details"><?= e($form['bank_details']); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="donation_message">Donation Message</label>
                <textarea class="mt-2 min-h-32 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="donation_message" name="donation_message" required><?= e($form['donation_message']); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="is_active">Status</label>
                <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="is_active" name="is_active">
                    <option value="1" <?= $form['is_active'] === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="0" <?= $form['is_active'] === '0' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Update Donation Settings</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/dashboard.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
