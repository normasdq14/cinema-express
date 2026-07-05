<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Verify Email - Cinema Express<?= $this->endSection() ?>

<?= $this->section('subtitle') ?>Please verify your email to activate your account<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="text-center space-y-4">
    <div class="w-16 h-16 bg-primary/10 border border-primary/20 text-primary rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
        <i class="fa-regular fa-envelope"></i>
    </div>
    
    <p class="text-sm text-zinc-400 leading-relaxed">
        We have sent a verification link to your email address. 
        Please check your inbox and click the link to activate your account.
    </p>
    
    <div class="pt-4">
        <a href="<?= base_url('login') ?>" 
           class="w-full inline-flex justify-center py-3 px-4 border border-zinc-800 rounded-xl text-sm font-bold text-white bg-zinc-900/50 hover:bg-zinc-850 hover:border-zinc-700 transition-all">
            Return to Login
        </a>
    </div>
</div>
<?= $this->endSection() ?>
