<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?= $this->include('components/alert') ?>

<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-zinc-400">
            <thead class="text-xs uppercase bg-zinc-800/50 text-zinc-300">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium">ID</th>
                    <th scope="col" class="px-6 py-4 font-medium">Role Name</th>
                    <th scope="col" class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php foreach ($roles as $role): ?>
                <tr class="hover:bg-zinc-800/30 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">#<?= $role->id ?></td>
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-white"><?= esc($role->name) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="<?= base_url('admin/roles/edit/' . $role->id) ?>" class="text-blue-500 hover:text-blue-400 transition-colors" title="Edit Role & Permissions">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <?php if(!in_array($role->name, ['super_admin', 'owner'])): ?>
                            <a href="<?= base_url('admin/roles/delete/' . $role->id) ?>" class="text-red-500 hover:text-red-400 transition-colors" onclick="return confirm('Are you sure you want to delete this role?')" title="Delete Role">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($roles)): ?>
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-zinc-500">
                        No roles found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
