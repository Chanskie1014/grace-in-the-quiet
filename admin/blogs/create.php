<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/blog_helpers.php';

require_admin();

$pageTitle = 'Create Blog Post';
$currentPage = 'blogs';
$admin = current_admin();
$categories = db()->query('SELECT id, name FROM blog_categories ORDER BY name ASC')->fetchAll();
$errors = [];
$blog = [
    'category_id' => '',
    'title' => '',
    'excerpt' => '',
    'content' => '',
    'status' => 'draft',
    'published_at' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog['category_id'] = (string) (int) ($_POST['category_id'] ?? 0);
    $blog['title'] = clean_input($_POST['title'] ?? '');
    $blog['excerpt'] = clean_input($_POST['excerpt'] ?? '');
    $blog['content'] = sanitize_blog_content((string) ($_POST['content'] ?? ''));
    $blog['status'] = in_array($_POST['status'] ?? '', ['draft', 'published'], true) ? (string) $_POST['status'] : 'draft';
    $blog['published_at'] = clean_input($_POST['published_at'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please try again.';
    }

    if ($blog['title'] === '' || strlen($blog['title']) > 180) {
        $errors[] = 'Title is required and must be 180 characters or fewer.';
    }

    if ($blog['content'] === '') {
        $errors[] = 'Content is required.';
    }

    if (strlen($blog['excerpt']) > 1000) {
        $errors[] = 'Excerpt must be 1000 characters or fewer.';
    }

    $imageUpload = upload_blog_image($_FILES['featured_image'] ?? []);

    if ($imageUpload['error']) {
        $errors[] = $imageUpload['error'];
    }

    if ($errors === []) {
        $slug = unique_slug(db(), 'blogs', $blog['title']);
        $publishedAt = normalize_published_at($blog['status'], $blog['published_at']);
        $categoryId = (int) $blog['category_id'] > 0 ? (int) $blog['category_id'] : null;
        $statement = db()->prepare(
            'INSERT INTO blogs (category_id, title, slug, featured_image, excerpt, content, status, published_at, created_by)
             VALUES (:category_id, :title, :slug, :featured_image, :excerpt, :content, :status, :published_at, :created_by)'
        );
        $statement->execute([
            'category_id' => $categoryId,
            'title' => $blog['title'],
            'slug' => $slug,
            'featured_image' => $imageUpload['path'],
            'excerpt' => $blog['excerpt'],
            'content' => $blog['content'],
            'status' => $blog['status'],
            'published_at' => $publishedAt,
            'created_by' => $admin['id'] ?? null,
        ]);

        flash_set('success', 'Blog post created successfully.');
        redirect(base_url('admin/blogs/index.php'));
    }
}

require_once __DIR__ . '/../../includes/admin_header.php';
require_once __DIR__ . '/../../includes/admin_sidebar.php';
?>
<main class="flex-1">
    <div class="border-b border-stone-200 bg-white px-5 py-5">
        <div class="mx-auto max-w-5xl">
            <p class="text-sm font-medium text-emerald-800">Blog Management</p>
            <h1 class="mt-1 text-2xl font-semibold text-stone-950">Create Blog Post</h1>
        </div>
    </div>

    <div class="mx-auto max-w-5xl px-5 py-8">
        <?php if ($errors !== []): ?>
            <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="space-y-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="title">Title</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="title" name="title" value="<?= e($blog['title']); ?>" maxlength="180" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="category_id">Category</label>
                    <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="category_id" name="category_id">
                        <option value="0">Uncategorized</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e((string) $category['id']); ?>" <?= (int) $blog['category_id'] === (int) $category['id'] ? 'selected' : ''; ?>><?= e($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="status">Status</label>
                    <select class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="status" name="status">
                        <option value="draft" <?= $blog['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?= $blog['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700" for="published_at">Published date</label>
                    <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="published_at" name="published_at" type="datetime-local" value="<?= e($blog['published_at']); ?>">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="featured_image">Featured image</label>
                <input class="mt-2 w-full rounded-md border border-stone-300 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-stone-200" id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="excerpt">Excerpt</label>
                <textarea class="mt-2 min-h-28 w-full rounded-md border border-stone-300 px-3 py-2 focus:border-emerald-700 focus:ring-emerald-700" id="excerpt" name="excerpt" maxlength="1000"><?= e($blog['excerpt']); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700" for="content">Content</label>
                <textarea id="content" name="content"><?= e($blog['content']); ?></textarea>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="rounded-md bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">Save Blog Post</button>
                <a class="rounded-md border border-stone-300 px-4 py-2 text-center text-sm font-semibold text-stone-700 hover:bg-stone-50" href="<?= e(base_url('admin/blogs/index.php')); ?>">Cancel</a>
            </div>
        </form>
    </div>
</main>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#content')).catch(error => console.error(error));
</script>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
