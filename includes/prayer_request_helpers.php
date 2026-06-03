<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function valid_prayer_status($status): string
{
    $status = strtolower(trim((string) $status));
    $allowedStatuses = ['new', 'reviewed', 'prayed_for'];

    return in_array($status, $allowedStatuses, true) ? $status : 'new';
}

function prayer_status_label($status): string
{
    return match (valid_prayer_status($status)) {
        'reviewed' => 'Reviewed',
        'prayed_for' => 'Prayed For',
        default => 'New',
    };
}

function prayer_status_badge_class($status): string
{
    return match (valid_prayer_status($status)) {
        'reviewed' => 'bg-amber-50 text-amber-800',
        'prayed_for' => 'bg-emerald-50 text-emerald-800',
        default => 'bg-sky-50 text-sky-800',
    };
}

function format_prayer_date(?string $date): string
{
    if (!$date) {
        return 'Date unavailable';
    }

    return date('F j, Y g:i A', strtotime($date));
}

function prayer_request_name(array $request): string
{
    if ((int) ($request['is_anonymous'] ?? 0) === 1) {
        return 'Anonymous';
    }

    return (string) ($request['full_name'] ?: 'Name not provided');
}
