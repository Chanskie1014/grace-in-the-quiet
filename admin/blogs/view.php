<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

$pageTitle = 'View Blog Post';
$currentPage = 'blogs';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare(
    'SELECT b.*, c.name AS category_name, u.full_name AS author_name
     FROM blogs b
     LEFT JOIN blog_categories c ON c.id = b.category_id
     LEFT JOIN users u ON u.id = b.created_by
     WHERE b.id = :id
     LIMIT 1'
);
$statement->execute(['id' => $id]);
$blog = $statement->fetch();

if (!$blog) {
    flash_set('error', 'Blog post not found.');
    redirect(base_url('admin/blogs/index.php'));
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-4xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Blog Preview</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950"><?= e($blog['title']); ?></h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/blogs/edit.php?id=' . $blog['id'])); ?>">
                Edit Post
            </a>
        </div>
    </div>

    <article class="mx-auto max-w-4xl px-5 py-8">
        <?php if ($blog['featured_image']): ?>
            <img class="mb-6 aspect-[16/9] w-full rounded-lg object-cover" src="<?= e(base_url($blog['featured_image'])); ?>" alt="">
        <?php endif; ?>

        <div class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap gap-3 text-sm text-stone-600">
                <span><?= e($blog['category_name'] ?? 'Uncategorized'); ?></span>
                <span><?= e(ucfirst($blog['status'])); ?></span>
                <span><?= e(format_date($blog['published_at'])); ?></span>
                <span><?= e($blog['author_name'] ?? 'Admin'); ?></span>
            </div>
            <?php if ($blog['excerpt']): ?>
                <p class="mt-5 rounded-md bg-stone-50 p-4 text-stone-700"><?= e($blog['excerpt']); ?></p>
            <?php endif; ?>
            <div class="prose mt-6 max-w-none text-stone-700">
                <?= $blog['content']; ?>
            </div>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
