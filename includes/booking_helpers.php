<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function valid_booking_status($status): string
{
    $status = strtolower(trim((string) $status));
    $allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

    return in_array($status, $allowedStatuses, true) ? $status : 'pending';
}

function booking_status_badge_class($status): string
{
    return match (valid_booking_status($status)) {
        'confirmed' => 'bg-emerald-50 text-emerald-800',
        'completed' => 'bg-stone-100 text-stone-700',
        'cancelled' => 'bg-rose-50 text-rose-800',
        default => 'bg-amber-50 text-amber-800',
    };
}

function format_booking_date(?string $date): string
{
    if (!$date) {
        return 'Not set';
    }

    return date('F j, Y', strtotime($date));
}
