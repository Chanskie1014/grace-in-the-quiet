<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/settings_helpers.php';

$currentPage = $currentPage ?? '';
$siteSettings = $siteSettings ?? loadSiteSettings();
$siteName = (string) ($siteSettings['site_name'] ?? DEFAULT_SITE_NAME);
$siteLogo = $siteSettings['logo'] ?? null;
$navItems = [
    'home' => ['label' => 'Home', 'href' => base_url('index.php')],
    'about' => ['label' => 'About', 'href' => base_url('about.php')],
    'services' => ['label' => 'Services', 'href' => base_url('services.php')],
    'blog' => ['label' => 'Blog', 'href' => base_url('blog.php')],
    'resources' => ['label' => 'Resources', 'href' => base_url('resources.php')],
    'events' => ['label' => 'Events', 'href' => base_url('events.php')],
    'prayer' => ['label' => 'Prayer', 'href' => base_url('prayer-request.php')],
    'donate' => ['label' => 'Donate', 'href' => base_url('donate.php')],
    'contact' => ['label' => 'Contact', 'href' => base_url('contact.php')],
];
?>
<header class="border-b border-stone-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4" aria-label="Primary navigation">
        <a class="flex min-w-0 items-center gap-3 text-lg font-semibold tracking-wide text-emerald-900" href="<?= e(base_url('index.php')); ?>">
            <?php if ($siteLogo): ?>
                <img class="h-10 w-10 shrink-0 rounded-md object-contain" src="<?= e(base_url($siteLogo)); ?>" alt="<?= e($siteName); ?> logo">
            <?php endif; ?>
            <span class="truncate"><?= e($siteName); ?></span>
        </a>
        <button
            type="button"
            class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-stone-200 text-stone-700 md:hidden"
            data-mobile-menu-button
            aria-controls="primary-menu"
            aria-expanded="false"
        >
            <span class="sr-only">Open navigation</span>
            <span class="block h-0.5 w-5 bg-current"></span>
        </button>
        <div id="primary-menu" class="hidden absolute left-0 right-0 top-[73px] z-20 border-b border-stone-200 bg-white px-4 py-3 shadow-sm md:static md:block md:border-0 md:bg-transparent md:p-0 md:shadow-none" data-mobile-menu>
            <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">
                <?php foreach ($navItems as $key => $item): ?>
                    <a class="rounded-md px-3 py-2 text-sm font-medium <?= e(active_class($key, $currentPage)); ?>" href="<?= e($item['href']); ?>">
                        <?= e($item['label']); ?>
                    </a>
                <?php endforeach; ?>
                <a class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/login.php')); ?>">
                    Admin
                </a>
            </div>
        </div>
    </nav>
</header>
