<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#E50914', // Netflix/Cinema red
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
            <p class="mt-2 text-sm text-zinc-400">Sign in to book your tickets</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-300">Email address</label>
                    <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="name@example.com" value="<?= old('email') ?>">
                    <?php if (session('errors.email')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-zinc-300">Password</label>
                        <a href="<?= base_url('forgot-password') ?>" class="text-xs text-primary hover:text-red-400">Forgot password?</a>
                    </div>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="••••••••">
                    <?php if (session('errors.password')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-zinc-700 bg-zinc-800 text-primary focus:ring-primary focus:ring-offset-zinc-900">
                <label for="remember" class="ml-2 block text-sm text-zinc-300">Remember me for 30 days</label>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Sign in
            </button>
        </form>

        <p class="text-center text-sm text-zinc-400">
            Don't have an account?
            <a href="<?= base_url('register') ?>" class="font-medium text-primary hover:text-red-400">Register now</a>
        </p>
    </div>
</body>
</html>
