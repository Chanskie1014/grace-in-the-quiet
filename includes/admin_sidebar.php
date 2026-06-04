<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$currentPage = $currentPage ?? 'dashboard';
$adminNavItems = [
    'dashboard' => ['label' => 'Dashboard', 'href' => base_url('admin/dashboard.php')],
    'blogs' => ['label' => 'Blog Management', 'href' => base_url('admin/blogs/index.php')],
    'categories' => ['label' => 'Blog Categories', 'href' => base_url('admin/categories/index.php')],
    'resources' => ['label' => 'Resource Management', 'href' => base_url('admin/resources/index.php')],
    'events' => ['label' => 'Event Management', 'href' => base_url('admin/events/index.php')],
    'services' => ['label' => 'Service Management', 'href' => base_url('admin/services/index.php')],
    'testimonials' => ['label' => 'Testimonials', 'href' => base_url('admin/testimonials/index.php')],
    'coach-profile' => ['label' => 'Coach Profile', 'href' => base_url('admin/coach-profile/index.php')],
    'inquiries' => ['label' => 'Contact Messages', 'href' => base_url('admin/inquiries/index.php')],
    'bookings' => ['label' => 'Bookings', 'href' => base_url('admin/bookings/index.php')],
    'prayers' => ['label' => 'Prayer Requests', 'href' => base_url('admin/prayer-requests/index.php')],
    'donations' => ['label' => 'Donation Settings', 'href' => base_url('admin/donations/index.php')],
    'settings' => ['label' => 'Site Settings', 'href' => base_url('admin/settings/index.php')],
];
?>
<div class="admin-mobile-bar border-b border-stone-200 bg-white px-4 py-3 lg:hidden">
    <button
        type="button"
        class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-stone-200 text-stone-700"
        data-admin-menu-button
        aria-controls="admin-sidebar"
        aria-expanded="false"
    >
        <span class="sr-only">Open admin navigation</span>
        <span class="block h-0.5 w-5 bg-current"></span>
    </button>
    <a class="text-base font-semibold text-emerald-900" href="<?= e(base_url('admin/dashboard.php')); ?>">
        Grace Admin
    </a>
</div>
<div class="admin-sidebar-overlay lg:hidden" data-admin-overlay></div>
<aside id="admin-sidebar" class="admin-sidebar border-r border-stone-200 bg-white" data-admin-sidebar>
    <div class="flex items-center justify-between px-5 py-5">
        <a class="block text-lg font-semibold text-emerald-900" href="<?= e(base_url('admin/dashboard.php')); ?>">
            Grace Admin
        </a>
        <button
            type="button"
            class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-stone-200 text-stone-700 lg:hidden"
            data-admin-menu-close
            aria-controls="admin-sidebar"
            aria-expanded="false"
        >
            <span class="sr-only">Close admin navigation</span>
            <span class="block h-0.5 w-5 bg-current"></span>
        </button>
    </div>
    <nav class="px-3 pb-5" aria-label="Admin navigation">
        <div class="space-y-1">
            <?php foreach ($adminNavItems as $key => $item): ?>
                <a class="block rounded-md px-3 py-2 text-sm font-medium <?= e(active_class($key, $currentPage)); ?>" href="<?= e($item['href']); ?>">
                    <?= e($item['label']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="mt-6 border-t border-stone-200 pt-4">
            <a class="block rounded-md px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" href="<?= e(base_url('admin/logout.php')); ?>">
                Logout
            </a>
        </div>
    </nav>
</aside>
