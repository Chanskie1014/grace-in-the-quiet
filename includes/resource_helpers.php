<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

const RESOURCE_MAX_FILE_SIZE = 10 * 1024 * 1024;

function upload_resource_pdf(array $file, ?string $currentPath = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentPath, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentPath, 'error' => 'PDF upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > RESOURCE_MAX_FILE_SIZE) {
        return ['path' => $currentPath, 'error' => 'PDF file must be 10MB or smaller.'];
    }

    $originalName = (string) ($file['name'] ?? '');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if ($extension !== 'pdf') {
        return ['path' => $currentPath, 'error' => 'Only PDF files are allowed.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $mimeType = is_file($tmpName) ? mime_content_type($tmpName) : '';

    if ($mimeType !== 'application/pdf' && $mimeType !== 'application/x-pdf') {
        return ['path' => $currentPath, 'error' => 'Uploaded file must be a valid PDF.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/resources';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeBase = preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo($originalName, PATHINFO_FILENAME))) ?: 'resource';
    $safeBase = trim($safeBase, '-');
    $filename = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.pdf';
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentPath, 'error' => 'Could not save the PDF file.'];
    }

    return ['path' => 'uploads/resources/' . $filename, 'error' => null];
}

function resource_absolute_path(string $relativePath): ?string
{
    $relativePath = str_replace('\\', '/', $relativePath);

    if (!str_starts_with($relativePath, 'uploads/resources/')) {
        return null;
    }

    $baseDir = realpath(dirname(__DIR__) . '/uploads/resources');
    $filePath = realpath(dirname(__DIR__) . '/' . $relativePath);

    $basePrefix = rtrim($baseDir ?: '', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if (!$baseDir || !$filePath || !str_starts_with($filePath, $basePrefix)) {
        return null;
    }

    return is_file($filePath) ? $filePath : null;
}

function resource_file_label(?string $filePath): string
{
    if (!$filePath) {
        return 'No file';
    }

    return basename($filePath);
}

function delete_resource_file(?string $filePath): void
{
    if (!$filePath) {
        return;
    }

    $absolutePath = resource_absolute_path($filePath);

    if ($absolutePath) {
        unlink($absolutePath);
    }
}

function format_file_size(int $bytes): string
{
    if ($bytes >= 1024 * 1024) {
        return number_format($bytes / (1024 * 1024), 1) . ' MB';
    }

    return number_format(max(1, $bytes / 1024), 0) . ' KB';
}
