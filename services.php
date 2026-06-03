<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/service_helpers.php';

$pageTitle = 'Services';
$currentPage = 'services';
$statement = db()->prepare("SELECT * FROM services WHERE status = :status ORDER BY created_at DESC");
$statement->execute(['status' => 'active']);
$services = $statement->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Christian CBT Coaching</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Services for gentle, faith-rooted healing</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Coaching support shaped by grace, practical reflection, and a quiet path toward emotional renewal.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <?php if ($services === []): ?>
            <div class="rounded-lg border border-stone-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-stone-950">No active services yet</h2>
                <p class="mt-2 text-stone-600">Please check back soon for available coaching services.</p>
            </div>
        <?php endif; ?>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($services as $service): ?>
                <article class="flex flex-col rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="flex-1">
                        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]"><?= e($service['duration']); ?></p>
                        <h2 class="mt-3 text-2xl font-semibold leading-8 text-stone-950"><?= e($service['title']); ?></h2>
                        <p class="mt-4 text-sm leading-6 text-stone-600"><?= e($service['description']); ?></p>
                    </div>
                    <div class="mt-6 border-t border-stone-200 pt-5">
                        <p class="text-xl font-semibold text-emerald-900"><?= e(format_price($service['price'])); ?></p>
                        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                            <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('service-details.php?id=' . $service['id'])); ?>">
                                View Details
                            </a>
                            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('booking.php?service_id=' . $service['id'])); ?>">
                                Inquire
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
