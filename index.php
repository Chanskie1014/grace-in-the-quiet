<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/service_helpers.php';
require_once __DIR__ . '/includes/blog_helpers.php';
require_once __DIR__ . '/includes/resource_helpers.php';
require_once __DIR__ . '/includes/event_helpers.php';
require_once __DIR__ . '/includes/testimonial_helpers.php';
require_once __DIR__ . '/includes/donation_helpers.php';
require_once __DIR__ . '/includes/coach.php';

$pageTitle = 'Home';
$currentPage = 'home';

$servicesStatement = db()->prepare(
    "SELECT *
     FROM services
     WHERE status = 'active'
     ORDER BY created_at DESC
     LIMIT 3"
);
$servicesStatement->execute();
$featuredServices = $servicesStatement->fetchAll();

$blogsStatement = db()->prepare(
    "SELECT b.id, b.category_id, b.title, b.slug, b.featured_image, b.excerpt, b.published_at, c.name AS category_name
     FROM blogs b
     LEFT JOIN blog_categories c ON c.id = b.category_id
     WHERE b.status = 'published' AND b.published_at <= NOW()
     ORDER BY b.published_at DESC, b.created_at DESC
     LIMIT 3"
);
$blogsStatement->execute();
$latestBlogs = $blogsStatement->fetchAll();

$resourcesStatement = db()->prepare(
    'SELECT *
     FROM resources
     ORDER BY created_at DESC
     LIMIT 3'
);
$resourcesStatement->execute();
$featuredResources = $resourcesStatement->fetchAll();

$eventsStatement = db()->prepare(
    "SELECT *
     FROM events
     WHERE status = 'active' AND event_date >= NOW()
     ORDER BY is_featured DESC, event_date ASC
     LIMIT 3"
);
$eventsStatement->execute();
$upcomingEvents = $eventsStatement->fetchAll();

$donationSettings = active_donation_settings();
$donationMessage = $donationSettings['donation_message'] ?? DEFAULT_DONATION_MESSAGE;
$testimonialLimit = 3;
$coach = getCoachProfile();
$coachName = (string) ($coach['full_name'] ?? DEFAULT_COACH_FULL_NAME);
$coachHeadline = (string) ($coach['headline'] ?? DEFAULT_COACH_HEADLINE);
$coachBio = (string) ($coach['short_bio'] ?? DEFAULT_COACH_SHORT_BIO);
$coachImage = $coach['image'] ?? null;
$coachHeadlineParts = coach_headline_parts($coachHeadline);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-[1.08fr_0.92fr] md:items-center md:py-20">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Christian CBT Coaching and Quiet Care</p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-stone-950 md:text-6xl"><?= e($siteName); ?></h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-stone-600">
                    A faith-rooted space for healing, prayer, journaling, devotionals, and gentle coaching support
                    for people learning to process life with biblical truth and grace.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a class="inline-flex justify-center rounded-md bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('services.php')); ?>">
                        Explore Services
                    </a>
                    <a class="inline-flex justify-center rounded-md border border-stone-300 bg-white px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('prayer-request.php')); ?>">
                        Send Prayer Request
                    </a>
                </div>
            </div>

            <div class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <div class="rounded-md bg-[#e8efe3] p-5">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-900">A quiet place to begin again</p>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-md bg-white/80 p-4">
                            <p class="text-3xl font-semibold text-[#9b6f68]">01</p>
                            <p class="mt-2 text-sm leading-6 text-stone-700">Reflect with Scripture and guided journaling.</p>
                        </div>
                        <div class="rounded-md bg-white/80 p-4">
                            <p class="text-3xl font-semibold text-[#9b6f68]">02</p>
                            <p class="mt-2 text-sm leading-6 text-stone-700">Receive gentle coaching and prayerful support.</p>
                        </div>
                    </div>
                    <div class="mt-4 rounded-md bg-[#fbf8f3] p-4">
                        <p class="text-sm leading-6 text-stone-700">
                            Healing does not have to be rushed. <?= e($siteName); ?> offers practical, Christ-centered care for the slow work of renewal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-[0.8fr_1.2fr] md:items-center md:py-16">
            <div class="overflow-hidden rounded-lg border border-stone-200 bg-[#fbf8f3] shadow-sm">
                <div class="aspect-[4/5] bg-[#e8efe3]">
                    <?php if ($coachImage): ?>
                        <img class="h-full w-full object-cover" src="<?= e(base_url($coachImage)); ?>" alt="<?= e($coachName); ?>">
                    <?php else: ?>
                        <div class="flex h-full items-center justify-center text-4xl font-semibold text-emerald-900">
                            <?= e(strtoupper(substr($coachName, 0, 2))); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Meet Your Coach</p>
                <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl"><?= e($coachName); ?></h2>
                <div class="mt-5 flex flex-wrap gap-2">
                    <?php foreach ($coachHeadlineParts as $headlinePart): ?>
                        <span class="rounded-full border border-stone-200 bg-[#fbf8f3] px-3 py-1 text-sm font-semibold text-emerald-800"><?= e($headlinePart); ?></span>
                    <?php endforeach; ?>
                </div>
                <p class="mt-5 text-base leading-8 text-stone-600">
                    <?= e($coachBio); ?>
                </p>
                <a class="mt-5 inline-flex text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e(base_url('about.php')); ?>">
                    Read Coach Profile
                </a>
            </div>
        </div>
    </section>

    <section class="border-y border-stone-200 bg-[#f8f5ef]">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-12 md:grid-cols-2 md:py-16">
            <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#9b6f68]">Mission</p>
                <h2 class="mt-3 text-2xl font-semibold text-stone-950">To create a safe and grace-filled space</h2>
                <p class="mt-4 text-sm leading-7 text-stone-600">
                    Where individuals can experience God&apos;s healing, renew their minds through His truth, and grow in their identity in Christ.
                </p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#9b6f68]">Vision</p>
                <h2 class="mt-3 text-2xl font-semibold text-stone-950">A Christ-centered community where hearts are healed</h2>
                <p class="mt-4 text-sm leading-7 text-stone-600">
                    Minds are renewed, lives are restored, and people extend God&apos;s comfort to others.
                </p>
            </article>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Featured Services</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl">Coaching support for faith-rooted healing</h2>
                </div>
                <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('services.php')); ?>">
                    View All Services
                </a>
            </div>

            <?php if ($featuredServices === []): ?>
                <div class="mt-8 rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 text-stone-600 shadow-sm">
                    No active services yet. Add services in the CMS to feature them here.
                </div>
            <?php else: ?>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <?php foreach ($featuredServices as $service): ?>
                        <article class="flex flex-col rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 shadow-sm">
                            <div class="flex-1">
                                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]"><?= e($service['duration']); ?></p>
                                <h3 class="mt-3 text-xl font-semibold leading-7 text-stone-950"><?= e($service['title']); ?></h3>
                                <p class="mt-4 line-clamp-4 text-sm leading-6 text-stone-600"><?= e($service['description']); ?></p>
                            </div>
                            <div class="mt-6 border-t border-stone-200 pt-5">
                                <p class="text-lg font-semibold text-emerald-900"><?= e(format_price($service['price'])); ?></p>
                                <a class="mt-4 inline-flex w-full justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('service-details.php?id=' . $service['id'])); ?>">
                                    View Service
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="border-y border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Latest Blogs</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl">Devotionals for quiet reflection</h2>
                </div>
                <a class="inline-flex justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('blog.php')); ?>">
                    Read More
                </a>
            </div>

            <?php if ($latestBlogs === []): ?>
                <div class="mt-8 rounded-lg border border-stone-200 bg-white p-6 text-stone-600 shadow-sm">
                    No published blog posts yet. Publish devotionals in the CMS to show them here.
                </div>
            <?php else: ?>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <?php foreach ($latestBlogs as $blog): ?>
                        <article class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
                            <?php if ($blog['featured_image']): ?>
                                <a href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($blog['slug']))); ?>">
                                    <img class="aspect-[16/10] w-full object-cover" src="<?= e(base_url($blog['featured_image'])); ?>" alt="">
                                </a>
                            <?php endif; ?>
                            <div class="p-5">
                                <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-800">
                                    <span><?= e($blog['category_name'] ?? 'Uncategorized'); ?></span>
                                    <span><?= e(format_date($blog['published_at'])); ?></span>
                                </div>
                                <h3 class="mt-3 text-xl font-semibold leading-7 text-stone-950">
                                    <a class="hover:text-emerald-800" href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($blog['slug']))); ?>">
                                        <?= e($blog['title']); ?>
                                    </a>
                                </h3>
                                <?php if ($blog['excerpt']): ?>
                                    <p class="mt-3 line-clamp-3 text-sm leading-6 text-stone-600"><?= e($blog['excerpt']); ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Resources</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl">Journaling tools for prayerful processing</h2>
                </div>
                <a class="inline-flex justify-center rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('resources.php')); ?>">
                    Browse Resources
                </a>
            </div>

            <?php if ($featuredResources === []): ?>
                <div class="mt-8 rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 text-stone-600 shadow-sm">
                    No resources available yet. Add PDF resources in the CMS to show them here.
                </div>
            <?php else: ?>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <?php foreach ($featuredResources as $resource): ?>
                        <?php
                        $absolutePath = resource_absolute_path($resource['file_path']);
                        $fileSize = $absolutePath ? format_file_size(filesize($absolutePath)) : 'Unavailable';
                        ?>
                        <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-6 shadow-sm">
                            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]">PDF Worksheet</p>
                            <h3 class="mt-3 text-xl font-semibold leading-7 text-stone-950"><?= e($resource['title']); ?></h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-stone-600"><?= e($resource['description']); ?></p>
                            <div class="mt-5 flex flex-wrap gap-3 text-xs font-medium text-stone-500">
                                <span><?= e($fileSize); ?></span>
                                <span><?= e((string) ($resource['download_count'] ?? 0)); ?> downloads</span>
                            </div>
                            <a class="mt-5 inline-flex w-full justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('download-resource.php?id=' . $resource['id'])); ?>">
                                Download PDF
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="border-y border-stone-200 bg-[#f8f5ef]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Upcoming Events</p>
                    <h2 class="mt-3 text-3xl font-semibold leading-tight text-stone-950 md:text-4xl">Gatherings for learning, prayer, and renewal</h2>
                </div>
                <a class="inline-flex justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('events.php')); ?>">
                    View Events
                </a>
            </div>

            <?php if ($upcomingEvents === []): ?>
                <div class="mt-8 rounded-lg border border-stone-200 bg-white p-6 text-stone-600 shadow-sm">
                    No upcoming events yet. Add active future events in the CMS to show them here.
                </div>
            <?php else: ?>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <?php foreach ($upcomingEvents as $event): ?>
                        <article class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
                            <?php if ($event['image']): ?>
                                <a href="<?= e(base_url('event-details.php?id=' . $event['id'])); ?>">
                                    <img class="aspect-[16/10] w-full object-cover" src="<?= e(base_url($event['image'])); ?>" alt="">
                                </a>
                            <?php endif; ?>
                            <div class="p-5">
                                <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-800">
                                    <span>Upcoming</span>
                                    <?php if ((int) $event['is_featured'] === 1): ?>
                                        <span>Featured</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="mt-3 text-xl font-semibold leading-7 text-stone-950">
                                    <a class="hover:text-emerald-800" href="<?= e(base_url('event-details.php?id=' . $event['id'])); ?>">
                                        <?= e($event['title']); ?>
                                    </a>
                                </h3>
                                <p class="mt-3 text-sm font-medium text-emerald-800"><?= e(format_event_date($event['event_date'])); ?></p>
                                <p class="mt-1 text-sm text-stone-500"><?= e($event['location'] ?: 'Online'); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php require_once __DIR__ . '/includes/testimonial_section.php'; ?>

    <section class="bg-[#fbf8f3]">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-12 md:grid-cols-2 md:py-16">
            <article class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#9b6f68]">Donation CTA</p>
                <h2 class="mt-3 text-2xl font-semibold text-stone-950">Support Bibles, resources, and healing materials</h2>
                <p class="mt-4 text-sm leading-7 text-stone-600"><?= e($donationMessage); ?></p>
                <a class="mt-6 inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('donate.php')); ?>">
                    Support the Ministry
                </a>
            </article>

            <article class="rounded-lg border border-stone-200 bg-[#e8efe3] p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-900">Prayer CTA</p>
                <h2 class="mt-3 text-2xl font-semibold text-stone-950">Let us pray with you</h2>
                <p class="mt-4 text-sm leading-7 text-stone-700">
                    Share what you are carrying. You can send a prayer request with your name or submit it anonymously.
                </p>
                <a class="mt-6 inline-flex justify-center rounded-md border border-emerald-900 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 hover:bg-[#fbf8f3]" href="<?= e(base_url('prayer-request.php')); ?>">
                    Submit a Prayer Request
                </a>
            </article>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
