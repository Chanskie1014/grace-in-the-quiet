<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function valid_service_status($status): string
{
    $status = strtolower(trim((string) $status));

    if ($status === '1') {
        return 'active';
    }

    if ($status === '0') {
        return 'inactive';
    }

    return in_array($status, ['active', 'inactive'], true) ? $status : 'active';
}

function format_price(?string $price): string
{
    if ($price === null || $price === '') {
        return 'Free';
    }

    return '$' . number_format((float) $price, 2);
}

function service_status_badge_class($status): string
{
    return valid_service_status($status) === 'active'
        ? 'bg-emerald-50 text-emerald-800'
        : 'bg-stone-100 text-stone-700';
}
