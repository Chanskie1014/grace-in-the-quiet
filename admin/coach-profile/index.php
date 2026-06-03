<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/coach.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Coach Profile';
$currentPage = 'coach-profile';
$errors = [];
$coach = getCoachProfile();
$form = [
    'full_name' => (string) ($coach['full_name'] ?? DEFAULT_COACH_FULL_NAME),
    'headline' => (string) ($coach['headline'] ?? DEFAULT_COACH_HEADLINE),
    'image' => $coach['image'],
    'short_bio' => (string) ($coach['short_bio'] ?? DEFAULT_COACH_SHORT_BIO),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = clean_input($_POST['full_name'] ?? '');
    $form['headline'] = clean_input($_POST['headline'] ?? '');
    $form['short_bio'] = clean_input($_POST['short_bio'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['full_name'] === '' || strlen($form['full_name']) > 160) {
        $errors[] = 'Full name is required and must be 160 characters or fewer.';
    }

    if ($form['headline'] === '' || strlen($form['headline']) > 255) {
        $errors[] = 'Headline is required and must be 255 characters or fewer.';
    }

    if ($form['short_bio'] === '') {
        $errors[] = 'Short bio is required.';
    }

    if (strlen($form['short_bio']) > 1000) {
        $errors[] = 'Short bio must be 1000 characters or fewer.';
    }

    $imageUpload = upload_coach_image($_FILES['image'] ?? [], $form['image']);

    if ($imageUpload['error']) {
        $errors[] = $imageUpload['error'];
    }

    if ($errors === []) {
        $newImage = $imageUpload['path'];
        $imageChanged = $newImage !== $form['image'];

        updateCoachProfile([
            'full_name' => $form['full_name'],
            'headline' => $form['headline'],
            'image' => $newImage,
            'short_bio' => $form['short_bio'],
        ]);

        if ($imageChanged) {
            delete_coach_image($form['image']);
        }

        flash_set('success', 'Coach profile updated successfully.');
        redirect(base_url('admin/coach-profile/index.php'));
    }

    if ($imageUpload['path'] !== $form['image']) {
        delete_coach_image($imageUpload['path']);
    }
}

$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-5xl">
            <p class="text-sm font-medium text-emerald-800">Admin CMS</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Coach Profile</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-600">
                Manage the coach information shown on the homepage and About page.
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-5xl px-5 py-8">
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

        <form class="rounded-lg border border-stone-200 bg-white shadow-sm" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="grid gap-0 lg:grid-cols-[0.85fr_1.15fr]">
                <aside class="border-b border-stone-200 bg-[#fbf8f3] p-6 lg:border-b-0 lg:border-r">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-800">Current Profile</p>
                    <div class="mt-5 rounded-lg border border-stone-200 bg-white p-5">
                        <?php if ($form['image']): ?>
                            <img class="mx-auto aspect-[4/5] w-full max-w-56 rounded-md border border-stone-200 object-cover" src="<?= e(base_url($form['image'])); ?>" alt="<?= e($form['full_name']); ?>">
                        <?php else: ?>
                            <div class="mx-auto flex aspect-[4/5] w-full max-w-56 items-center justify-center rounded-md border border-stone-200 bg-[#e8efe3] text-4xl font-semibold text-emerald-900">
                                MA
                            </div>
                        <?php endif; ?>
                        <p class="mt-4 text-center text-lg font-semibold text-stone-900"><?= e($form['full_name']); ?></p>
                        <p class="mt-2 text-center text-sm leading-6 text-stone-600"><?= e($form['headline']); ?></p>
                    </div>
                </aside>

                <div class="space-y-6 p-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="image">Photo Upload</label>
                        <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                        <p class="mt-2 text-xs text-stone-500">JPG, PNG, or WebP. Maximum file size: 3MB.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="full_name">Full Name</label>
                        <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="full_name" name="full_name" value="<?= e($form['full_name']); ?>" maxlength="160" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="headline">Headline</label>
                        <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="headline" name="headline" value="<?= e($form['headline']); ?>" maxlength="255" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="short_bio">Short Bio</label>
                        <textarea class="mt-2 min-h-36 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="short_bio" name="short_bio" maxlength="1000" required><?= e($form['short_bio']); ?></textarea>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-stone-200 pt-5 sm:flex-row">
                        <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Save Changes</button>
                        <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/dashboard.php')); ?>">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
