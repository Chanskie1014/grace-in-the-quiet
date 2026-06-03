<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/event_helpers.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare("SELECT * FROM events WHERE id = :id AND status = 'active' LIMIT 1");
$statement->execute(['id' => $id]);
$event = $statement->fetch();

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Event Not Found';
    $currentPage = 'events';
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
    ?>
    <main class="mx-auto max-w-3xl px-4 py-16 text-center">
        <h1 class="text-3xl font-semibold text-stone-950">Event not found</h1>
        <p class="mt-3 text-stone-600">This event may be inactive or no longer available.</p>
        <a class="mt-6 inline-flex rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('events.php')); ?>">Back to Events</a>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $event['title'];
$currentPage = 'events';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <article class="mx-auto max-w-5xl px-4 py-10 md:py-14">
        <a class="text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e(base_url('events.php')); ?>">Back to Events</a>

        <?php if ($event['image']): ?>
            <img class="mt-8 aspect-[16/9] w-full rounded-lg object-cover" src="<?= e(base_url($event['image'])); ?>" alt="">
        <?php endif; ?>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_320px] lg:items-start">
            <section>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800"><?= e(event_is_upcoming($event['event_date']) ? 'Upcoming Event' : 'Past Event'); ?></p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-stone-950 md:text-5xl"><?= e($event['title']); ?></h1>
                <div class="mt-8 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-stone-950">Event Details</h2>
                    <div class="mt-4 whitespace-pre-line text-base leading-8 text-stone-700"><?= e($event['description']); ?></div>
                </div>
            </section>

            <aside class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]">When and Where</p>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="border-t border-stone-200 pt-3">
                        <dt class="font-medium text-stone-600">Date</dt>
                        <dd class="mt-1 text-stone-950"><?= e(format_event_date($event['event_date'])); ?></dd>
                    </div>
                    <div class="border-t border-stone-200 pt-3">
                        <dt class="font-medium text-stone-600">Location</dt>
                        <dd class="mt-1 text-stone-950"><?= e($event['location'] ?: 'Online'); ?></dd>
                    </div>
                </dl>
                <?php if ($event['registration_link']): ?>
                    <a class="mt-6 inline-flex w-full justify-center rounded-md bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e($event['registration_link']); ?>" target="_blank" rel="noopener">
                        Register for Event
                    </a>
                <?php endif; ?>
            </aside>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
