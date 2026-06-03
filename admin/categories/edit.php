<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

$pageTitle = 'Edit Category';
$currentPage = 'categories';
$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare('SELECT * FROM blog_categories WHERE id = :id LIMIT 1');
$statement->execute(['id' => $id]);
$category = $statement->fetch();

if (!$category) {
    flash_set('error', 'Category not found.');
    redirect(base_url('admin/categories/index.php'));
}

$errors = [];
$name = $category['name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($name === '' || strlen($name) > 120) {
        $errors[] = 'Category name is required and must be 120 characters or fewer.';
    }

    if ($errors === []) {
        $slug = unique_slug(db(), 'blog_categories', $name, $id);
        $update = db()->prepare('UPDATE blog_categories SET name = :name, slug = :slug WHERE id = :id');
        $update->execute([
            'name' => $name,
            'slug' => $slug,
            'id' => $id,
        ]);

        flash_set('success', 'Category updated successfully.');
        redirect(base_url('admin/categories/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm font-medium text-emerald-800">Blog Categories</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Edit Category</h1>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-8">
        <section class="rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <?php if ($errors !== []): ?>
                <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="space-y-5" method="post">
                <?= csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="name">Category name</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="name" name="name" value="<?= e($name); ?>" maxlength="120" required>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">
                        Update Category
                    </button>
                    <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/categories/index.php')); ?>">
                        Cancel
                    </a>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
