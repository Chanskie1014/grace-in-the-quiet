<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/booking_helpers.php';
require_once __DIR__ . '/../includes/prayer_request_helpers.php';

require_admin();

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$admin = current_admin();
$databaseAvailable = true;

function dashboard_icon(string $name): string
{
    $icons = [
        'blog' => '<path d="M5 5.5A2.5 2.5 0 0 1 7.5 3H19v16H7.5A2.5 2.5 0 0 0 5 21.5V5.5Z"/><path d="M5 5.5A2.5 2.5 0 0 1 7.5 8H19"/><path d="M9 12h6"/><path d="M9 15h4"/>',
        'resource' => '<path d="M6 3h8l4 4v17H6V3Z"/><path d="M14 3v5h5"/><path d="M9 13h6"/><path d="M9 17h6"/>',
        'event' => '<path d="M7 3v4"/><path d="M17 3v4"/><path d="M4 8h20"/><path d="M5 5h18v19H5V5Z"/><path d="M8 13h4"/><path d="M8 17h8"/>',
        'service' => '<path d="M12 3 4 8l8 5 8-5-8-5Z"/><path d="m4 13 8 5 8-5"/><path d="m4 18 8 5 8-5"/>',
        'message' => '<path d="M4 6h20v14H4V6Z"/><path d="m4 7 10 7 10-7"/>',
        'booking' => '<path d="M8 4v4"/><path d="M18 4v4"/><path d="M5 8h21"/><path d="M6 5h20v21H6V5Z"/><path d="m10 17 3 3 7-8"/>',
        'prayer' => '<path d="M12 21s-6-4.4-6-10a4 4 0 0 1 7-2.6A4 4 0 0 1 20 11c0 5.6-6 10-6 10h-2Z"/>',
        'testimonial' => '<path d="M6 5h18v13H9l-3 3V5Z"/><path d="M10 10h10"/><path d="M10 14h6"/>',
        'view' => '<path d="M3 12s4-7 11-7 11 7 11 7-4 7-11 7S3 12 3 12Z"/><path d="M14 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>',
        'check' => '<path d="m5 13 4 4L20 6"/>',
        'warning' => '<path d="M12 3 2 21h20L12 3Z"/><path d="M12 9v5"/><path d="M12 18h.01"/>',
    ];

    return '<svg class="h-5 w-5" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$name] ?? $icons['check']) . '</svg>';
}

function dashboard_date(?string $value): string
{
    if (!$value) {
        return 'No activity yet';
    }

    $timestamp = strtotime($value);

    return $timestamp ? date('M j, Y', $timestamp) : 'No activity yet';
}

function dashboard_relative_time(?string $value): string
{
    if (!$value) {
        return 'Date unavailable';
    }

    $timestamp = strtotime($value);

    if (!$timestamp) {
        return 'Date unavailable';
    }

    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'Just now';
    }

    if ($diff < 3600) {
        $minutes = (int) floor($diff / 60);
        return $minutes . ' minute' . ($minutes === 1 ? '' : 's') . ' ago';
    }

    if ($diff < 86400) {
        $hours = (int) floor($diff / 3600);
        return $hours . ' hour' . ($hours === 1 ? '' : 's') . ' ago';
    }

    if ($diff < 172800) {
        return 'Yesterday';
    }

    if ($diff < 604800) {
        $days = (int) floor($diff / 86400);
        return $days . ' days ago';
    }

    return date('M j, Y', $timestamp);
}

function dashboard_truncate(?string $value, int $length = 90): string
{
    $value = trim((string) $value);

    if (strlen($value) <= $length) {
        return $value;
    }

    return rtrim(substr($value, 0, $length - 3)) . '...';
}

$statCards = [
    'blogs' => ['label' => 'Blogs', 'icon' => 'blog', 'href' => base_url('admin/blogs/index.php'), 'date_sql' => 'MAX(COALESCE(published_at, created_at))'],
    'resources' => ['label' => 'Resources', 'icon' => 'resource', 'href' => base_url('admin/resources/index.php'), 'date_sql' => 'MAX(created_at)'],
    'events' => ['label' => 'Events', 'icon' => 'event', 'href' => base_url('admin/events/index.php'), 'date_sql' => 'MAX(created_at)'],
    'services' => ['label' => 'Services', 'icon' => 'service', 'href' => base_url('admin/services/index.php'), 'date_sql' => 'MAX(created_at)'],
    'testimonials' => ['label' => 'Testimonials', 'icon' => 'testimonial', 'href' => base_url('admin/testimonials/index.php'), 'date_sql' => 'MAX(created_at)'],
    'inquiries' => ['label' => 'Messages', 'icon' => 'message', 'href' => base_url('admin/inquiries/index.php'), 'date_sql' => 'MAX(created_at)'],
    'prayer_requests' => ['label' => 'Prayer Requests', 'icon' => 'prayer', 'href' => base_url('admin/prayer-requests/index.php'), 'date_sql' => 'MAX(created_at)'],
    'bookings' => ['label' => 'Bookings', 'icon' => 'booking', 'href' => base_url('admin/bookings/index.php'), 'date_sql' => 'MAX(created_at)'],
];

$stats = [];
$recentActivities = [];

try {
    foreach ($statCards as $table => $config) {
        $statement = db()->query("SELECT COUNT(*) AS total, {$config['date_sql']} AS last_updated FROM {$table}");
        $row = $statement->fetch() ?: [];
        $stats[$table] = [
            'total' => (int) ($row['total'] ?? 0),
            'last_updated' => $row['last_updated'] ?? null,
        ];
    }

    $recentMessages = db()
        ->query('SELECT id, full_name, subject, created_at FROM inquiries ORDER BY created_at DESC LIMIT 10')
        ->fetchAll();

    foreach ($recentMessages as $message) {
        $sender = trim((string) ($message['full_name'] ?? ''));
        $recentActivities[] = [
            'type' => 'message',
            'icon' => 'message',
            'title' => 'New contact message' . ($sender !== '' ? ' from ' . $sender : ''),
            'detail' => dashboard_truncate($message['subject'] ?? 'No subject provided', 110),
            'href' => base_url('admin/inquiries/view.php?id=' . $message['id']),
            'created_at' => $message['created_at'] ?? null,
        ];
    }

    $recentBookings = db()
        ->query(
            'SELECT b.id, b.full_name, b.preferred_date, b.status, b.created_at, s.title AS service_title
             FROM bookings b
             LEFT JOIN services s ON s.id = b.service_id
             ORDER BY b.created_at DESC
             LIMIT 10'
        )
        ->fetchAll();

    foreach ($recentBookings as $booking) {
        $client = trim((string) ($booking['full_name'] ?? ''));
        $serviceTitle = trim((string) ($booking['service_title'] ?? 'Service removed'));
        $recentActivities[] = [
            'type' => 'booking',
            'icon' => 'booking',
            'title' => 'New coaching booking' . ($client !== '' ? ' from ' . $client : ''),
            'detail' => $serviceTitle . ' - ' . format_booking_date($booking['preferred_date'] ?? null),
            'href' => base_url('admin/bookings/view.php?id=' . $booking['id']),
            'created_at' => $booking['created_at'] ?? null,
        ];
    }

    $recentPrayerRequests = db()
        ->query('SELECT id, full_name, request, is_anonymous, created_at FROM prayer_requests ORDER BY created_at DESC LIMIT 10')
        ->fetchAll();

    foreach ($recentPrayerRequests as $prayerRequest) {
        $recentActivities[] = [
            'type' => 'prayer',
            'icon' => 'prayer',
            'title' => 'Prayer request submitted',
            'detail' => dashboard_truncate(prayer_request_name($prayerRequest) . ': ' . ($prayerRequest['request'] ?? ''), 120),
            'href' => base_url('admin/prayer-requests/view.php?id=' . $prayerRequest['id']),
            'created_at' => $prayerRequest['created_at'] ?? null,
        ];
    }

    usort($recentActivities, static function (array $first, array $second): int {
        return strtotime((string) ($second['created_at'] ?? '')) <=> strtotime((string) ($first['created_at'] ?? ''));
    });

    $recentActivities = array_slice($recentActivities, 0, 10);
} catch (PDOException $exception) {
    $databaseAvailable = false;

    foreach ($statCards as $table => $config) {
        $stats[$table] = ['total' => 0, 'last_updated' => null];
    }
}

$quickActions = [
    ['label' => 'Add Blog', 'href' => base_url('admin/blogs/create.php'), 'icon' => 'blog'],
    ['label' => 'Add Resource', 'href' => base_url('admin/resources/create.php'), 'icon' => 'resource'],
    ['label' => 'Add Event', 'href' => base_url('admin/events/create.php'), 'icon' => 'event'],
    ['label' => 'Add Service', 'href' => base_url('admin/services/create.php'), 'icon' => 'service'],
    ['label' => 'View Website', 'href' => base_url('index.php'), 'icon' => 'view', 'external' => true],
];

require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white/95 px-4 py-4 shadow-sm sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-800">Welcome back, <?= e($admin['full_name'] ?? 'Admin'); ?></p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Dashboard</h1>
                <p class="mt-1 text-sm text-stone-600">Your focused CMS overview for content, conversations, prayer requests, and bookings.</p>
            </div>
            <a class="inline-flex w-fit items-center justify-center gap-2 rounded-md border border-stone-300 bg-white px-3.5 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-900" href="<?= e(base_url('index.php')); ?>" target="_blank" rel="noopener noreferrer">
                <?= dashboard_icon('view'); ?>
                View Website
            </a>
        </div>
    </div>

    <div class="mx-auto max-w-7xl space-y-5 px-4 py-5 sm:px-6 lg:px-8">
        <?php if (!$databaseAvailable): ?>
            <div class="rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                Dashboard data is unavailable until the database connection and schema are ready.
            </div>
        <?php endif; ?>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="CMS summary">
            <?php foreach ($statCards as $table => $config): ?>
                <a class="group flex min-h-32 flex-col justify-between rounded-lg border border-stone-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md" href="<?= e($config['href']); ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-stone-500"><?= e($config['label']); ?></p>
                            <p class="mt-2 text-3xl font-semibold leading-none text-stone-950"><?= e((string) ($stats[$table]['total'] ?? 0)); ?></p>
                        </div>
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-[#e8efe3] text-emerald-800 transition group-hover:bg-emerald-800 group-hover:text-white">
                            <?= dashboard_icon($config['icon']); ?>
                        </div>
                    </div>
                    <p class="mt-4 border-t border-stone-100 pt-3 text-xs font-medium text-stone-500">
                        Last updated: <?= e(dashboard_date($stats[$table]['last_updated'] ?? null)); ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="rounded-lg border border-stone-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-base font-semibold text-stone-950">Quick Actions</h2>
                <p class="text-sm text-stone-500">Create content or open the public site.</p>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <?php foreach ($quickActions as $action): ?>
                    <a class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-stone-200 bg-[#fbf8f3] px-3 py-2 text-sm font-semibold text-stone-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-900" href="<?= e($action['href']); ?>" <?= !empty($action['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <?= dashboard_icon($action['icon']); ?>
                        <?= e($action['label']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="rounded-lg border border-stone-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-stone-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-stone-950">Recent Activity</h2>
                    <p class="mt-1 text-sm text-stone-500">Latest contact messages, bookings, and prayer requests.</p>
                </div>
                <div class="flex flex-wrap gap-2 text-sm font-semibold">
                    <a class="rounded-md border border-stone-200 px-3 py-1.5 text-emerald-800 transition hover:bg-emerald-50" href="<?= e(base_url('admin/inquiries/index.php')); ?>">Messages</a>
                    <a class="rounded-md border border-stone-200 px-3 py-1.5 text-emerald-800 transition hover:bg-emerald-50" href="<?= e(base_url('admin/bookings/index.php')); ?>">Bookings</a>
                    <a class="rounded-md border border-stone-200 px-3 py-1.5 text-emerald-800 transition hover:bg-emerald-50" href="<?= e(base_url('admin/prayer-requests/index.php')); ?>">Prayer</a>
                </div>
            </div>
            <div class="divide-y divide-stone-100">
                <?php if ($recentActivities === []): ?>
                    <p class="px-4 py-6 text-sm text-stone-500">No recent activity yet.</p>
                <?php endif; ?>
                <?php foreach ($recentActivities as $activity): ?>
                    <?php
                    $activityAccent = match ($activity['type']) {
                        'booking' => 'bg-emerald-50 text-emerald-800 ring-emerald-100',
                        'prayer' => 'bg-[#f1efe5] text-stone-700 ring-stone-200',
                        default => 'bg-[#e8efe3] text-emerald-800 ring-emerald-100',
                    };
                    ?>
                    <a class="group block px-4 py-3.5 transition hover:bg-[#fbf8f3]" href="<?= e($activity['href']); ?>">
                        <div class="flex gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full ring-1 <?= e($activityAccent); ?>">
                                <?= dashboard_icon($activity['icon']); ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                    <p class="font-medium text-stone-900 group-hover:text-emerald-900"><?= e($activity['title']); ?></p>
                                    <time class="shrink-0 text-xs font-semibold text-stone-500" datetime="<?= e((string) ($activity['created_at'] ?? '')); ?>">
                                        <?= e(dashboard_relative_time($activity['created_at'] ?? null)); ?>
                                    </time>
                                </div>
                                <p class="mt-1 text-sm leading-6 text-stone-600"><?= e($activity['detail']); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
