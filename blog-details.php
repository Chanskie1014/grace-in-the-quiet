<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/blog_helpers.php';

$slug = clean_input($_GET['slug'] ?? '');
$id = (int) ($_GET['id'] ?? 0);

if ($slug !== '') {
    $statement = db()->prepare(
        "SELECT b.*, c.name AS category_name
         FROM blogs b
         LEFT JOIN blog_categories c ON c.id = b.category_id
         WHERE b.slug = :slug AND b.status = 'published' AND b.published_at <= NOW()
         LIMIT 1"
    );
    $statement->execute(['slug' => $slug]);
} else {
    $statement = db()->prepare(
        "SELECT b.*, c.name AS category_name
         FROM blogs b
         LEFT JOIN blog_categories c ON c.id = b.category_id
         WHERE b.id = :id AND b.status = 'published' AND b.published_at <= NOW()
         LIMIT 1"
    );
    $statement->execute(['id' => $id]);
}

$blog = $statement->fetch();

if (!$blog) {
    http_response_code(404);
    $pageTitle = 'Blog Post Not Found';
    $currentPage = 'blog';
    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/navbar.php';
    ?>
    <main class="mx-auto max-w-3xl px-4 py-16 text-center">
        <h1 class="text-3xl font-semibold text-stone-950">Blog post not found</h1>
        <p class="mt-3 text-stone-600">The post may be unpublished or no longer available.</p>
        <a class="mt-6 inline-flex rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('blog.php')); ?>">Back to Blog</a>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $blog['title'];
$currentPage = 'blog';
$related = [];

if ($blog['category_id']) {
    $relatedStatement = db()->prepare(
        "SELECT id, title, slug, featured_image, excerpt, published_at
         FROM blogs
         WHERE category_id = :category_id
           AND id != :id
           AND status = 'published'
           AND published_at <= NOW()
         ORDER BY published_at DESC
         LIMIT 3"
    );
    $relatedStatement->execute([
        'category_id' => $blog['category_id'],
        'id' => $blog['id'],
    ]);
    $related = $relatedStatement->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <article class="mx-auto max-w-4xl px-4 py-10 md:py-14">
        <a class="text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e(base_url('blog.php')); ?>">Back to Blog</a>
        <div class="mt-6">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800"><?= e($blog['category_name'] ?? 'Uncategorized'); ?></p>
            <h1 class="mt-4 text-4xl font-semibold leading-tight text-stone-950 md:text-5xl"><?= e($blog['title']); ?></h1>
            <p class="mt-4 text-sm text-stone-500"><?= e(format_date($blog['published_at'])); ?></p>
        </div>

        <?php if ($blog['featured_image']): ?>
            <img class="mt-8 aspect-[16/9] w-full rounded-lg object-cover" src="<?= e(base_url($blog['featured_image'])); ?>" alt="">
        <?php endif; ?>

        <?php if ($blog['excerpt']): ?>
            <p class="mt-8 rounded-lg border border-stone-200 bg-white p-5 text-lg leading-8 text-stone-700 shadow-sm"><?= e($blog['excerpt']); ?></p>
        <?php endif; ?>

        <div class="prose mt-8 max-w-none text-base leading-8 text-stone-700">
            <?= $blog['content']; ?>
        </div>
    </article>

    <?php if ($related !== []): ?>
        <section class="border-t border-stone-200 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-10">
                <h2 class="text-2xl font-semibold text-stone-950">Related Posts</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    <?php foreach ($related as $post): ?>
                        <article class="rounded-lg border border-stone-200 bg-[#fbf8f3] p-5">
                            <?php if ($post['featured_image']): ?>
                                <img class="mb-4 aspect-[16/10] w-full rounded-md object-cover" src="<?= e(base_url($post['featured_image'])); ?>" alt="">
                            <?php endif; ?>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-800"><?= e(format_date($post['published_at'])); ?></p>
                            <h3 class="mt-2 text-lg font-semibold leading-7 text-stone-950">
                                <a class="hover:text-emerald-800" href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($post['slug']))); ?>"><?= e($post['title']); ?></a>
                            </h3>
                            <?php if ($post['excerpt']): ?>
                                <p class="mt-2 text-sm leading-6 text-stone-600"><?= e($post['excerpt']); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
