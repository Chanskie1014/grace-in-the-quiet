<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/prayer_request_helpers.php';

$pageTitle = 'Prayer Request';
$currentPage = 'prayer';
$errors = [];
$form = [
    'full_name' => '',
    'email' => '',
    'request' => '',
    'is_anonymous' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = clean_input($_POST['full_name'] ?? '');
    $form['email'] = clean_input($_POST['email'] ?? '');
    $form['request'] = clean_input($_POST['request'] ?? '');
    $form['is_anonymous'] = isset($_POST['is_anonymous']) ? '1' : '0';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['is_anonymous'] === '0' && ($form['full_name'] === '' || strlen($form['full_name']) > 120)) {
        $errors[] = 'Full name is required unless the request is anonymous, and must be 120 characters or fewer.';
    }

    if ($form['email'] !== '' && (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190)) {
        $errors[] = 'Email must be a valid address.';
    }

    if ($form['request'] === '') {
        $errors[] = 'Prayer request is required.';
    }

    if ($errors === []) {
        $isAnonymous = $form['is_anonymous'] === '1';
        $statement = db()->prepare(
            'INSERT INTO prayer_requests (full_name, email, request, is_anonymous, status)
             VALUES (:full_name, :email, :request, :is_anonymous, :status)'
        );
        $statement->execute([
            'full_name' => $isAnonymous ? null : $form['full_name'],
            'email' => $isAnonymous ? null : ($form['email'] ?: null),
            'request' => $form['request'],
            'is_anonymous' => $isAnonymous ? 1 : 0,
            'status' => 'new',
        ]);

        flash_set('success', 'Your prayer request has been submitted. Thank you for trusting us to pray with you.');
        redirect(base_url('prayer-request.php'));
    }
}

$flash = flash_get();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Prayer Request</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Share what you would like us to pray for</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Send a request for prayer and quiet support. You may submit it anonymously if that feels safer.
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

        <form class="space-y-5 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post">
            <?= csrf_field(); ?>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="full_name">Full name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="full_name" name="full_name" value="<?= e($form['full_name']); ?>" maxlength="120">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="email">Email</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="email" name="email" type="email" value="<?= e($form['email']); ?>" maxlength="190">
                </div>
            </div>

            <label class="flex items-center gap-3 rounded-md border border-stone-200 px-4 py-3 text-sm font-medium text-stone-700">
                <input class="h-4 w-4 rounded border-stone-300 text-emerald-800 focus:ring-emerald-700" type="checkbox" name="is_anonymous" value="1" <?= $form['is_anonymous'] === '1' ? 'checked' : ''; ?>>
                Submit anonymously
            </label>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="request">Prayer request</label>
                <textarea class="mt-2 min-h-44 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="request" name="request" required><?= e($form['request']); ?></textarea>
            </div>

            <button class="rounded-md bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">
                Submit Prayer Request
            </button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
