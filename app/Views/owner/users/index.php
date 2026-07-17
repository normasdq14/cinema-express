<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active' => 'bg-green-500/10 text-green-400 border border-green-500/20',
    'banned' => 'bg-red-500/10 text-red-400 border border-red-500/20',
];
?>

<?php $this->section('header_actions') ?>
    <?php if (can('users.create')): ?>
    <a href="<?= base_url('owner/users/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New User
    </a>
    <?php endif; ?>
<?php $this->endSection() ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search by name or email..."
               class="w-full pl-9 pr-4 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>
    <select name="status"
            class="bg-card border border-zinc-700 text-sm text-zinc-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
        <option value="">All Statuses</option>
        <option value="active"  <?= ($filters['status'] ?? '') === 'active'  ? 'selected' : '' ?>>Active</option>
        <option value="banned"  <?= ($filters['status'] ?? '') === 'banned'  ? 'selected' : '' ?>>Banned</option>
    </select>
    <button type="submit"
            class="bg-card hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('owner/users') ?>"
       class="bg-card border border-zinc-700 hover:bg-card text-zinc-600 text-sm font-medium px-4 py-2 rounded-lg transition-colors text-center">
        Reset
    </a>
</form>

<!-- Table -->
<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">#</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">User</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600 hidden md:table-cell">Phone</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600 hidden lg:table-cell">Roles</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600">Status</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-600 hidden sm:table-cell">Joined</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="text-center py-16 text-zinc-600">
                        <i class="fa-solid fa-users text-4xl mb-3 block opacity-30"></i>
                        No users found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($users as $i => $user): ?>
                <tr class="hover:bg-card/40 transition-colors">
                    <td class="px-6 py-4 text-zinc-600"><?= $i + 1 ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-card border border-zinc-700 flex items-center justify-center text-zinc-600 font-bold uppercase shrink-0">
                                <?= mb_substr($user->name, 0, 1) ?>
                            </div>
                            <div>
                                <p class="font-medium text-white"><?= esc($user->name) ?></p>
                                <p class="text-xs text-zinc-600"><?= esc($user->email) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-zinc-600 hidden md:table-cell"><?= esc($user->phone ?? '-') ?></td>
                    <td class="px-6 py-4 hidden lg:table-cell">
                        <?php
                        $db = \Config\Database::connect();
                        $roles = $db->table('roles')
                            ->select('roles.name')
                            ->join('user_roles','user_roles.role_id = roles.id')
                            ->where('user_roles.user_id', $user->id)
                            ->get()->getResult();
                        ?>
                        <div class="flex flex-wrap gap-1">
                            <?php foreach ($roles as $r): ?>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20"><?= esc($r->name) ?></span>
                            <?php endforeach; ?>
                            <?php if (empty($roles)): ?>
                                <span class="text-zinc-600 text-xs">No role</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $statusColors[$user->status] ?? 'bg-card text-zinc-600' ?>">
                            <?= ucfirst($user->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-zinc-600 text-xs hidden sm:table-cell">
                        <?= date('d M Y', strtotime($user->created_at)) ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <a href="<?= base_url('owner/users/show/'.$user->id) ?>"
                               class="p-1.5 rounded-lg bg-card hover:bg-card text-zinc-600 hover:text-white transition-colors" title="View">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <?php if (can('users.edit')): ?>
                            <a href="<?= base_url('owner/users/edit/'.$user->id) ?>"
                               class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-600 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('users.edit')): ?>
                                <?php if ($user->status === 'active'): ?>
                                <a href="<?= base_url('owner/users/ban/'.$user->id) ?>"
                                   onclick="return confirm('Ban this user?')"
                                   class="p-1.5 rounded-lg bg-card hover:bg-yellow-500/20 text-zinc-600 hover:text-yellow-400 transition-colors" title="Ban">
                                    <i class="fa-solid fa-ban text-xs"></i>
                                </a>
                                <?php else: ?>
                                <a href="<?= base_url('owner/users/unban/'.$user->id) ?>"
                                   onclick="return confirm('Unban this user?')"
                                   class="p-1.5 rounded-lg bg-card hover:bg-green-500/20 text-zinc-600 hover:text-green-400 transition-colors" title="Unban">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (can('users.delete')): ?>
                            <a href="<?= base_url('owner/users/delete/'.$user->id) ?>"
                               onclick="return confirm('Permanently delete this user? This action cannot be undone.')"
                               class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php if (isset($pager)): ?>
    <div class="mt-4">
        <?= $pager->links('default', 'pagination') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
