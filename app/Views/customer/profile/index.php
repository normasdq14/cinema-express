<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>My Profile<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto py-4 space-y-6">

    <!-- Profile Header -->
    <div class="bg-card border border-zinc-800 rounded-2xl p-8 flex flex-col sm:flex-row items-center gap-6">
        <div class="w-24 h-24 rounded-full bg-zinc-800 border-2 border-primary flex items-center justify-center text-white text-4xl font-bold uppercase shrink-0 shadow-lg shadow-primary/20">
            <?= mb_substr(session('userName'), 0, 1) ?>
        </div>
        <div class="text-center sm:text-left">
            <h1 class="text-2xl font-bold text-white"><?= esc($user->name) ?></h1>
            <p class="text-zinc-400"><?= esc($user->email) ?></p>
            <div class="flex flex-wrap gap-2 mt-3 justify-center sm:justify-start">
                <?php foreach ($userRoles as $role): ?>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    <?= esc($role->name) ?>
                </span>
                <?php endforeach; ?>
                <?php if ($membership): ?>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                    ⭐ <?= esc($membership->name) ?> Member
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-card border border-zinc-800 rounded-2xl p-8">
        <h2 class="text-lg font-bold text-white mb-6 pb-4 border-b border-zinc-800">Edit Profile</h2>

        <form action="<?= base_url('profile/update') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-1.5">Full Name</label>
                <input type="text" name="name" value="<?= old('name', $user->name) ?>"
                       required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-1.5">Email Address</label>
                <input type="email" value="<?= esc($user->email) ?>" readonly
                       class="w-full px-3 py-2.5 bg-zinc-900/50 border border-zinc-800 text-zinc-500 text-sm rounded-lg cursor-not-allowed">
                <p class="text-xs text-zinc-600 mt-1">Email cannot be changed.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-300 mb-1.5">Phone Number</label>
                <input type="text" name="phone" value="<?= old('phone', $user->phone ?? '') ?>"
                       placeholder="08xxxxxxxxxx"
                       class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
            </div>

            <div class="border-t border-zinc-800 pt-5">
                <h3 class="text-sm font-semibold text-zinc-300 mb-4">Change Password <span class="text-zinc-500 font-normal">(optional)</span></h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">New Password</label>
                        <input type="password" name="password"
                               placeholder="Min 8 characters"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Confirm Password</label>
                        <input type="password" name="confirm_password"
                               placeholder="Repeat new password"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-6 py-2.5 rounded-xl shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

</div>
<?= $this->endSection() ?>
