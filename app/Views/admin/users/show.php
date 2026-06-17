<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">User Detail</h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('admin/users') ?>" class="hover:text-white">Users</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Detail</span>
        </nav>
    </div>
    <div class="flex gap-2">
        <?php if (can('users.edit')): ?>
        <a href="<?= base_url('admin/users/edit/'.$user->id) ?>"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-pen"></i> Edit
        </a>
        <?php endif; ?>
        <a href="<?= base_url('admin/users') ?>"
           class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<?= $this->include('components/alert') ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Profile Card -->
    <div class="bg-card border border-zinc-800 rounded-xl p-6 text-center space-y-4">
        <div class="w-20 h-20 rounded-full bg-zinc-800 border-2 border-zinc-700 mx-auto flex items-center justify-center text-white text-3xl font-bold uppercase">
            <?= mb_substr($user->name, 0, 1) ?>
        </div>
        <div>
            <h2 class="text-xl font-bold text-white"><?= esc($user->name) ?></h2>
            <p class="text-zinc-500 text-sm"><?= esc($user->email) ?></p>
        </div>

        <?php
        $statusMap = [
            'active' => ['label' => 'Active',  'class' => 'bg-green-500/10 text-green-400 border-green-500/20'],
            'banned' => ['label' => 'Banned', 'class' => 'bg-red-500/10 text-red-400 border-red-500/20'],
        ];
        $s = $statusMap[$user->status] ?? ['label' => $user->status, 'class' => 'bg-zinc-700 text-zinc-400 border-zinc-600'];
        ?>
        <span class="inline-block text-xs font-medium px-3 py-1 rounded-full border <?= $s['class'] ?>">
            <?= $s['label'] ?>
        </span>

        <!-- Quick Actions -->
        <div class="flex gap-2 justify-center pt-2 border-t border-zinc-800">
            <?php if ($user->status === 'active'): ?>
            <a href="<?= base_url('admin/users/ban/'.$user->id) ?>"
               onclick="return confirm('Ban this user?')"
               class="flex-1 text-center text-xs font-medium px-3 py-2 rounded-lg bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500/20 border border-yellow-500/20 transition-colors">
                <i class="fa-solid fa-ban mr-1"></i> Ban
            </a>
            <?php else: ?>
            <a href="<?= base_url('admin/users/unban/'.$user->id) ?>"
               onclick="return confirm('Unban this user?')"
               class="flex-1 text-center text-xs font-medium px-3 py-2 rounded-lg bg-green-500/10 text-green-400 hover:bg-green-500/20 border border-green-500/20 transition-colors">
                <i class="fa-solid fa-circle-check mr-1"></i> Unban
            </a>
            <?php endif; ?>
            <?php if (can('users.delete')): ?>
            <a href="<?= base_url('admin/users/delete/'.$user->id) ?>"
               onclick="return confirm('Delete this user permanently?')"
               class="flex-1 text-center text-xs font-medium px-3 py-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20 transition-colors">
                <i class="fa-solid fa-trash mr-1"></i> Delete
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Detail Panel -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Info -->
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4 pb-3 border-b border-zinc-800">Account Information</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-zinc-500 mb-1">Full Name</dt>
                    <dd class="text-white font-medium"><?= esc($user->name) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-500 mb-1">Email</dt>
                    <dd class="text-white font-medium"><?= esc($user->email) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-500 mb-1">Phone</dt>
                    <dd class="text-white font-medium"><?= esc($user->phone ?? '-') ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-500 mb-1">Membership</dt>
                    <dd class="text-white font-medium">
                        <?php if ($membership): ?>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                                ⭐ <?= esc($membership->name) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-zinc-500">No membership</span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-zinc-500 mb-1">Member Since</dt>
                    <dd class="text-white font-medium"><?= date('d M Y', strtotime($user->created_at)) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-500 mb-1">Last Updated</dt>
                    <dd class="text-white font-medium"><?= date('d M Y, H:i', strtotime($user->updated_at)) ?></dd>
                </div>
            </dl>
        </div>

        <!-- Roles -->
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4 pb-3 border-b border-zinc-800">Assigned Roles</h3>
            <?php if (!empty($userRoles)): ?>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($userRoles as $role): ?>
                <span class="inline-flex items-center gap-1.5 text-sm font-medium px-3 py-1.5 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    <i class="fa-solid fa-shield-halved text-xs"></i> <?= esc($role->name) ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-zinc-500 text-sm">No roles assigned.</p>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
