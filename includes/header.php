<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/settings_helpers.php';

$siteSettings = $siteSettings ?? loadSiteSettings();
$siteName = (string) ($siteSettings['site_name'] ?? DEFAULT_SITE_NAME);
$pageTitle = $pageTitle ?? $siteName;
$metaDescription = $metaDescription ?? 'A Christian healing and journaling community for grace-filled reflection, devotionals, and Christian CBT coaching.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($metaDescription); ?>">
    <title><?= e($pageTitle); ?> | <?= e($siteName); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/styles.css')); ?>">
</head>
<body class="min-h-screen bg-[#fbf8f3] font-sans text-stone-800 antialiased">
