<?php
declare(strict_types=1);

require_once __DIR__ . '/settings_helpers.php';

$siteSettings = $siteSettings ?? loadSiteSettings();
$siteName = (string) ($siteSettings['site_name'] ?? DEFAULT_SITE_NAME);
$email = (string) ($siteSettings['email'] ?? '');
$phone = (string) ($siteSettings['phone'] ?? '');
$address = (string) ($siteSettings['address'] ?? '');
$socialLinks = [
    'Facebook' => (string) ($siteSettings['facebook'] ?? ''),
    'Instagram' => (string) ($siteSettings['instagram'] ?? ''),
    'YouTube' => (string) ($siteSettings['youtube'] ?? ''),
];
?>
<footer class="border-t border-stone-200 bg-white">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm text-stone-600 md:grid-cols-[1fr_1.2fr] md:items-start">
        <div>
            <p class="font-semibold text-stone-800">&copy; <?= date('Y'); ?> <?= e($siteName); ?>. All rights reserved.</p>
            <p class="mt-2">Healing, journaling, and Christian CBT coaching with grace.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 md:justify-self-end">
            <div class="space-y-1">
                <?php if ($email): ?>
                    <p><a class="hover:text-emerald-800" href="mailto:<?= e($email); ?>"><?= e($email); ?></a></p>
                <?php endif; ?>
                <?php if ($phone): ?>
                    <p><a class="hover:text-emerald-800" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?= e($phone); ?></a></p>
                <?php endif; ?>
                <?php if ($address): ?>
                    <p><?= nl2br(e($address)); ?></p>
                <?php endif; ?>
            </div>
            <div class="flex flex-wrap gap-3 sm:justify-end">
                <?php foreach ($socialLinks as $label => $url): ?>
                    <?php if ($url): ?>
                        <a class="font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e($url); ?>" target="_blank" rel="noopener noreferrer">
                            <?= e($label); ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
<script src="<?= e(base_url('assets/js/main.js')); ?>"></script>
</body>
</html>
