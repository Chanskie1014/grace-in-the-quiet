<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/event_helpers.php';

require_admin();

$pageTitle = 'Create Event';
$currentPage = 'events';
$errors = [];
$event = [
    'title' => '',
    'description' => '',
    'event_date' => '',
    'location' => '',
    'registration_link' => '',
    'status' => 'active',
    'is_featured' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event['title'] = clean_input($_POST['title'] ?? '');
    $event['description'] = clean_input($_POST['description'] ?? '');
    $event['event_date'] = clean_input($_POST['event_date'] ?? '');
    $event['location'] = clean_input($_POST['location'] ?? '');
    $event['registration_link'] = clean_input($_POST['registration_link'] ?? '');
    $event['status'] = valid_event_status($_POST['status'] ?? 'active');
    $event['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($event['title'] === '' || strlen($event['title']) > 180) {
        $errors[] = 'Title is required and must be 180 characters or fewer.';
    }

    if ($event['event_date'] === '' || strtotime($event['event_date']) === false) {
        $errors[] = 'Event date is required.';
    }

    if ($event['registration_link'] !== '' && !filter_var($event['registration_link'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Registration link must be a valid URL.';
    }

    $imageUpload = upload_event_image($_FILES['image'] ?? []);

    if ($imageUpload['error']) {
        $errors[] = $imageUpload['error'];
    }

    if ($errors === []) {
        $statement = db()->prepare(
            'INSERT INTO events (title, description, event_date, location, registration_link, image, status, is_featured)
             VALUES (:title, :description, :event_date, :location, :registration_link, :image, :status, :is_featured)'
        );
        $statement->execute([
            'title' => $event['title'],
            'description' => $event['description'],
            'event_date' => date('Y-m-d H:i:s', strtotime($event['event_date'])),
            'location' => $event['location'],
            'registration_link' => $event['registration_link'] ?: null,
            'image' => $imageUpload['path'],
            'status' => $event['status'],
            'is_featured' => (int) $event['is_featured'],
        ]);

        flash_set('success', 'Event created successfully.');
        redirect(base_url('admin/events/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-4xl">
            <p class="text-sm font-medium text-emerald-800">Event Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Create Event</h1>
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
                    <label class="block text-sm font-medium text-stone-700" for="title">Title</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="title" name="title" value="<?= e($event['title']); ?>" maxlength="180" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="event_date">Event date</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="event_date" name="event_date" type="datetime-local" value="<?= e($event['event_date']); ?>" required>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="location">Location</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="location" name="location" value="<?= e($event['location']); ?>" maxlength="180">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="registration_link">Registration link</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="registration_link" name="registration_link" type="url" value="<?= e($event['registration_link']); ?>">
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="status">Status</label>
                    <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="status" name="status">
                        <option value="active" <?= $event['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?= $event['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <label class="flex items-center gap-3 rounded-md border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700">
                    <input class="h-4 w-4 rounded border-stone-300 text-emerald-800 focus:ring-emerald-700" type="checkbox" name="is_featured" value="1" <?= $event['is_featured'] === '1' ? 'checked' : ''; ?>>
                    Featured event
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="image">Event image</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                <p class="mt-2 text-xs text-stone-500">JPG, PNG, or WebP. Maximum file size: 3MB.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="description">Description</label>
                <textarea class="mt-2 min-h-40 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="description" name="description"><?= e($event['description']); ?></textarea>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Save Event</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/events/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
