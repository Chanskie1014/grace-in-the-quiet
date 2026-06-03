<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/donation_helpers.php';

$pageTitle = 'Donate';
$currentPage = 'donate';
$settings = active_donation_settings();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Support the Ministry</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Help create quiet spaces for healing, Scripture, and care</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Your generosity helps <?= e($siteName); ?> continue serving people through biblical encouragement,
                reflective resources, and Christ-centered support.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Why Donate</p>
                <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950">Your support helps the ministry reach people with practical care</h2>
            </div>
            <div class="mt-8 grid gap-8 md:grid-cols-3">
                <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-5 shadow-sm">
                    <h3 class="text-lg font-semibold text-stone-950">Bible Distribution</h3>
                    <p class="mt-3 text-sm leading-6 text-stone-600">Support access to Bibles and faith-rooted materials for those who need encouragement.</p>
                </article>
                <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-5 shadow-sm">
                    <h3 class="text-lg font-semibold text-stone-950">Resource Creation</h3>
                    <p class="mt-3 text-sm leading-6 text-stone-600">Help create journaling guides, devotionals, and practical tools for quiet reflection.</p>
                </article>
                <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-5 shadow-sm">
                    <h3 class="text-lg font-semibold text-stone-950">Webinar Support and Outreach</h3>
                    <p class="mt-3 text-sm leading-6 text-stone-600">Sustain webinars, prayerful support, and Christ-centered healing resources for the community.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <?php if (!$settings): ?>
            <div class="rounded-lg border border-stone-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-stone-950">Donations are currently unavailable</h2>
                <p class="mt-2 text-stone-600">Please check back soon for updated donation details.</p>
            </div>
        <?php else: ?>
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Donation Methods</p>
                <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950">Give through the option that works best for you</h2>
                <p class="mt-4 text-base leading-7 text-stone-600"><?= e($settings['donation_message']); ?></p>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold text-stone-950">GCash</h3>
                    <?php if ($settings['gcash_name']): ?>
                        <p class="mt-4 text-sm font-medium text-stone-500">Name</p>
                        <p class="mt-1 text-base font-semibold text-stone-900"><?= e($settings['gcash_name']); ?></p>
                    <?php endif; ?>
                    <?php if ($settings['gcash_number']): ?>
                        <p class="mt-4 text-sm font-medium text-stone-500">Number</p>
                        <p class="mt-1 text-base font-semibold text-stone-900"><?= e($settings['gcash_number']); ?></p>
                    <?php endif; ?>
                    <?php if ($settings['gcash_qr']): ?>
                        <img class="mt-5 aspect-square w-full max-w-64 rounded-md border border-stone-200 object-cover" src="<?= e(base_url($settings['gcash_qr'])); ?>" alt="GCash QR code">
                    <?php endif; ?>
                </article>

                <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold text-stone-950">PayPal</h3>
                    <p class="mt-4 text-sm leading-6 text-stone-600">Give securely through PayPal.</p>
                    <?php if ($settings['paypal_link']): ?>
                        <a class="mt-5 inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e($settings['paypal_link']); ?>" target="_blank" rel="noopener">
                            Donate via PayPal
                        </a>
                    <?php endif; ?>
                </article>

                <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold text-stone-950">Bank</h3>
                    <?php if ($settings['bank_details']): ?>
                        <div class="mt-4 whitespace-pre-line text-sm leading-6 text-stone-700"><?= e($settings['bank_details']); ?></div>
                    <?php else: ?>
                        <p class="mt-4 text-sm leading-6 text-stone-600">Bank details will be posted soon.</p>
                    <?php endif; ?>
                </article>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
