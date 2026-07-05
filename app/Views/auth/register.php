<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Register - Cinema Express<?= $this->endSection() ?>

<?= $this->section('subtitle') ?>Create an account to book your tickets<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form class="space-y-4" action="<?= base_url('register') ?>" method="POST">
    <?= csrf_field() ?>
    
    <div>
        <label for="name" class="block text-sm font-medium text-zinc-400">Full Name</label>
        <input id="name" name="name" type="text" required 
               class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
               placeholder="John Doe" value="<?= old('name') ?>">
        <?php if (session('errors.name')) : ?>
            <p class="text-primary text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i><?= session('errors.name') ?></p>
        <?php endif; ?>
    </div>
    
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
        <label for="phone" class="block text-sm font-medium text-zinc-400">Phone Number (Optional)</label>
        <input id="phone" name="phone" type="text" 
               class="mt-1 block w-full px-4 py-3 bg-zinc-900/50 border border-zinc-800 focus:border-primary rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-1 focus:ring-primary transition-all text-sm" 
               placeholder="08123456789" value="<?= old('phone') ?>">
    </div>
    
    <div>
        <label for="password" class="block text-sm font-medium text-zinc-400">Password</label>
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

    <button type="submit" 
            class="w-full flex justify-center py-3 px-4 mt-6 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-all cursor-pointer">
        Create Account
    </button>
</form>

<div class="mt-6 text-center text-sm text-zinc-500">
    Already have an account?
    <a href="<?= base_url('login') ?>" class="font-bold text-primary hover:text-red-400 transition-colors ml-1">Sign in here</a>
</div>
<?= $this->endSection() ?>
