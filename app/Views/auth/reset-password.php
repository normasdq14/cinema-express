<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Reset Password - Cinema Express<?= $this->endSection() ?>

<?= $this->section('subtitle') ?>Set your new password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form class="space-y-6" action="<?= base_url('reset-password') ?>" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= esc($token) ?>">
    
    <div class="space-y-4">
        <div>
            <label for="password" class="block text-sm font-medium text-zinc-400">New Password</label>
            <input id="password" name="password" type="password" required 
                   class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
                   placeholder="Min 8 characters">
            <?php if (session('errors.password')) : ?>
                <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.password') ?></p>
            <?php endif; ?>
        </div>
        
        <div>
            <label for="confirm_password" class="block text-sm font-medium text-zinc-400">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" required 
                   class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
                   placeholder="Repeat password">
            <?php if (session('errors.confirm_password')) : ?>
                <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.confirm_password') ?></p>
            <?php endif; ?>
        </div>
    </div>

    <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-all cursor-pointer">
        Reset Password
    </button>
</form>
<?= $this->endSection() ?>
