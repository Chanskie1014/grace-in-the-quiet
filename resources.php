<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/resource_helpers.php';

$pageTitle = 'Journaling Resources';
$currentPage = 'resources';
$resources = db()
    ->query('SELECT * FROM resources ORDER BY created_at DESC')
    ->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Journaling Resources</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Printable worksheets for quiet reflection</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-stone-600">
                Downloadable PDFs for journaling, prayerful reflection, and faith-rooted emotional care.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <?php if ($resources === []): ?>
            <div class="rounded-lg border border-stone-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-stone-950">No resources available yet</h2>
                <p class="mt-2 text-stone-600">Please check back soon for new journaling worksheets.</p>
            </div>
        <?php endif; ?>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($resources as $resource): ?>
                <?php
                $absolutePath = resource_absolute_path($resource['file_path']);
                $fileSize = $absolutePath ? format_file_size(filesize($absolutePath)) : 'Unavailable';
                ?>
                <article class="flex flex-col rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="flex-1">
                        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#9b6f68]">PDF Worksheet</p>
                        <h2 class="mt-3 text-2xl font-semibold leading-8 text-stone-950"><?= e($resource['title']); ?></h2>
                        <p class="mt-4 text-sm leading-6 text-stone-600"><?= e($resource['description']); ?></p>
                    </div>
                    <div class="mt-6 border-t border-stone-200 pt-5">
                        <div class="flex flex-wrap gap-3 text-xs font-medium text-stone-500">
                            <span><?= e($fileSize); ?></span>
                            <span><?= e((string) ($resource['download_count'] ?? 0)); ?> downloads</span>
                        </div>
                        <a class="mt-4 inline-flex w-full justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('download-resource.php?id=' . $resource['id'])); ?>">
                            Download PDF
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
