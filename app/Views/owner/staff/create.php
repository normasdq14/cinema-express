<?= $this->extend('layouts/owner') ?>

<?= $this->section('content') ?>
<div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-2xl md:text-3xl text-white font-bold">Create Staff Account</h1>
            <p class="text-zinc-500 text-sm mt-1">Directly create an active account for your staff.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="<?= base_url('owner/staff') ?>" class="btn bg-card border border-zinc-800 text-zinc-400 hover:border-gray-500 rounded px-4 py-2">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="mb-4 bg-red-900 border border-red-500 text-red-300 px-4 py-3 rounded relative">
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="mb-4 bg-red-900 border border-red-500 text-red-300 px-4 py-3 rounded relative">
            <ul class="list-disc pl-5">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] shadow-lg rounded-sm border border-zinc-800">
        <div class="p-6">
            <form action="<?= base_url('owner/staff/store') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-400 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" class="form-input w-full bg-card border border-zinc-800 text-white rounded px-3 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" value="<?= old('name') ?>" required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-zinc-400 mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" class="form-input w-full bg-card border border-zinc-800 text-white rounded px-3 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" value="<?= old('email') ?>" required>
                        <p class="text-xs text-gray-500 mt-1">Temporary password will be sent to this email (if configured).</p>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-zinc-400 mb-1">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-input w-full bg-card border border-zinc-800 text-white rounded px-3 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" value="<?= old('phone') ?>">
                    </div>

                    <div>
                        <label for="role_id" class="block text-sm font-medium text-zinc-400 mb-1">Role <span class="text-red-500">*</span></label>
                        <select id="role_id" name="role_id" class="form-select w-full bg-card border border-zinc-800 text-white rounded px-3 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                            <option value="">Select Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role->id ?>" <?= old('role_id') == $role->id ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $role->name)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="department_id" class="block text-sm font-medium text-zinc-400 mb-1">Department <span class="text-red-500">*</span></label>
                        <select id="department_id" name="department_id" class="form-select w-full bg-card border border-zinc-800 text-white rounded px-3 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept->id ?>" <?= old('department_id') == $dept->id ? 'selected' : '' ?>><?= $dept->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-zinc-800 mt-6">
                    <button type="submit" class="btn bg-primary hover:bg-red-700 text-white rounded px-4 py-2">
                        <i class="fas fa-plus mr-2"></i> Create Staff Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
