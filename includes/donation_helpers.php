<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

const DEFAULT_DONATION_MESSAGE = 'Your support helps us provide Bibles, journaling resources, and Christ-centered healing materials to those in need.';

function default_donation_settings(): array
{
    return [
        'id' => null,
        'gcash_name' => '',
        'gcash_number' => '',
        'gcash_qr' => null,
        'paypal_link' => '',
        'bank_details' => '',
        'donation_message' => DEFAULT_DONATION_MESSAGE,
        'is_active' => '0',
        'updated_at' => null,
    ];
}

function valid_donation_status($status): string
{
    return (string) (int) ((string) $status === '1');
}

function donation_settings(): array
{
    $statement = db()->prepare('SELECT * FROM donation_settings ORDER BY id ASC LIMIT 1');
    $statement->execute();
    $settings = $statement->fetch();

    if ($settings) {
        return array_merge(default_donation_settings(), $settings);
    }

    $insert = db()->prepare(
        'INSERT INTO donation_settings (donation_message, is_active)
         VALUES (:donation_message, :is_active)'
    );
    $insert->execute([
        'donation_message' => DEFAULT_DONATION_MESSAGE,
        'is_active' => 0,
    ]);

    $settings = default_donation_settings();
    $settings['id'] = (int) db()->lastInsertId();

    return $settings;
}

function active_donation_settings(): ?array
{
    $statement = db()->prepare('SELECT * FROM donation_settings WHERE is_active = 1 ORDER BY id ASC LIMIT 1');
    $statement->execute();
    $settings = $statement->fetch();

    return $settings ? array_merge(default_donation_settings(), $settings) : null;
}

function upload_gcash_qr(array $file, ?string $currentImage = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentImage, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentImage, 'error' => 'GCash QR upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return ['path' => $currentImage, 'error' => 'GCash QR image must be 3MB or smaller.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $mimeType = is_file($tmpName) ? mime_content_type($tmpName) : '';
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mimeType])) {
        return ['path' => $currentImage, 'error' => 'GCash QR image must be JPG, PNG, or WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/donations';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'gcash-qr-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentImage, 'error' => 'Could not save the GCash QR image.'];
    }

    return ['path' => 'uploads/donations/' . $filename, 'error' => null];
}

function delete_gcash_qr(?string $imagePath): void
{
    if (!$imagePath || !str_starts_with(str_replace('\\', '/', $imagePath), 'uploads/donations/')) {
        return;
    }

    $absolutePath = realpath(dirname(__DIR__) . '/' . $imagePath);
    $baseDir = realpath(dirname(__DIR__) . '/uploads/donations');
    $basePrefix = rtrim($baseDir ?: '', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if ($absolutePath && $baseDir && str_starts_with($absolutePath, $basePrefix) && is_file($absolutePath)) {
        unlink($absolutePath);
    }
}
