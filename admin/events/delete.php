<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/event_helpers.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/events/index.php'));
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Your session expired. Please try again.');
    redirect(base_url('admin/events/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$statement = db()->prepare('SELECT image FROM events WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$event = $statement->fetch();

if ($event) {
    $delete = db()->prepare('DELETE FROM events WHERE id = :id');
    $delete->execute(['id' => $id]);
    delete_event_image($event['image']);
    flash_set('success', 'Event deleted successfully.');
} else {
    flash_set('error', 'Event not found.');
}

redirect(base_url('admin/events/index.php'));
