<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#E50914',
                        dark: '#141414',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-white font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-zinc-900 rounded-xl shadow-2xl border border-zinc-800">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-400">Enter your email to receive a password reset link</p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('forgot-password') ?>" method="POST">
            <?= csrf_field() ?>
            <div>
                <label for="email" class="block text-sm font-medium text-zinc-300">Email address</label>
                <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="name@example.com">
                <?php if (session('errors.email')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Send Reset Link
            </button>
        </form>

        <p class="text-center text-sm text-zinc-400">
            Remembered your password?
            <a href="<?= base_url('login') ?>" class="font-medium text-primary hover:text-red-400">Sign in</a>
        </p>
    </div>
</body>
</html>
