<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/testimonial_helpers.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/testimonials/index.php'));
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Your session expired. Please try again.');
    redirect(base_url('admin/testimonials/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$statement = db()->prepare('SELECT image FROM testimonials WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$testimonial = $statement->fetch();

if ($testimonial) {
    $delete = db()->prepare('DELETE FROM testimonials WHERE id = :id');
    $delete->execute(['id' => $id]);
    delete_testimonial_image($testimonial['image']);
    flash_set('success', 'Testimonial deleted successfully.');
} else {
    flash_set('error', 'Testimonial not found.');
}

redirect(base_url('admin/testimonials/index.php'));
