<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

$pageTitle = 'Blog Posts';
$currentPage = 'blogs';
$search = clean_input($_GET['search'] ?? '');
$status = clean_input($_GET['status'] ?? '');
$allowedStatuses = ['draft', 'published'];
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'b.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, $allowedStatuses, true)) {
    $where[] = 'b.status = :status';
    $params['status'] = $status;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$countStatement = db()->prepare("SELECT COUNT(*) AS total FROM blogs b {$whereSql}");
$countStatement->execute($params);
$totalBlogs = (int) ($countStatement->fetch()['total'] ?? 0);
$totalPages = max(1, (int) ceil($totalBlogs / $perPage));

$statement = db()->prepare(
    "SELECT b.*, c.name AS category_name
     FROM blogs b
     LEFT JOIN blog_categories c ON c.id = b.category_id
     {$whereSql}
     ORDER BY b.created_at DESC
     LIMIT :limit OFFSET :offset"
);

foreach ($params as $key => $value) {
    $statement->bindValue(':' . $key, $value);
}

$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();
$blogs = $statement->fetchAll();
$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Blog Management</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Blog Posts</h1>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a class="inline-flex justify-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/categories/index.php')); ?>">
                    Categories
                </a>
                <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/blogs/create.php')); ?>">
                    New Blog Post
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-8">
        <?php if ($flash): ?>
            <div class="mb-5 rounded-md border px-4 py-3 text-sm <?= e($flash['type'] === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800'); ?>">
                <?= e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <form class="mb-5 grid gap-3 rounded-lg border border-stone-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_180px_auto]" method="get">
            <input class="rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700" name="search" value="<?= e($search); ?>" placeholder="Search by title">
            <select class="rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:ring-emerald-700" name="status">
                <option value="">All statuses</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?= $status === 'published' ? 'selected' : ''; ?>>Published</option>
            </select>
            <button class="rounded-md bg-stone-800 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-950" type="submit">Filter</button>
        </form>

        <section class="rounded-lg border border-stone-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Title</th>
                            <th class="px-5 py-3 font-semibold">Category</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Published</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($blogs === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="5">No blog posts found.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($blogs as $blog): ?>
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900"><?= e($blog['title']); ?></p>
                                    <p class="mt-1 text-xs text-stone-500"><?= e($blog['slug']); ?></p>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= e($blog['category_name'] ?? 'Uncategorized'); ?></td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= e($blog['status'] === 'published' ? 'bg-emerald-50 text-emerald-800' : 'bg-stone-100 text-stone-700'); ?>">
                                        <?= e(ucfirst($blog['status'])); ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-stone-600"><?= e(format_date($blog['published_at'])); ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/blogs/view.php?id=' . $blog['id'])); ?>">View</a>
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/blogs/edit.php?id=' . $blog['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/blogs/delete.php')); ?>" onsubmit="return confirm('Delete this blog post?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $blog['id']); ?>">
                                            <button class="rounded-md border border-rose-200 px-3 py-1.5 font-medium text-rose-700 hover:bg-rose-50" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?php if ($totalPages > 1): ?>
            <nav class="mt-6 flex flex-wrap justify-center gap-2" aria-label="Blog pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="rounded-md border px-3 py-2 text-sm font-medium <?= e($i === $page ? 'border-emerald-800 bg-emerald-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-50'); ?>" href="<?= e(base_url('admin/blogs/index.php?search=' . rawurlencode($search) . '&status=' . rawurlencode($status) . '&page=' . $i)); ?>">
                        <?= e((string) $i); ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
