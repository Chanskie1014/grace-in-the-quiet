<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/service_helpers.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM services WHERE id = :id AND status = :status LIMIT 1');
$statement->execute([
    'id' => $id,
    'status' => 'active',
]);
$service = $statement->fetch();

if (!$service) {
    http_response_code(404);
    $pageTitle = 'Service Not Found';
    $currentPage = 'services';
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
    ?>
    <main class="mx-auto max-w-3xl px-4 py-16 text-center">
        <h1 class="text-3xl font-semibold text-stone-950">Service not found</h1>
        <p class="mt-3 text-stone-600">This service may be unavailable or inactive.</p>
        <a class="mt-6 inline-flex rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('services.php')); ?>">Back to Services</a>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$inquiryHref = base_url('booking.php?service_id=' . $service['id']);

$pageTitle = $service['title'];
$currentPage = 'services';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <article class="mx-auto max-w-5xl px-4 py-10 md:py-14">
        <a class="text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e(base_url('services.php')); ?>">Back to Services</a>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_320px] lg:items-start">
            <section>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800"><?= e($service['duration']); ?></p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-stone-950 md:text-5xl"><?= e($service['title']); ?></h1>
                <div class="mt-8 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-stone-950">Service Overview</h2>
                    <div class="mt-4 whitespace-pre-line text-base leading-8 text-stone-700"><?= e($service['description']); ?></div>
                </div>
            </section>

            <aside id="service-inquiry" class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]">Inquiry</p>
                <p class="mt-4 text-3xl font-semibold text-emerald-900"><?= e(format_price($service['price'])); ?></p>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4 border-t border-stone-200 pt-3">
                        <dt class="font-medium text-stone-600">Duration</dt>
                        <dd class="text-right text-stone-900"><?= e($service['duration']); ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-stone-200 pt-3">
                        <dt class="font-medium text-stone-600">Status</dt>
                        <dd class="text-right text-emerald-800">Active</dd>
                    </div>
                </dl>
                <a class="mt-6 inline-flex w-full justify-center rounded-md bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e($inquiryHref); ?>">
                    Inquire About This Service
                </a>
            </aside>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
