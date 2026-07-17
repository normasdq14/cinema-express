<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="min-h-screen flex items-center justify-center bg-card py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-card p-8 rounded-xl shadow-2xl border border-zinc-800">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                Change Password Required
            </h2>
            <p class="mt-2 text-center text-sm text-zinc-500">
                You are currently using a temporary password. For security reasons, please set a new password.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('info')) : ?>
            <div class="bg-blue-500/10 border border-blue-500 text-blue-400 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('info') ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <ul class="list-disc pl-5">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('process-change-password') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="space-y-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-400">New Password</label>
                    <input id="password" name="password" type="password" required 
                           class="appearance-none relative block w-full px-3 py-2 border border-gray-600 bg-gray-700 placeholder-gray-400 text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm mt-1" 
                           placeholder="At least 8 characters">
                </div>
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-zinc-400">Confirm New Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required 
                           class="appearance-none relative block w-full px-3 py-2 border border-gray-600 bg-gray-700 placeholder-gray-400 text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm mt-1" 
                           placeholder="Type password again">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-gray-900 transition-colors">
                    Update Password & Continue
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-card rounded-xl shadow-2xl border border-zinc-800">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-600">Enter your email to receive a password reset link</p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('forgot-password') ?>" method="POST">
            <?= csrf_field() ?>
            <div>
                <label for="email" class="block text-sm font-medium text-zinc-500">Email address</label>
                <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="name@example.com">
                <?php if (session('errors.email')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Send Reset Link
            </button>
        </form>

        <p class="text-center text-sm text-zinc-600">
            Remembered your password?
            <a href="<?= base_url('login') ?>" class="font-medium text-primary hover:text-blue-400">Sign in</a>
        </p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen relative overflow-hidden">
    
    
    <!-- Background Overlay (Minimalist Dark) -->
    <!-- Background -->
    <div class="fixed inset-0 bg-card z-0 pointer-events-none"></div>

    <!-- Login Box -->
    <div class="w-full max-w-md p-8 space-y-8 bg-card/80 backdrop-blur-md rounded-xl shadow-[0_20px_50px_rgba(8,112,184,0.07)] border border-zinc-700/50 relative z-10">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-600">Sign in to book your tickets</p>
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

        <?php if (session()->getFlashdata('info')) : ?>
            <div class="bg-blue-500/10 border border-blue-500 text-blue-400 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('info') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-500">Email address</label>
                    <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="name@example.com" value="<?= old('email') ?>">
                    <?php if (session('errors.email')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-zinc-500">Password</label>
                        <a href="<?= base_url('forgot-password') ?>" class="text-xs text-primary hover:text-blue-400">Forgot password?</a>
                    </div>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="••••••••">
                    <?php if (session('errors.password')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-zinc-700 bg-card text-primary focus:ring-primary focus:ring-offset-zinc-900">
                <label for="remember" class="ml-2 block text-sm text-zinc-500">Remember me for 30 days</label>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Sign in
            </button>
        </form>

        <p class="text-center text-sm text-zinc-600">
            Don't have an account?
            <a href="<?= base_url('register') ?>" class="font-medium text-primary hover:text-blue-400">Register now</a>
        </p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Registration - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen py-10 relative overflow-x-hidden">
    
    
    <!-- Background Overlay (Minimalist Dark) -->
    <!-- Background -->
    <div class="fixed inset-0 bg-card z-0 pointer-events-none"></div>

    <div class="w-full max-w-md p-8 space-y-8 bg-card/80 backdrop-blur-md rounded-xl shadow-[0_0_30px_rgba(234,179,8,0.15)] border border-yellow-500/50 relative z-10">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-yellow-500 tracking-tight">Cinema Owner</h1>
            <p class="mt-2 text-sm text-zinc-600">Register as a Cinema Owner to manage your cinemas</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-4" action="<?= base_url('owner/register') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div>
                <label for="name" class="block text-sm font-medium text-zinc-500">Full Name</label>
                <input id="name" name="name" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors" placeholder="John Doe" value="<?= old('name') ?>">
                <?php if (session('errors.name')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.name') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-zinc-500">Email address</label>
                <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors" placeholder="name@example.com" value="<?= old('email') ?>">
                <?php if (session('errors.email')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="phone" class="block text-sm font-medium text-zinc-500">Phone Number (Required)</label>
                <input id="phone" name="phone" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors" placeholder="08123456789" value="<?= old('phone') ?>">
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-zinc-500">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors" placeholder="Min 8 characters">
                <?php if (session('errors.password')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-zinc-500">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors" placeholder="Repeat password">
                <?php if (session('errors.confirm_password')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.confirm_password') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 mt-6 border border-transparent rounded-md shadow-sm text-sm font-medium text-zinc-900 bg-yellow-500 hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-yellow-500 transition-colors">
                Register as Owner
            </button>
        </form>

        <p class="text-center text-sm text-zinc-600">
            Are you a customer? 
            <a href="<?= base_url('register') ?>" class="font-medium text-primary hover:text-blue-400">Register here</a>
        </p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Approval - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-md p-8 space-y-8 bg-card rounded-xl shadow-2xl border border-blue-500/50 text-center">
        <div>
            <svg class="mx-auto h-16 w-16 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h1 class="mt-4 text-2xl font-bold text-white tracking-tight">Pending Approval</h1>
            <p class="mt-2 text-sm text-zinc-600">
                Your account or registration is currently under review by our administration team.
            </p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="mt-8 pt-6 border-t border-zinc-800">
            <p class="text-sm text-zinc-600">
                You will be notified via email once your account has been approved. If you have any questions, please contact support.
            </p>
            <div class="mt-6">
                <a href="<?= base_url('logout') ?>" class="text-primary hover:text-blue-400 text-sm font-medium">
                    Sign Out
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen py-10 relative overflow-x-hidden">
    
    
    <!-- Background Overlay (Minimalist Dark) -->
    <!-- Background -->
    <div class="fixed inset-0 bg-card z-0 pointer-events-none"></div>

    <div class="w-full max-w-md p-8 space-y-8 bg-card/80 backdrop-blur-md rounded-xl shadow-[0_20px_50px_rgba(8,112,184,0.07)] border border-zinc-700/50 relative z-10">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-600">Create an account to book your tickets</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-4" action="<?= base_url('register') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div>
                <label for="name" class="block text-sm font-medium text-zinc-500">Full Name</label>
                <input id="name" name="name" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="John Doe" value="<?= old('name') ?>">
                <?php if (session('errors.name')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.name') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-zinc-500">Email address</label>
                <input id="email" name="email" type="email" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="name@example.com" value="<?= old('email') ?>">
                <?php if (session('errors.email')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.email') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="phone" class="block text-sm font-medium text-zinc-500">Phone Number (Optional)</label>
                <input id="phone" name="phone" type="text" class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="08123456789" value="<?= old('phone') ?>">
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-zinc-500">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Min 8 characters">
                <?php if (session('errors.password')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                <?php endif; ?>
            </div>
            
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-zinc-500">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Repeat password">
                <?php if (session('errors.confirm_password')) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= session('errors.confirm_password') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full flex justify-center py-2.5 px-4 mt-6 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-zinc-600">
            Already have an account?
            <a href="<?= base_url('login') ?>" class="font-medium text-primary hover:text-blue-400">Sign in here</a>
        </p>

        <div class="border-t border-zinc-800 pt-6 mt-6">
            <p class="text-center text-sm text-zinc-600">
                Are you a Cinema Owner? <br>
                <a href="<?= base_url('owner/register') ?>" class="font-medium text-yellow-500 hover:text-yellow-400 mt-1 inline-block">Register your cinema here</a>
            </p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-card rounded-xl shadow-2xl border border-zinc-800">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-600">Set your new password</p>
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
                    <label for="password" class="block text-sm font-medium text-zinc-500">New Password</label>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Min 8 characters">
                    <?php if (session('errors.password')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.password') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-zinc-500">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Repeat password">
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-card rounded-xl shadow-2xl border border-zinc-800 text-center">
        <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
        <p class="mt-2 text-lg text-zinc-500">Please Verify Your Email</p>
        <p class="text-sm text-zinc-600">
            We have sent a verification link to your email address. 
            Please check your inbox and click the link to activate your account.
        </p>
        <a href="<?= base_url('login') ?>" class="inline-block mt-4 text-primary hover:text-blue-400 font-medium">Return to Login</a>
    </div>
</body>
</html>
