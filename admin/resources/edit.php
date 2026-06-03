<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/resource_helpers.php';

require_admin();

$pageTitle = 'Edit Resource';
$currentPage = 'resources';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM resources WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$resource = $statement->fetch();

if (!$resource) {
    flash_set('error', 'Resource not found.');
    redirect(base_url('admin/resources/index.php'));
}

$errors = [];
$form = [
    'title' => $resource['title'],
    'description' => $resource['description'],
    'file_path' => $resource['file_path'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = clean_input($_POST['title'] ?? '');
    $form['description'] = clean_input($_POST['description'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['title'] === '' || strlen($form['title']) > 180) {
        $errors[] = 'Title is required and must be 180 characters or fewer.';
    }

    if ($form['description'] === '') {
        $errors[] = 'Description is required.';
    }

    $upload = upload_resource_pdf($_FILES['file'] ?? [], $form['file_path']);

    if ($upload['error']) {
        $errors[] = $upload['error'];
    }

    if ($errors === []) {
        $newFilePath = $upload['path'];
        $fileChanged = $newFilePath !== $form['file_path'];

        $update = db()->prepare(
            'UPDATE resources
             SET title = :title,
                 description = :description,
                 file_path = :file_path
             WHERE id = :id'
        );
        $update->execute([
            'title' => $form['title'],
            'description' => $form['description'],
            'file_path' => $newFilePath,
            'id' => $id,
        ]);

        if ($fileChanged) {
            delete_resource_file($form['file_path']);
        }

        flash_set('success', 'Resource updated successfully.');
        redirect(base_url('admin/resources/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm font-medium text-emerald-800">Resource Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Edit Resource</h1>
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

        <form class="space-y-5 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-stone-700" for="title">Title</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="title" name="title" value="<?= e($form['title']); ?>" maxlength="180" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="description">Description</label>
                <textarea class="mt-2 min-h-36 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="description" name="description" required><?= e($form['description']); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="file">Replace PDF file</label>
                <p class="mt-2 rounded-md bg-stone-50 px-3 py-2 text-sm text-stone-600">Current file: <?= e(resource_file_label($form['file_path'])); ?></p>
                <input class="mt-3 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="file" name="file" type="file" accept="application/pdf,.pdf">
                <p class="mt-2 text-xs text-stone-500">Leave blank to keep the current file. PDF only, maximum 10MB.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Update Resource</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/resources/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
