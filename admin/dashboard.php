<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

require_admin();

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$admin = current_admin();
$counts = [];
$countTables = [
    'blogs' => 'Blog Posts',
    'resources' => 'Resources',
    'events' => 'Events',
    'services' => 'Services',
    'testimonials' => 'Testimonials',
    'inquiries' => 'Contact Messages',
    'prayer_requests' => 'Prayer Requests',
    'bookings' => 'Bookings',
];

try {
    foreach ($countTables as $table => $label) {
        $statement = db()->query("SELECT COUNT(*) AS total FROM {$table}");
        $counts[$table] = (int) ($statement->fetch()['total'] ?? 0);
    }
} catch (PDOException $exception) {
    $counts = [];
}

require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Welcome back, <?= e($admin['full_name'] ?? 'Admin'); ?></p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Dashboard</h1>
            </div>
            <a class="inline-flex items-center justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('index.php')); ?>">
                View Website
            </a>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-8">
        <?php if ($counts === []): ?>
            <div class="mb-6 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                Dashboard counts are unavailable until the database schema is imported.
            </div>
        <?php endif; ?>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="CMS summary">
            <?php foreach ($countTables as $table => $label): ?>
                <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-stone-500"><?= e($label); ?></p>
                    <p class="mt-3 text-3xl font-semibold text-stone-950"><?= e((string) ($counts[$table] ?? 0)); ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="mt-8 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800">Phase 1 Ready</p>
                <h2 class="mt-3 text-xl font-semibold text-stone-950">Admin CMS foundation</h2>
                <p class="mt-3 text-sm leading-6 text-stone-600">
                    Authentication, session protection, reusable layout includes, and the protected dashboard are ready.
                    The menu is prepared for blog, resources, events, services, testimonials, messages, prayer requests,
                    donation settings, and site settings in the next phases.
                </p>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
