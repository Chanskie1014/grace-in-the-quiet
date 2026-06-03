<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/settings_helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin();

$pageTitle = 'Site Settings';
$currentPage = 'settings';
$errors = [];
$settings = getSettings();
$form = [
    'site_name' => (string) ($settings['site_name'] ?? DEFAULT_SITE_NAME),
    'logo' => $settings['logo'],
    'email' => (string) ($settings['email'] ?? ''),
    'phone' => (string) ($settings['phone'] ?? ''),
    'address' => (string) ($settings['address'] ?? ''),
    'facebook' => (string) ($settings['facebook'] ?? ''),
    'instagram' => (string) ($settings['instagram'] ?? ''),
    'youtube' => (string) ($settings['youtube'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['site_name'] = clean_input($_POST['site_name'] ?? '');
    $form['email'] = clean_input($_POST['email'] ?? '');
    $form['phone'] = clean_input($_POST['phone'] ?? '');
    $form['address'] = clean_input($_POST['address'] ?? '');
    $form['facebook'] = clean_input($_POST['facebook'] ?? '');
    $form['instagram'] = clean_input($_POST['instagram'] ?? '');
    $form['youtube'] = clean_input($_POST['youtube'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['site_name'] === '' || strlen($form['site_name']) > 160) {
        $errors[] = 'Site name is required and must be 160 characters or fewer.';
    }

    if ($form['email'] !== '' && (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190)) {
        $errors[] = 'Email address must be valid and 190 characters or fewer.';
    }

    if (strlen($form['phone']) > 60) {
        $errors[] = 'Phone number must be 60 characters or fewer.';
    }

    if (strlen($form['address']) > 1000) {
        $errors[] = 'Address must be 1000 characters or fewer.';
    }

    foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $field => $label) {
        if ($form[$field] !== '' && (!filter_var($form[$field], FILTER_VALIDATE_URL) || strlen($form[$field]) > 255)) {
            $errors[] = $label . ' URL must be a valid URL and 255 characters or fewer.';
        }
    }

    $logoUpload = upload_settings_logo($_FILES['logo'] ?? [], $form['logo']);

    if ($logoUpload['error']) {
        $errors[] = $logoUpload['error'];
    }

    if ($errors === []) {
        $newLogo = $logoUpload['path'];
        $logoChanged = $newLogo !== $form['logo'];

        updateSettings([
            'site_name' => $form['site_name'],
            'logo' => $newLogo,
            'email' => $form['email'],
            'phone' => $form['phone'],
            'address' => $form['address'],
            'facebook' => $form['facebook'],
            'instagram' => $form['instagram'],
            'youtube' => $form['youtube'],
        ]);

        if ($logoChanged) {
            delete_settings_logo($form['logo']);
        }

        flash_set('success', 'Site settings updated successfully.');
        redirect(base_url('admin/settings/index.php'));
    }

    if ($logoUpload['path'] !== $form['logo']) {
        delete_settings_logo($logoUpload['path']);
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
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Site Settings</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-600">
                Manage global website identity, contact details, and social links from one place.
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
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-800">Website Identity</p>
                    <div class="mt-5 rounded-lg border border-stone-200 bg-white p-5">
                        <?php if ($form['logo']): ?>
                            <img class="mx-auto h-28 w-28 rounded-md border border-stone-200 object-contain p-2" src="<?= e(base_url($form['logo'])); ?>" alt="<?= e($form['site_name']); ?> logo">
                        <?php else: ?>
                            <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-md border border-stone-200 bg-[#e8efe3] text-3xl font-semibold text-emerald-900">
                                GQ
                            </div>
                        <?php endif; ?>
                        <p class="mt-4 text-center text-sm font-semibold text-stone-900"><?= e($form['site_name'] ?: DEFAULT_SITE_NAME); ?></p>
                        <p class="mt-2 text-center text-xs leading-5 text-stone-500">Current public navbar and footer identity.</p>
                    </div>
                </aside>

                <div class="space-y-6 p-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="site_name">Site Name</label>
                        <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="site_name" name="site_name" value="<?= e($form['site_name']); ?>" maxlength="160" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="logo">Website Logo</label>
                        <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/svg+xml,image/webp">
                        <p class="mt-2 text-xs text-stone-500">JPG, PNG, SVG, or WebP. Maximum file size: 3MB.</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-stone-700" for="email">Email Address</label>
                            <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="email" name="email" type="email" value="<?= e($form['email']); ?>" maxlength="190">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700" for="phone">Phone Number</label>
                            <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="phone" name="phone" value="<?= e($form['phone']); ?>" maxlength="60">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700" for="address">Address</label>
                        <textarea class="mt-2 min-h-28 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="address" name="address" maxlength="1000"><?= e($form['address']); ?></textarea>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-stone-700" for="facebook">Facebook URL</label>
                            <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="facebook" name="facebook" type="url" value="<?= e($form['facebook']); ?>" maxlength="255">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700" for="instagram">Instagram URL</label>
                            <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="instagram" name="instagram" type="url" value="<?= e($form['instagram']); ?>" maxlength="255">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700" for="youtube">YouTube URL</label>
                            <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="youtube" name="youtube" type="url" value="<?= e($form['youtube']); ?>" maxlength="255">
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-stone-200 pt-5 sm:flex-row">
                        <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Save Site Settings</button>
                        <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/dashboard.php')); ?>">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
