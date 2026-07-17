<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/roles/create') ?>"
       class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
        <i class="fa-solid fa-plus"></i> Create New Role
    </a>
<?php $this->endSection() ?>

<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-card/70 border-b border-zinc-800">
                <tr>
                    <th class="px-5 py-4 text-left font-semibold text-zinc-500 w-16">ID</th>
                    <th class="px-5 py-4 text-left font-semibold text-zinc-500">Role Name</th>
                    <th class="px-5 py-4 text-right font-semibold text-zinc-500 w-32">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($roles)): ?>
                <tr>
                    <td colspan="3" class="px-5 py-8 text-center text-zinc-600">
                        No roles found.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($roles as $role): ?>
                    <tr class="hover:bg-card/30 transition-colors">
                        <td class="px-5 py-4 text-zinc-600"><?= $role->id ?></td>
                        <td class="px-5 py-4">
                            <span class="font-medium text-white"><?= esc($role->name) ?></span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="<?= base_url('owner/roles/edit/' . $role->id) ?>" class="p-1.5 rounded-lg bg-card hover:bg-blue-500/20 text-zinc-600 hover:text-blue-400 transition-colors" title="Edit & Permissions">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= base_url('owner/roles/delete/' . $role->id) ?>" onclick="return confirm('Delete this role?')" class="p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
