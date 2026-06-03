<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/resource_helpers.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/resources/index.php'));
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Your session expired. Please try again.');
    redirect(base_url('admin/resources/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$statement = db()->prepare('SELECT file_path FROM resources WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$resource = $statement->fetch();

if ($resource) {
    $delete = db()->prepare('DELETE FROM resources WHERE id = :id');
    $delete->execute(['id' => $id]);
    delete_resource_file($resource['file_path']);
    flash_set('success', 'Resource deleted successfully.');
} else {
    flash_set('error', 'Resource not found.');
}

redirect(base_url('admin/resources/index.php'));
