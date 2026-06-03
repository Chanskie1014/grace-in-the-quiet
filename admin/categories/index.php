<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

$pageTitle = 'Blog Categories';
$currentPage = 'categories';
$errors = [];
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($name === '' || strlen($name) > 120) {
        $errors[] = 'Category name is required and must be 120 characters or fewer.';
    }

    if ($errors === []) {
        $slug = unique_slug(db(), 'blog_categories', $name);
        $statement = db()->prepare('INSERT INTO blog_categories (name, slug) VALUES (:name, :slug)');
        $statement->execute([
            'name' => $name,
            'slug' => $slug,
        ]);

        flash_set('success', 'Category created successfully.');
        redirect(base_url('admin/categories/index.php'));
    }
}

$categories = db()
    ->query('SELECT c.*, (SELECT COUNT(*) FROM blogs b WHERE b.category_id = c.id) AS blog_count FROM blog_categories c ORDER BY c.created_at DESC')
    ->fetchAll();
$flash = flash_get();

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-800">Blog Management</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-950">Categories</h1>
            </div>
            <a class="inline-flex justify-center rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" href="<?= e(base_url('admin/blogs/create.php')); ?>">
                New Blog Post
            </a>
        </div>
    </div>

    <div class="mx-auto grid max-w-6xl gap-6 px-5 py-8 lg:grid-cols-[360px_1fr]">
        <section class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-stone-950">Create Category</h2>

            <?php if ($errors !== []): ?>
                <div class="mt-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="mt-5 space-y-4" method="post">
                <?= csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="name">Category name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="name" name="name" value="<?= e($name); ?>" maxlength="120" required>
                </div>
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">
                    Save Category
                </button>
            </form>
        </section>

        <section class="rounded-lg border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-200 px-5 py-4">
                <h2 class="text-lg font-semibold text-stone-950">Category List</h2>
                <?php if ($flash): ?>
                    <p class="mt-2 text-sm <?= e($flash['type'] === 'success' ? 'text-emerald-800' : 'text-rose-700'); ?>"><?= e($flash['message']); ?></p>
                <?php endif; ?>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-600">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Name</th>
                            <th class="px-5 py-3 font-semibold">Slug</th>
                            <th class="px-5 py-3 font-semibold">Posts</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        <?php if ($categories === []): ?>
                            <tr>
                                <td class="px-5 py-6 text-stone-500" colspan="4">No categories yet.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="px-5 py-4 font-medium text-stone-900"><?= e($category['name']); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e($category['slug']); ?></td>
                                <td class="px-5 py-4 text-stone-600"><?= e((string) $category['blog_count']); ?></td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a class="rounded-md border border-stone-300 px-3 py-1.5 font-medium text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/categories/edit.php?id=' . $category['id'])); ?>">Edit</a>
                                        <form method="post" action="<?= e(base_url('admin/categories/delete.php')); ?>" onsubmit="return confirm('Delete this category? Related posts will become uncategorized.');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= e((string) $category['id']); ?>">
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
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
