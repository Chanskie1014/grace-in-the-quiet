<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/testimonial_helpers.php';

require_admin();

$pageTitle = 'Edit Testimonial';
$currentPage = 'testimonials';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM testimonials WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$testimonial = $statement->fetch();

if (!$testimonial) {
    flash_set('error', 'Testimonial not found.');
    redirect(base_url('admin/testimonials/index.php'));
}

$errors = [];
$form = [
    'full_name' => $testimonial['full_name'],
    'occupation' => $testimonial['occupation'],
    'testimonial' => $testimonial['testimonial'],
    'image' => $testimonial['image'],
    'status' => valid_testimonial_status($testimonial['status']),
    'is_featured' => (string) (int) $testimonial['is_featured'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = clean_input($_POST['full_name'] ?? '');
    $form['occupation'] = clean_input($_POST['occupation'] ?? '');
    $form['testimonial'] = clean_input($_POST['testimonial'] ?? '');
    $form['status'] = valid_testimonial_status($_POST['status'] ?? 'active');
    $form['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['full_name'] === '' || strlen($form['full_name']) > 120) {
        $errors[] = 'Full name is required and must be 120 characters or fewer.';
    }

    if (strlen($form['occupation']) > 120) {
        $errors[] = 'Occupation must be 120 characters or fewer.';
    }

    if ($form['testimonial'] === '') {
        $errors[] = 'Testimonial is required.';
    }

    $imageUpload = upload_testimonial_image($_FILES['image'] ?? [], $form['image']);

    if ($imageUpload['error']) {
        $errors[] = $imageUpload['error'];
    }

    if ($errors === []) {
        $newImage = $imageUpload['path'];
        $imageChanged = $newImage !== $form['image'];
        $update = db()->prepare(
            'UPDATE testimonials
             SET full_name = :full_name,
                 occupation = :occupation,
                 testimonial = :testimonial,
                 image = :image,
                 status = :status,
                 is_featured = :is_featured
             WHERE id = :id'
        );
        $update->execute([
            'full_name' => $form['full_name'],
            'occupation' => $form['occupation'] ?: null,
            'testimonial' => $form['testimonial'],
            'image' => $newImage,
            'status' => $form['status'],
            'is_featured' => (int) $form['is_featured'],
            'id' => $id,
        ]);

        if ($imageChanged) {
            delete_testimonial_image($form['image']);
        }

        flash_set('success', 'Testimonial updated successfully.');
        redirect(base_url('admin/testimonials/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-4xl">
            <p class="text-sm font-medium text-emerald-800">Testimonials Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Edit Testimonial</h1>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-5 py-8">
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
                    <label class="block text-sm font-medium text-stone-700" for="full_name">Full name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="full_name" name="full_name" value="<?= e($form['full_name']); ?>" maxlength="120" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="occupation">Occupation</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="occupation" name="occupation" value="<?= e($form['occupation']); ?>" maxlength="120">
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="status">Status</label>
                    <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="status" name="status">
                        <option value="active" <?= $form['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <label class="flex items-center gap-3 rounded-md border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700">
                    <input class="h-4 w-4 rounded border-stone-300 text-emerald-800 focus:ring-emerald-700" type="checkbox" name="is_featured" value="1" <?= $form['is_featured'] === '1' ? 'checked' : ''; ?>>
                    Featured testimonial
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="image">Replace photo</label>
                <?php if ($form['image']): ?>
                    <img class="mt-2 h-28 w-28 rounded-full object-cover" src="<?= e(base_url($form['image'])); ?>" alt="">
                <?php endif; ?>
                <input class="mt-3 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                <p class="mt-2 text-xs text-stone-500">Leave blank to keep the current photo. JPG, PNG, or WebP. Maximum 3MB.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="testimonial">Testimonial</label>
                <textarea class="mt-2 min-h-40 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="testimonial" name="testimonial" required><?= e($form['testimonial']); ?></textarea>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Update Testimonial</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/testimonials/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
