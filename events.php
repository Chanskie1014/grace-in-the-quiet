<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/event_helpers.php';

$pageTitle = 'Events and Webinars';
$currentPage = 'events';

$featuredStatement = db()->prepare(
    "SELECT *
     FROM events
     WHERE status = 'active' AND is_featured = 1
     ORDER BY CASE WHEN event_date >= NOW() THEN 0 ELSE 1 END, event_date ASC
     LIMIT 1"
);
$featuredStatement->execute();
$featuredEvent = $featuredStatement->fetch();

$eventsStatement = db()->prepare(
    "SELECT *
     FROM events
     WHERE status = 'active'
     ORDER BY CASE WHEN event_date >= NOW() THEN 0 ELSE 1 END,
              CASE WHEN event_date >= NOW() THEN event_date END ASC,
              event_date DESC"
);
$eventsStatement->execute();
$events = $eventsStatement->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Events and Webinars</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Gatherings for healing, journaling, and prayerful growth</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Join upcoming webinars and community events centered on Christian CBT coaching and reflective care.
            </p>
        </div>
    </section>

    <?php if ($featuredEvent): ?>
        <section class="bg-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-[1fr_1.1fr] md:items-center">
                <?php if ($featuredEvent['image']): ?>
                    <img class="aspect-[16/10] w-full rounded-lg object-cover" src="<?= e(base_url($featuredEvent['image'])); ?>" alt="">
                <?php else: ?>
                    <div class="aspect-[16/10] rounded-lg border border-stone-200 bg-[#f8f5ef]"></div>
                <?php endif; ?>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#9b6f68]">Featured Event</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950"><?= e($featuredEvent['title']); ?></h2>
                    <p class="mt-4 text-sm font-medium text-emerald-800"><?= e(format_event_date($featuredEvent['event_date'])); ?></p>
                    <p class="mt-2 text-sm text-stone-600"><?= e($featuredEvent['location'] ?: 'Online'); ?></p>
                    <p class="mt-5 text-base leading-7 text-stone-600"><?= e($featuredEvent['description']); ?></p>
                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('event-details.php?id=' . $featuredEvent['id'])); ?>">
                            View Details
                        </a>
                        <?php if ($featuredEvent['registration_link']): ?>
                            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e($featuredEvent['registration_link']); ?>" target="_blank" rel="noopener">
                                Register
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <?php if ($events === []): ?>
            <div class="rounded-lg border border-stone-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-stone-950">No events available yet</h2>
                <p class="mt-2 text-stone-600">Please check back soon for upcoming webinars and gatherings.</p>
            </div>
        <?php endif; ?>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($events as $event): ?>
                <article class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
                    <?php if ($event['image']): ?>
                        <a href="<?= e(base_url('event-details.php?id=' . $event['id'])); ?>">
                            <img class="aspect-[16/10] w-full object-cover" src="<?= e(base_url($event['image'])); ?>" alt="">
                        </a>
                    <?php endif; ?>
                    <div class="p-5">
                        <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-800">
                            <span><?= e(event_is_upcoming($event['event_date']) ? 'Upcoming' : 'Past'); ?></span>
                            <?php if ((int) $event['is_featured'] === 1): ?>
                                <span>Featured</span>
                            <?php endif; ?>
                        </div>
                        <h2 class="mt-3 text-xl font-semibold leading-7 text-stone-950">
                            <a class="hover:text-emerald-800" href="<?= e(base_url('event-details.php?id=' . $event['id'])); ?>">
                                <?= e($event['title']); ?>
                            </a>
                        </h2>
                        <p class="mt-3 text-sm font-medium text-emerald-800"><?= e(format_event_date($event['event_date'])); ?></p>
                        <p class="mt-1 text-sm text-stone-500"><?= e($event['location'] ?: 'Online'); ?></p>
                        <?php if ($event['description']): ?>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-stone-600"><?= e($event['description']); ?></p>
                        <?php endif; ?>
                        <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                            <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('event-details.php?id=' . $event['id'])); ?>">
                                Details
                            </a>
                            <?php if ($event['registration_link']): ?>
                                <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e($event['registration_link']); ?>" target="_blank" rel="noopener">
                                    Register
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
