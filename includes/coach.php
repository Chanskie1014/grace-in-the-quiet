<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

const DEFAULT_COACH_FULL_NAME = 'Ma. Angelica Suico';
const DEFAULT_COACH_HEADLINE = 'Christian CBT Coach | Discipler Life Coach | English Educator';
const DEFAULT_COACH_SHORT_BIO = 'Helping individuals renew their minds through God\'s truth, find healing, and walk confidently in their identity in Christ.';
const COACH_IMAGE_MAX_SIZE = 3 * 1024 * 1024;

function default_coach_profile(): array
{
    return [
        'id' => null,
        'full_name' => DEFAULT_COACH_FULL_NAME,
        'headline' => DEFAULT_COACH_HEADLINE,
        'image' => null,
        'short_bio' => DEFAULT_COACH_SHORT_BIO,
        'created_at' => null,
        'updated_at' => null,
    ];
}

function ensure_coach_profile_table(): void
{
    static $ensured = false;

    if ($ensured) {
        return;
    }

    db()->exec(
        "CREATE TABLE IF NOT EXISTS coach_profile (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(160) NOT NULL DEFAULT 'Ma. Angelica Suico',
            headline VARCHAR(255) NULL,
            image VARCHAR(255) NULL,
            short_bio TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $ensured = true;
}

function getCoachProfile(bool $forceRefresh = false): array
{
    static $coachProfile = null;

    if (!$forceRefresh && is_array($coachProfile)) {
        return $coachProfile;
    }

    try {
        ensure_coach_profile_table();

        $statement = db()->prepare('SELECT * FROM coach_profile ORDER BY id ASC LIMIT 1');
        $statement->execute();
        $profile = $statement->fetch();

        if ($profile) {
            db()->prepare('DELETE FROM coach_profile WHERE id <> :id')->execute([
                'id' => (int) $profile['id'],
            ]);

            $coachProfile = array_merge(default_coach_profile(), $profile);

            return $coachProfile;
        }

        $insert = db()->prepare(
            'INSERT INTO coach_profile (full_name, headline, short_bio)
             VALUES (:full_name, :headline, :short_bio)'
        );
        $insert->execute([
            'full_name' => DEFAULT_COACH_FULL_NAME,
            'headline' => DEFAULT_COACH_HEADLINE,
            'short_bio' => DEFAULT_COACH_SHORT_BIO,
        ]);

        $coachProfile = default_coach_profile();
        $coachProfile['id'] = (int) db()->lastInsertId();

        return $coachProfile;
    } catch (PDOException $exception) {
        $coachProfile = default_coach_profile();

        return $coachProfile;
    }
}

function updateCoachProfile(array $data): array
{
    $profile = getCoachProfile();
    $update = db()->prepare(
        'UPDATE coach_profile
         SET full_name = :full_name,
             headline = :headline,
             image = :image,
             short_bio = :short_bio
         WHERE id = :id'
    );
    $update->execute([
        'full_name' => $data['full_name'],
        'headline' => $data['headline'] ?: null,
        'image' => $data['image'] ?: null,
        'short_bio' => $data['short_bio'] ?: null,
        'id' => (int) $profile['id'],
    ]);

    return getCoachProfile(true);
}

function upload_coach_image(array $file, ?string $currentImage = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => $currentImage, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => $currentImage, 'error' => 'Coach photo upload failed. Please try again.'];
    }

    if (($file['size'] ?? 0) > COACH_IMAGE_MAX_SIZE) {
        return ['path' => $currentImage, 'error' => 'Coach photo must be 3MB or smaller.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $mimeType = is_file($tmpName) ? mime_content_type($tmpName) : '';
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedTypes[$mimeType]) || @getimagesize($tmpName) === false) {
        return ['path' => $currentImage, 'error' => 'Coach photo must be JPG, PNG, or WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/coach';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'coach-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $targetPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['path' => $currentImage, 'error' => 'Could not save the coach photo.'];
    }

    return ['path' => 'uploads/coach/' . $filename, 'error' => null];
}

function delete_coach_image(?string $imagePath): void
{
    if (!$imagePath || !str_starts_with(str_replace('\\', '/', $imagePath), 'uploads/coach/')) {
        return;
    }

    $absolutePath = realpath(dirname(__DIR__) . '/' . $imagePath);
    $baseDir = realpath(dirname(__DIR__) . '/uploads/coach');
    $basePrefix = rtrim($baseDir ?: '', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if ($absolutePath && $baseDir && str_starts_with($absolutePath, $basePrefix) && is_file($absolutePath)) {
        unlink($absolutePath);
    }
}

function coach_headline_parts(?string $headline): array
{
    $parts = array_map('trim', explode('|', (string) $headline));

    return array_values(array_filter($parts, static fn (string $part): bool => $part !== ''));
}
