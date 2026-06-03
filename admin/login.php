<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

start_secure_session();

if (is_admin_logged_in()) {
    redirect(base_url('admin/dashboard.php'));
}

$pageTitle = 'Admin Login';
$error = '';
$email = '';
$redirectPath = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean_input($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        try {
            if (login_admin($email, $password)) {
                redirect(safe_admin_redirect($redirectPath));
            }

            $error = 'The email or password is incorrect.';
        } catch (PDOException $exception) {
            $error = 'Database connection failed. Confirm the schema has been imported and the database credentials are correct.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle); ?> | Grace in the Quiet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/styles.css')); ?>">
</head>
<body class="min-h-screen bg-[#fbf8f3] text-stone-800 antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-8 text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-800">Grace in the Quiet</p>
                <h1 class="mt-3 text-2xl font-semibold text-stone-900">Admin Login</h1>
                <p class="mt-2 text-sm text-stone-600">Sign in to manage healing resources, devotionals, and community requests.</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form class="space-y-5" method="post" action="<?= e(base_url('admin/login.php')); ?>" novalidate>
                <?= csrf_field(); ?>
                <input type="hidden" name="redirect" value="<?= e((string) $redirectPath); ?>">

                <div>
                    <label class="block text-sm font-medium text-stone-700" for="email">Email address</label>
                    <input
                        class="mt-2 w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                        id="email"
                        name="email"
                        type="email"
                        value="<?= e($email); ?>"
                        autocomplete="email"
                        required
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700" for="password">Password</label>
                    <input
                        class="mt-2 w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button class="w-full rounded-md bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900" type="submit">
                    Sign in
                </button>
            </form>
        </section>
    </main>
</body>
</html>
