<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

const DEFAULT_SITE_NAME = 'Grace in the Quiet';
const SETTINGS_LOGO_MAX_SIZE = 3 * 1024 * 1024;

function default_settings(): array
{
    return [
        'id' => null,
        'site_name' => DEFAULT_SITE_NAME,
        'logo' => null,
        'email' => '',
        'phone' => '',
        'address' => '',
        'facebook' => '',
        'instagram' => '',
        'youtube' => '',
        'updated_at' => null,
    ];
}

function ensure_settings_table(): void
{
    static $ensured = false;

    if ($ensured) {
        return;
    }

    db()->exec(
        "CREATE TABLE IF NOT EXISTS settings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            site_name VARCHAR(160) NOT NULL DEFAULT 'Grace in the Quiet',
            logo VARCHAR(255) NULL,
            email VARCHAR(190) NULL,
            phone VARCHAR(60) NULL,
            address TEXT NULL,
            facebook VARCHAR(255) NULL,
            instagram VARCHAR(255) NULL,
            youtube VARCHAR(255) NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $ensured = true;
}

function getSettings(bool $forceRefresh = false): array
{
    static $cachedSettings = null;

    if (!$forceRefresh && is_array($cachedSettings)) {
        return $cachedSettings;
    }

    try {
        ensure_settings_table();

        $statement = db()->prepare('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
        $statement->execute();
        $settings = $statement->fetch();

        if ($settings) {
            db()->prepare('DELETE FROM settings WHERE id <> :id')->execute([
                'id' => (int) $settings['id'],
            ]);

            $cachedSettings = array_merge(default_settings(), $settings);

            return $cachedSettings;
        }

        $insert = db()->prepare('INSERT INTO settings (site_name) VALUES (:site_name)');
        $insert->execute(['site_name' => DEFAULT_SITE_NAME]);

        $settings = default_settings();
        $settings['id'] = (int) db()->lastInsertId();

        $cachedSettings = $settings;

        return $cachedSettings;
    } catch (PDOException $exception) {
        $cachedSettings = default_settings();

        return $cachedSettings;
    }
}

function loadSiteSettings(): array
{
    return getSettings();
}

function updateSettings(array $data): array
{
    $settings = getSettings();

    $update = db()->prepare(
        'UPDATE settings
         SET site_name = :site_name,
             logo = :logo,
             email = :email,
             phone = :phone,
             address = :address,
             facebook = :facebook,
             instagram = :instagram,
             youtube = :youtube
         WHERE id = :id'
    );

    $update->execute([
        'site_name' => $data['site_name'],
        'logo' => $data['logo'] ?: null,
        'email' => $data['email'] ?: null,
        'phone' => $data['phone'] ?: null,
        'address' => $data['address'] ?: null,
        'facebook' => $data['facebook'] ?: null,
        'instagram' => $data['instagram'] ?: null,
        'youtube' => $data['youtube'] ?: null,
        'id' => (int) $settings['id'],
    ]);

    return getSettings(true);
}

function upload_settings_logo(array $file, ?string $currentLogo = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentLogo, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentLogo, 'error' => 'Logo upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > SETTINGS_LOGO_MAX_SIZE) {
        return ['path' => $currentLogo, 'error' => 'Logo image must be 3MB or smaller.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');

    if (!is_file($tmpName)) {
        return ['path' => $currentLogo, 'error' => 'Logo upload could not be validated.'];
    }

    $originalExtension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $mimeType = mime_content_type($tmpName) ?: '';
    $allowedRasterTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if ($originalExtension === 'svg') {
        if (!valid_settings_svg($tmpName)) {
            return ['path' => $currentLogo, 'error' => 'SVG logo must be a valid, safe SVG file.'];
        }

        $extension = 'svg';
    } elseif (isset($allowedRasterTypes[$mimeType]) && @getimagesize($tmpName) !== false) {
        $extension = $allowedRasterTypes[$mimeType];
    } else {
        return ['path' => $currentLogo, 'error' => 'Logo must be JPG, PNG, SVG, or WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/settings';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'site-logo-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentLogo, 'error' => 'Could not save the logo image.'];
    }

    return ['path' => 'uploads/settings/' . $filename, 'error' => null];
}

function valid_settings_svg(string $tmpName): bool
{
    $content = file_get_contents($tmpName, false, null, 0, SETTINGS_LOGO_MAX_SIZE);

    if ($content === false || stripos($content, '<svg') === false) {
        return false;
    }

    return !preg_match('/<script|on[a-z]+\s*=|javascript:/i', $content);
}

function delete_settings_logo(?string $logoPath): void
{
    if (!$logoPath || !str_starts_with(str_replace('\\', '/', $logoPath), 'uploads/settings/')) {
        return;
    }

    $absolutePath = realpath(dirname(__DIR__) . '/' . $logoPath);
    $baseDir = realpath(dirname(__DIR__) . '/uploads/settings');
    $basePrefix = rtrim($baseDir ?: '', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if ($absolutePath && $baseDir && str_starts_with($absolutePath, $basePrefix) && is_file($absolutePath)) {
        unlink($absolutePath);
    }
}
