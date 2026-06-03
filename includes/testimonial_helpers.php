<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function valid_testimonial_status($status): string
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

function testimonial_status_badge_class($status): string
{
    return valid_testimonial_status($status) === 'active'
        ? 'bg-emerald-50 text-emerald-800'
        : 'bg-stone-100 text-stone-700';
}

function upload_testimonial_image(array $file, ?string $currentImage = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentImage, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentImage, 'error' => 'Image upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return ['path' => $currentImage, 'error' => 'Testimonial image must be 3MB or smaller.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $mimeType = is_file($tmpName) ? mime_content_type($tmpName) : '';
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mimeType])) {
        return ['path' => $currentImage, 'error' => 'Testimonial image must be JPG, PNG, or WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/testimonials';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'testimonial-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentImage, 'error' => 'Could not save the testimonial image.'];
    }

    return ['path' => 'uploads/testimonials/' . $filename, 'error' => null];
}

function delete_testimonial_image(?string $imagePath): void
{
    if (!$imagePath || !str_starts_with(str_replace('\\', '/', $imagePath), 'uploads/testimonials/')) {
        return;
    }

    $absolutePath = realpath(dirname(__DIR__) . '/' . $imagePath);
    $baseDir = realpath(dirname(__DIR__) . '/uploads/testimonials');
    $basePrefix = rtrim($baseDir ?: '', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if ($absolutePath && $baseDir && str_starts_with($absolutePath, $basePrefix) && is_file($absolutePath)) {
        unlink($absolutePath);
    }
}

function active_testimonials(?int $limit = null): array
{
    $sql = "SELECT id, full_name, occupation, testimonial, image, status, is_featured, created_at
            FROM testimonials
            WHERE status = 'active'
            ORDER BY is_featured DESC, created_at DESC";

    if ($limit !== null) {
        $sql .= ' LIMIT :limit';
    }

    $statement = db()->prepare($sql);

    if ($limit !== null) {
        $statement->bindValue('limit', max(1, $limit), PDO::PARAM_INT);
    }

    $statement->execute();

    return $statement->fetchAll();
}
