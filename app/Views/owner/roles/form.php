<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/roles') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
<?php $this->endSection() ?>

<form action="<?= $role ? base_url('owner/roles/update/'.$role->id) : base_url('owner/roles/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
        <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Role Information</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-zinc-500 mb-1.5">Role Name <span class="text-primary">*</span></label>
                <input type="text" name="name" value="<?= old('name', $role ? $role->name : '') ?>"
                       required <?= $role && in_array($role->name, ['super_admin', 'owner', 'branch_manager', 'cashier', 'customer']) ? 'readonly' : '' ?>
                       class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors <?= ($role && in_array($role->name, ['super_admin', 'owner', 'branch_manager', 'cashier', 'customer'])) ? 'opacity-50 cursor-not-allowed' : '' ?>">
            </div>

            <?php if (isset($permissions)): ?>
            <div class="pt-4">
                <label class="block text-sm font-medium text-zinc-500 mb-3">Assign Permissions</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach ($permissions as $perm): ?>
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-zinc-800 bg-card/50 hover:bg-card cursor-pointer transition-colors">
                            <input type="checkbox" name="permissions[]" value="<?= $perm->id ?>" 
                                   <?= in_array($perm->id, $rolePermIds) ? 'checked' : '' ?>
                                   class="w-4 h-4 text-primary bg-card border-zinc-700 rounded focus:ring-primary focus:ring-offset-zinc-900">
                            <span class="text-sm text-zinc-500"><?= esc($perm->name) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-8 pt-5 border-t border-zinc-800 flex justify-end gap-3">
            <a href="<?= base_url('owner/roles') ?>"
               class="px-5 py-2.5 bg-card hover:bg-card text-zinc-500 text-sm font-medium rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-5 py-2.5 bg-primary hover:bg-red-700 text-white text-sm font-medium rounded-lg shadow shadow-primary/30 transition-colors">
                Save Role
            </button>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
