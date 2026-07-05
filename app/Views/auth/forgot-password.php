<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Forgot Password - Cinema Express<?= $this->endSection() ?>

<?= $this->section('subtitle') ?>Enter your email to receive a password reset link<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form class="space-y-6" action="<?= base_url('forgot-password') ?>" method="POST">
    <?= csrf_field() ?>
    
    <div>
        <label for="email" class="block text-sm font-medium text-zinc-400">Email address</label>
        <input id="email" name="email" type="email" required 
               class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
               placeholder="name@example.com">
        <?php if (session('errors.email')) : ?>
            <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.email') ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-all cursor-pointer">
        Send Reset Link
    </button>
</form>

<div class="mt-6 text-center text-sm text-zinc-500">
    Remembered your password?
    <a href="<?= base_url('login') ?>" class="font-bold text-primary hover:text-red-400 transition-colors ml-1 font-medium">Sign in</a>
</div>
<?= $this->endSection() ?>
