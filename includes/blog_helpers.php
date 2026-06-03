<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function generate_slug(string $value): string
{
    $slug = strtolower(trim($value));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?: '';
    $slug = trim($slug, '-');

    return $slug !== '' ? $slug : 'post';
}

function unique_slug(PDO $pdo, string $table, string $title, ?int $ignoreId = null): string
{
    $baseSlug = generate_slug($title);
    $slug = $baseSlug;
    $counter = 2;

    while (slug_exists($pdo, $table, $slug, $ignoreId)) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    return $slug;
}

function slug_exists(PDO $pdo, string $table, string $slug, ?int $ignoreId = null): bool
{
    $allowedTables = ['blog_categories', 'blogs'];

    if (!in_array($table, $allowedTables, true)) {
        return true;
    }

    $sql = "SELECT id FROM {$table} WHERE slug = :slug";
    $params = ['slug' => $slug];

    if ($ignoreId !== null) {
        $sql .= ' AND id != :id';
        $params['id'] = $ignoreId;
    }

    $sql .= ' LIMIT 1';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return (bool) $statement->fetch();
}

function upload_blog_image(array $file, ?string $currentImage = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentImage, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentImage, 'error' => 'Image upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['path' => $currentImage, 'error' => 'Featured image must be 2MB or smaller.'];
    }

    $tmpName = $file['tmp_name'] ?? '';
    $mimeType = mime_content_type($tmpName);
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mimeType])) {
        return ['path' => $currentImage, 'error' => 'Featured image must be JPG, PNG, or WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/blogs';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'blog-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentImage, 'error' => 'Could not save the featured image.'];
    }

    return ['path' => 'uploads/blogs/' . $filename, 'error' => null];
}

function sanitize_blog_content(string $content): string
{
    $allowedTags = '<p><br><strong><b><em><i><u><s><blockquote><ul><ol><li><a><h2><h3><h4><img><figure><figcaption><code><pre><hr>';
    $content = strip_tags($content, $allowedTags);
    $content = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $content) ?? '';
    $content = preg_replace('/(href|src)\s*=\s*([\'"])\s*javascript:[^\'"]*\2/i', '$1="#"', $content) ?? '';

    return trim($content);
}

function normalize_published_at(string $status, ?string $value): ?string
{
    if ($status !== 'published') {
        return null;
    }

    if (!$value) {
        return date('Y-m-d H:i:s');
    }

    $timestamp = strtotime($value);

    return $timestamp ? date('Y-m-d H:i:s', $timestamp) : date('Y-m-d H:i:s');
}

function datetime_local_value(?string $value): string
{
    if (!$value) {
        return '';
    }

    $timestamp = strtotime($value);

    return $timestamp ? date('Y-m-d\TH:i', $timestamp) : '';
}

function format_date(?string $date): string
{
    if (!$date) {
        return 'Not published';
    }

    return date('F j, Y', strtotime($date));
}
