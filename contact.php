<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/booking_helpers.php';
require_once __DIR__ . '/includes/settings_helpers.php';

$pageTitle = 'Contact';
$currentPage = 'contact';
$errors = [];
$form = [
    'full_name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = clean_input($_POST['full_name'] ?? '');
    $form['email'] = clean_input($_POST['email'] ?? '');
    $form['subject'] = clean_input($_POST['subject'] ?? '');
    $form['message'] = clean_input($_POST['message'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($form['full_name'] === '' || strlen($form['full_name']) > 120) {
        $errors[] = 'Full name is required and must be 120 characters or fewer.';
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) {
        $errors[] = 'A valid email address is required.';
    }

    if ($form['subject'] === '' || strlen($form['subject']) > 180) {
        $errors[] = 'Subject is required and must be 180 characters or fewer.';
    }

    if ($form['message'] === '') {
        $errors[] = 'Message is required.';
    }

    if ($errors === []) {
        $statement = db()->prepare(
            'INSERT INTO inquiries (full_name, email, subject, message)
             VALUES (:full_name, :email, :subject, :message)'
        );
        $statement->execute($form);

        flash_set('success', 'Thank you for reaching out. Your message has been sent.');
        redirect(base_url('contact.php'));
    }
}

$flash = flash_get();
$siteSettings = loadSiteSettings();
$contactEmail = (string) ($siteSettings['email'] ?? '');
$contactPhone = (string) ($siteSettings['phone'] ?? '');
$contactAddress = (string) ($siteSettings['address'] ?? '');
$contactItems = [
    [
        'label' => 'Email',
        'value' => $contactEmail,
        'href' => $contactEmail ? 'mailto:' . $contactEmail : '',
    ],
    [
        'label' => 'Phone',
        'value' => $contactPhone,
        'href' => $contactPhone ? 'tel:' . preg_replace('/[^0-9+]/', '', $contactPhone) : '',
    ],
    [
        'label' => 'Address',
        'value' => $contactAddress,
        'href' => '',
    ],
];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Contact</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Send a message</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Reach out about coaching, resources, or community support.
            </p>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-6 px-4 py-10 lg:grid-cols-[0.82fr_1.18fr]">
        <?php if ($flash): ?>
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 lg:col-span-2">
                <?= e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 lg:col-span-2">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <aside class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800">Contact Details</p>
            <h2 class="mt-3 text-2xl font-semibold text-stone-950">Reach <?= e($siteName); ?></h2>
            <div class="mt-6 space-y-5">
                <?php foreach ($contactItems as $item): ?>
                    <?php if ($item['value']): ?>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#9b6f68]"><?= e($item['label']); ?></p>
                            <?php if ($item['href']): ?>
                                <a class="mt-1 block text-sm font-medium leading-6 text-stone-700 hover:text-emerald-800" href="<?= e($item['href']); ?>">
                                    <?= e($item['value']); ?>
                                </a>
                            <?php else: ?>
                                <p class="mt-1 text-sm font-medium leading-6 text-stone-700"><?= nl2br(e($item['value'])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (!$contactEmail && !$contactPhone && !$contactAddress): ?>
                    <p class="text-sm leading-6 text-stone-600">Contact information will appear here once it is added in Site Settings.</p>
                <?php endif; ?>
            </div>
        </aside>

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

            <div>
                <label class="block text-sm font-medium text-stone-700" for="subject">Subject</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="subject" name="subject" value="<?= e($form['subject']); ?>" maxlength="180" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="message">Message</label>
                <textarea class="mt-2 min-h-40 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="message" name="message" required><?= e($form['message']); ?></textarea>
            </div>

            <button class="rounded-md bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">
                Send Message
            </button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
