<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Login - Cinema Express<?= $this->endSection() ?>

<?= $this->section('subtitle') ?>Sign in to book your tickets<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form class="space-y-6" action="<?= base_url('login') ?>" method="POST">
    <?= csrf_field() ?>
    
    <div class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-zinc-400">Email address</label>
            <input id="email" name="email" type="email" required 
                   class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
                   placeholder="name@example.com" value="<?= old('email') ?>">
            <?php if (session('errors.email')) : ?>
                <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.email') ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-zinc-400">Password</label>
                <a href="<?= base_url('forgot-password') ?>" class="text-xs text-primary hover:text-red-400 font-medium transition-colors">Forgot password?</a>
            </div>
            <input id="password" name="password" type="password" required 
                   class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
                   placeholder="••••••••">
            <?php if (session('errors.password')) : ?>
                <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.password') ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex items-center">
        <input id="remember" name="remember" type="checkbox" 
               class="h-4 w-4 rounded border-zinc-800 bg-zinc-900/50 text-primary focus:ring-primary focus:ring-offset-zinc-950 accent-primary cursor-pointer">
        <label for="remember" class="ml-2 block text-sm text-zinc-400 select-none cursor-pointer">Remember me for 30 days</label>
    </div>

    <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-all cursor-pointer">
        Sign in
    </button>
</form>

<div class="mt-6 text-center text-sm text-zinc-500">
    Don't have an account?
    <a href="<?= base_url('register') ?>" class="font-bold text-primary hover:text-red-400 transition-colors ml-1">Register now</a>
</div>
<?= $this->endSection() ?>
