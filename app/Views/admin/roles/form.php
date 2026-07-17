<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?= $this->include('components/alert') ?>

<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden max-w-3xl">
    <form action="<?= $role ? base_url('admin/roles/update/'.$role->id) : base_url('admin/roles/store') ?>" method="POST" class="p-6">
        <?= csrf_field() ?>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-zinc-400 mb-2">Role Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="<?= old('name', $role ? $role->name : '') ?>" 
                   class="w-full bg-zinc-900 border border-zinc-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" 
                   required <?= $role && in_array($role->name, ['super_admin', 'owner', 'branch_manager', 'cashier', 'customer']) ? 'readonly' : '' ?>>
        </div>

        <?php if ($role && isset($permissions)): ?>
        <div class="mb-6">
            <label class="block text-sm font-medium text-zinc-400 mb-3">Assign Permissions</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($permissions as $perm): ?>
                    <label class="flex items-center space-x-3 p-3 rounded-lg border border-zinc-800 hover:border-zinc-700 bg-zinc-900/50 cursor-pointer transition-colors">
                        <input type="checkbox" name="permissions[]" value="<?= $perm->id ?>" 
                               class="w-4 h-4 text-primary bg-zinc-900 border-zinc-700 rounded focus:ring-primary focus:ring-offset-zinc-900"
                               <?= in_array($perm->id, $rolePermIds) ? 'checked' : '' ?>>
                        <span class="text-sm text-zinc-300"><?= esc($perm->name) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="flex items-center gap-3 pt-4 border-t border-zinc-800">
            <button type="submit" class="bg-primary hover:bg-red-700 text-white font-medium px-6 py-2.5 rounded-lg shadow shadow-primary/30 transition-all">
                <?= $role ? 'Update Role' : 'Save Role' ?>
            </button>
            <a href="<?= base_url('admin/roles') ?>" class="text-zinc-400 hover:text-white px-4 py-2 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
