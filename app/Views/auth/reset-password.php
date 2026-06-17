<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Cinema Express</title>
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
            <p class="mt-2 text-sm text-zinc-400">Set your new password</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('reset-password') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token) ?>">
            
            <div class="space-y-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-300">New Password</label>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Min 8 characters">
                    <?php if (session('errors.password')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-zinc-300">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required class="mt-1 block w-full px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Repeat password">
                    <?php if (session('errors.confirm_password')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.confirm_password') ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Reset Password
            </button>
        </form>
    </div>
</body>
</html>
