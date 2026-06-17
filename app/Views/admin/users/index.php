<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusColors = [
    'active' => 'bg-green-500/10 text-green-400 border border-green-500/20',
    'banned' => 'bg-red-500/10 text-red-400 border border-red-500/20',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">User Management</h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Users</span>
        </nav>
    </div>
    <?php if (can('users.create')): ?>
    <a href="<?= base_url('admin/users/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Add New User
    </a>
    <?php endif; ?>
</div>

<?= $this->include('components/alert') ?>

<!-- Filters -->
<form method="GET" action="" class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="flex-1 relative">
        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
        <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
               placeholder="Search by name or email..."
               class="w-full pl-9 pr-4 py-2 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
    </div>
    <select name="status"
            class="bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
        <option value="">All Statuses</option>
        <option value="active"  <?= ($filters['status'] ?? '') === 'active'  ? 'selected' : '' ?>>Active</option>
        <option value="banned"  <?= ($filters['status'] ?? '') === 'banned'  ? 'selected' : '' ?>>Banned</option>
    </select>
    <button type="submit"
            class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
    <a href="<?= base_url('admin/users') ?>"
       class="bg-zinc-900 border border-zinc-700 hover:bg-zinc-800 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors text-center">
        Reset
    </a>
</form>

<!-- Table -->
<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-zinc-900/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">#</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">User</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400 hidden md:table-cell">Phone</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400 hidden lg:table-cell">Roles</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400">Status</th>
                    <th class="text-left px-6 py-4 font-medium text-zinc-400 hidden sm:table-cell">Joined</th>
                    <th class="text-right px-6 py-4 font-medium text-zinc-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="text-center py-16 text-zinc-500">
                        <i class="fa-solid fa-users text-4xl mb-3 block opacity-30"></i>
                        No users found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($users as $i => $user): ?>
                <tr class="hover:bg-zinc-900/40 transition-colors">
                    <td class="px-6 py-4 text-zinc-500"><?= $i + 1 ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-400 font-bold uppercase shrink-0">
                                <?= mb_substr($user->name, 0, 1) ?>
                            </div>
                            <div>
                                <p class="font-medium text-white"><?= esc($user->name) ?></p>
                                <p class="text-xs text-zinc-500"><?= esc($user->email) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-zinc-400 hidden md:table-cell"><?= esc($user->phone ?? '-') ?></td>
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
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full <?= $statusColors[$user->status] ?? 'bg-zinc-700 text-zinc-400' ?>">
                            <?= ucfirst($user->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-zinc-500 text-xs hidden sm:table-cell">
                        <?= date('d M Y', strtotime($user->created_at)) ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <a href="<?= base_url('admin/users/show/'.$user->id) ?>"
                               class="p-1.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-white transition-colors" title="View">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <?php if (can('users.edit')): ?>
                            <a href="<?= base_url('admin/users/edit/'.$user->id) ?>"
                               class="p-1.5 rounded-lg bg-zinc-800 hover:bg-blue-500/20 text-zinc-400 hover:text-blue-400 transition-colors" title="Edit">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (can('users.edit')): ?>
                                <?php if ($user->status === 'active'): ?>
                                <a href="<?= base_url('admin/users/ban/'.$user->id) ?>"
                                   onclick="return confirm('Ban this user?')"
                                   class="p-1.5 rounded-lg bg-zinc-800 hover:bg-yellow-500/20 text-zinc-400 hover:text-yellow-400 transition-colors" title="Ban">
                                    <i class="fa-solid fa-ban text-xs"></i>
                                </a>
                                <?php else: ?>
                                <a href="<?= base_url('admin/users/unban/'.$user->id) ?>"
                                   onclick="return confirm('Unban this user?')"
                                   class="p-1.5 rounded-lg bg-zinc-800 hover:bg-green-500/20 text-zinc-400 hover:text-green-400 transition-colors" title="Unban">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (can('users.delete')): ?>
                            <a href="<?= base_url('admin/users/delete/'.$user->id) ?>"
                               onclick="return confirm('Permanently delete this user? This action cannot be undone.')"
                               class="p-1.5 rounded-lg bg-zinc-800 hover:bg-red-500/20 text-zinc-400 hover:text-red-400 transition-colors" title="Delete">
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
