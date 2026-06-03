<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/blog_helpers.php';

$pageTitle = 'Blog and Devotionals';
$currentPage = 'blog';
$search = clean_input($_GET['search'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;
$where = ["b.status = 'published'", 'b.published_at <= NOW()'];
$params = [];

if ($search !== '') {
    $where[] = 'b.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

$whereSql = 'WHERE ' . implode(' AND ', $where);
$countStatement = db()->prepare("SELECT COUNT(*) AS total FROM blogs b {$whereSql}");
$countStatement->execute($params);
$totalBlogs = (int) ($countStatement->fetch()['total'] ?? 0);
$totalPages = max(1, (int) ceil($totalBlogs / $perPage));

$statement = db()->prepare(
    "SELECT b.id, b.category_id, b.title, b.slug, b.featured_image, b.excerpt, b.published_at, c.name AS category_name
     FROM blogs b
     LEFT JOIN blog_categories c ON c.id = b.category_id
     {$whereSql}
     ORDER BY b.published_at DESC, b.created_at DESC
     LIMIT :limit OFFSET :offset"
);

foreach ($params as $key => $value) {
    $statement->bindValue(':' . $key, $value);
}

$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();
$blogs = $statement->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <section class="border-b border-stone-200 bg-[#fbf8f3]">
        <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Blog and Devotionals</p>
            <div class="mt-4 grid gap-6 md:grid-cols-[1fr_360px] md:items-end">
                <div>
                    <h1 class="text-4xl font-semibold leading-tight text-stone-950 md:text-5xl">Reflections for quiet healing</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600">
                        Devotionals, journaling prompts, and faith-rooted encouragement for the healing journey.
                    </p>
                </div>
                <form class="flex gap-2" method="get">
                    <input class="min-w-0 flex-1 rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700" name="search" value="<?= e($search); ?>" placeholder="Search by title">
                    <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Search</button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <?php if ($blogs === []): ?>
            <div class="rounded-lg border border-stone-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-stone-950">No posts found</h2>
                <p class="mt-2 text-stone-600">Try another search or check back soon for new devotionals.</p>
            </div>
        <?php endif; ?>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($blogs as $blog): ?>
                <article class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
                    <?php if ($blog['featured_image']): ?>
                        <a href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($blog['slug']))); ?>">
                            <img class="aspect-[16/10] w-full object-cover" src="<?= e(base_url($blog['featured_image'])); ?>" alt="">
                        </a>
                    <?php endif; ?>
                    <div class="p-5">
                        <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-800">
                            <span><?= e($blog['category_name'] ?? 'Uncategorized'); ?></span>
                            <span><?= e(format_date($blog['published_at'])); ?></span>
                        </div>
                        <h2 class="mt-3 text-xl font-semibold leading-7 text-stone-950">
                            <a class="hover:text-emerald-800" href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($blog['slug']))); ?>">
                                <?= e($blog['title']); ?>
                            </a>
                        </h2>
                        <?php if ($blog['excerpt']): ?>
                            <p class="mt-3 text-sm leading-6 text-stone-600"><?= e($blog['excerpt']); ?></p>
                        <?php endif; ?>
                        <a class="mt-5 inline-flex text-sm font-semibold text-emerald-800 hover:text-emerald-950" href="<?= e(base_url('blog-details.php?slug=' . rawurlencode($blog['slug']))); ?>">
                            Read devotional
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="mt-10 flex flex-wrap justify-center gap-2" aria-label="Blog pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="rounded-md border px-3 py-2 text-sm font-medium <?= e($i === $page ? 'border-emerald-800 bg-emerald-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-50'); ?>" href="<?= e(base_url('blog.php?search=' . rawurlencode($search) . '&page=' . $i)); ?>">
                        <?= e((string) $i); ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
