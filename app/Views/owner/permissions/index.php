<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Permissions Table -->
    <div class="lg:col-span-2 bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm h-fit">
        <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
            <h2 class="font-semibold text-white">All Permissions</h2>
            <span class="text-xs text-zinc-600"><?= count($permissions) ?> total</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-card/70 border-b border-zinc-800">
                    <tr>
                        <th class="px-5 py-4 text-left font-semibold text-zinc-500 w-16">ID</th>
                        <th class="px-5 py-4 text-left font-semibold text-zinc-500">Permission Name</th>
                        <th class="px-5 py-4 text-right font-semibold text-zinc-500 w-24">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    <?php if (empty($permissions)): ?>
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-zinc-600">
                            No permissions found.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($permissions as $perm): ?>
                        <tr class="hover:bg-card/30 transition-colors">
                            <td class="px-5 py-3 text-zinc-600"><?= $perm->id ?></td>
                            <td class="px-5 py-3">
                                <span class="font-medium text-white"><?= esc($perm->name) ?></span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="<?= base_url('owner/permissions/delete/' . $perm->id) ?>" onclick="return confirm('Delete this permission?')" class="inline-block p-1.5 rounded-lg bg-card hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-colors" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Permission Form -->
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 h-fit">
        <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Add New Permission</h2>
        
        <form action="<?= base_url('owner/permissions/store') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-5">
                <label class="block text-sm font-medium text-zinc-500 mb-1.5">Permission Name <span class="text-primary">*</span></label>
                <input type="text" name="name" placeholder="e.g. movies.create" required
                       class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-600 transition-colors">
                <?php if (session('errors.name')) : ?>
                    <p class="text-red-500 text-xs mt-1.5"><?= session('errors.name') ?></p>
                <?php endif; ?>
                <p class="text-zinc-600 text-xs mt-2">Use dot notation for permissions, e.g., <code>module.action</code>.</p>
            </div>
            
            <button type="submit" class="w-full px-4 py-2.5 bg-primary hover:bg-red-700 text-white text-sm font-medium rounded-lg shadow shadow-primary/30 transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-plus"></i> Save Permission
            </button>
        </form>
    </div>

</div>

<?= $this->endSection() ?>
