<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/resource_helpers.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT id, title, file_path FROM resources WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$resource = $statement->fetch();

if (!$resource) {
    http_response_code(404);
    exit('Resource not found.');
}

$absolutePath = resource_absolute_path($resource['file_path']);

if (!$absolutePath) {
    http_response_code(404);
    exit('Resource file not found.');
}

$update = db()->prepare('UPDATE resources SET download_count = download_count + 1 WHERE id = :id');
$update->execute(['id' => $resource['id']]);

$downloadName = preg_replace('/[^a-z0-9]+/', '-', strtolower($resource['title'])) ?: 'resource';
$downloadName = trim($downloadName, '-') . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($absolutePath));
header('Cache-Control: private');
header('X-Content-Type-Options: nosniff');

readfile($absolutePath);
exit;
