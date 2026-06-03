<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/categories/index.php'));
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Your session expired. Please try again.');
    redirect(base_url('admin/categories/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$statement = db()->prepare('DELETE FROM blog_categories WHERE id = :id');
$statement->execute(['id' => $id]);

flash_set('success', 'Category deleted successfully.');
redirect(base_url('admin/categories/index.php'));
