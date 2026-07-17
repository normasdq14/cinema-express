<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?= $this->include('components/alert') ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Permissions Table -->
    <div class="lg:col-span-2">
        <div class="bg-card border border-zinc-800 rounded-xl overflow-hidden">
            <div class="p-6 border-b border-zinc-800">
                <h2 class="text-xl font-bold text-white">Permissions List</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-400">
                    <thead class="text-xs uppercase bg-zinc-800/50 text-zinc-300">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-medium">ID</th>
                            <th scope="col" class="px-6 py-4 font-medium">Permission Name</th>
                            <th scope="col" class="px-6 py-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        <?php foreach ($permissions as $perm): ?>
                        <tr class="hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">#<?= $perm->id ?></td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-white"><?= esc($perm->name) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="<?= base_url('admin/permissions/delete/' . $perm->id) ?>" class="text-red-500 hover:text-red-400 transition-colors" onclick="return confirm('Are you sure you want to delete this permission?')" title="Delete Permission">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($permissions)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-zinc-500">
                                No permissions found.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add Permission Form -->
    <div class="lg:col-span-1">
        <div class="bg-card border border-zinc-800 rounded-xl p-6 sticky top-24">
            <h2 class="text-xl font-bold text-white mb-6">Add Permission</h2>
            <form action="<?= base_url('admin/permissions/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-5">
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Permission Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" 
                           class="w-full bg-zinc-900 border border-zinc-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" 
                           placeholder="e.g. movies.create" required>
                    <?php if (session('errors.name')) : ?>
                        <p class="text-red-500 text-xs mt-2"><?= session('errors.name') ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-red-700 text-white font-medium px-4 py-2.5 rounded-lg shadow shadow-primary/30 transition-all">
                    Save Permission
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
