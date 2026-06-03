<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/service_helpers.php';

require_admin();

$pageTitle = 'Edit Service';
$currentPage = 'services';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$service = $statement->fetch();

if (!$service) {
    flash_set('error', 'Service not found.');
    redirect(base_url('admin/services/index.php'));
}

$errors = [];
$form = [
    'title' => $service['title'],
    'description' => $service['description'],
    'price' => $service['price'],
    'duration' => $service['duration'],
    'status' => $service['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = clean_input($_POST['title'] ?? '');
    $form['description'] = clean_input($_POST['description'] ?? '');
    $form['price'] = clean_input($_POST['price'] ?? '');
    $form['duration'] = clean_input($_POST['duration'] ?? '');
    $form['status'] = valid_service_status((string) ($_POST['status'] ?? 'active'));

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['title'] === '' || strlen($form['title']) > 180) {
        $errors[] = 'Title is required and must be 180 characters or fewer.';
    }

    if ($form['description'] === '') {
        $errors[] = 'Description is required.';
    }

    if ($form['price'] !== '' && !is_numeric($form['price'])) {
        $errors[] = 'Price must be numeric.';
    }

    if ($form['duration'] === '' || strlen($form['duration']) > 80) {
        $errors[] = 'Duration is required and must be 80 characters or fewer.';
    }

    if ($errors === []) {
        $update = db()->prepare(
            'UPDATE services
             SET title = :title,
                 description = :description,
                 price = :price,
                 duration = :duration,
                 status = :status
             WHERE id = :id'
        );
        $update->execute([
            'title' => $form['title'],
            'description' => $form['description'],
            'price' => $form['price'] === '' ? null : number_format((float) $form['price'], 2, '.', ''),
            'duration' => $form['duration'],
            'status' => $form['status'],
            'id' => $id,
        ]);

        flash_set('success', 'Service updated successfully.');
        redirect(base_url('admin/services/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm font-medium text-emerald-800">Service Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Edit Service</h1>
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
            <div>
                <label class="block text-sm font-medium text-stone-700" for="title">Title</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="title" name="title" value="<?= e($form['title']); ?>" maxlength="180" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="description">Description</label>
                <textarea class="mt-2 min-h-40 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="description" name="description" required><?= e($form['description']); ?></textarea>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="price">Price</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="price" name="price" value="<?= e((string) $form['price']); ?>" inputmode="decimal">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="duration">Duration</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="duration" name="duration" value="<?= e($form['duration']); ?>" maxlength="80" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="status">Status</label>
                    <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="status" name="status">
                        <option value="active" <?= $form['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Update Service</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/services/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
