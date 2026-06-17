<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $user !== null; ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white"><?= $isEdit ? 'Edit User' : 'Add New User' ?></h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('admin/users') ?>" class="hover:text-white">Users</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium"><?= $isEdit ? 'Edit' : 'Add New' ?></span>
        </nav>
    </div>
    <a href="<?= base_url('admin/users') ?>"
       class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<?= $this->include('components/alert') ?>

<form action="<?= $isEdit ? base_url('admin/users/update/'.$user->id) : base_url('admin/users/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Basic Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Full Name <span class="text-primary">*</span></label>
                        <input type="text" name="name" value="<?= old('name', $user?->name ?? '') ?>"
                               required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Email Address <span class="text-primary">*</span></label>
                        <input type="email" name="email" value="<?= old('email', $user?->email ?? '') ?>"
                               <?= $isEdit ? 'readonly' : 'required' ?>
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors <?= $isEdit ? 'opacity-60 cursor-not-allowed' : '' ?>">
                        <?php if ($isEdit): ?>
                            <p class="text-xs text-zinc-600 mt-1">Email cannot be changed after creation.</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Phone Number</label>
                        <input type="text" name="phone" value="<?= old('phone', $user?->phone ?? '') ?>"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">
                                Password <?= $isEdit ? '' : '<span class="text-primary">*</span>' ?>
                            </label>
                            <input type="password" name="password"
                                   <?= $isEdit ? '' : 'required' ?>
                                   placeholder="<?= $isEdit ? 'Leave blank to keep current' : 'Min 8 characters' ?>"
                                   class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Confirm Password</label>
                            <input type="password" name="confirm_password"
                                   placeholder="Repeat password"
                                   class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Sidebar Panels -->
        <div class="space-y-6">

            <!-- Status & Membership -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Account Settings</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Status <span class="text-primary">*</span></label>
                        <select name="status"
                                class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="active"  <?= old('status', $user?->status) === 'active'  ? 'selected' : '' ?>>Active</option>
                            <option value="banned"  <?= old('status', $user?->status) === 'banned'  ? 'selected' : '' ?>>Banned</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Membership Level</label>
                        <select name="membership_level_id"
                                class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="">-- None --</option>
                            <?php foreach ($memberships as $m): ?>
                                <option value="<?= $m->id ?>"
                                    <?= (string)old('membership_level_id', $user?->membership_level_id) === (string)$m->id ? 'selected' : '' ?>>
                                    <?= esc($m->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Roles -->
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Assign Roles</h2>
                <div class="space-y-2.5">
                    <?php foreach ($roles as $role): ?>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="roles[]" value="<?= $role->id ?>"
                                   class="sr-only peer"
                                   <?= in_array($role->id, $userRoles) ? 'checked' : '' ?>>
                            <div class="w-5 h-5 rounded border border-zinc-600 peer-checked:bg-primary peer-checked:border-primary flex items-center justify-center transition-all">
                                <i class="fa-solid fa-check text-white text-xs hidden peer-checked:block"></i>
                            </div>
                        </div>
                        <span class="text-sm text-zinc-400 group-hover:text-white transition-colors"><?= esc($role->name) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Save Button -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create User' ?>
            </button>
        </div>

    </div>
</form>

<?= $this->endSection() ?>
