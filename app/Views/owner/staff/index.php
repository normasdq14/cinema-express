<?= $this->extend('layouts/owner') ?>

<?= $this->section('content') ?>
<div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-2xl md:text-3xl text-white font-bold">Manage Staff</h1>
            <p class="text-zinc-500 text-sm mt-1">Manage employment lifecycle and permissions for your staff.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="<?= base_url('owner/staff/create') ?>" class="btn bg-primary hover:bg-red-700 text-white rounded px-4 py-2">
                <i class="fas fa-plus mr-2"></i> Add Staff
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-4 bg-green-900 border border-green-500 text-green-300 px-4 py-3 rounded relative">
            <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="mb-4 bg-red-900 border border-red-500 text-red-300 px-4 py-3 rounded relative">
            <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('temp_password')) : ?>
        <div class="mb-6 bg-yellow-900 border-l-4 border-yellow-500 p-4 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-300">
                        Temporary Password Generated
                    </h3>
                    <div class="mt-2 text-sm text-yellow-200">
                        <p>
                            <?= session()->getFlashdata('reset_password_flag') ? 'Password has been reset' : 'Staff account created' ?>. 
                            If the email cannot be delivered, you can copy the temporary password below and give it directly to the staff.
                        </p>
                        <div class="mt-3 flex items-center bg-card p-2 rounded border border-yellow-700 w-max">
                            <code class="font-mono text-lg text-white font-bold tracking-widest mr-4"><?= session()->getFlashdata('temp_password') ?></code>
                            <button onclick="navigator.clipboard.writeText('<?= session()->getFlashdata('temp_password') ?>'); alert('Password copied!');" class="text-sm bg-yellow-600 text-white px-3 py-1 rounded hover:bg-yellow-500">
                                <i class="fas fa-copy mr-1"></i> Copy
                            </button>
                        </div>
                        <p class="mt-2 text-xs italic">Note: Staff will be forced to change this password upon their first login.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] shadow-lg rounded-sm border border-zinc-800">
        <header class="px-5 py-4 border-b border-zinc-800">
            <h2 class="font-semibold text-white">Staff Roster</h2>
        </header>
        <div class="p-3">
            <div class="overflow-x-auto">
                <table class="table-auto w-full">
                    <thead class="text-xs font-semibold uppercase text-zinc-500 bg-card">
                        <tr>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-left">Name</div></th>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-left">Role</div></th>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-left">Department</div></th>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-left">Identity Status</div></th>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-left">Assignment Status</div></th>
                            <th class="p-2 whitespace-nowrap"><div class="font-semibold text-center">Actions</div></th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-700">
                        <?php if(empty($staff)): ?>
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">No staff found for this cinema.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach($staff as $member): ?>
                            <tr>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 shrink-0 mr-2 sm:mr-3">
                                            <div class="w-10 h-10 rounded-full bg-gray-700 text-zinc-400 flex items-center justify-center font-bold">
                                                <?= strtoupper(substr($member->name, 0, 1)) ?>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-medium text-white"><?= $member->name ?></div>
                                            <div class="text-xs text-zinc-500"><?= $member->email ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left font-medium text-blue-400"><?= ucwords(str_replace('_', ' ', $member->role_name ?? '')) ?></div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left text-zinc-400"><?= $member->department_name ?></div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">
                                        <?php if($member->account_status == 'active'): ?>
                                            <span class="px-2 py-1 bg-green-900 text-green-300 rounded-full text-xs font-medium border border-green-700">Active</span>
                                        <?php else: ?>
                                            <span class="px-2 py-1 bg-red-900 text-red-300 rounded-full text-xs font-medium border border-red-700"><?= ucfirst($member->account_status) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">
                                        <?php 
                                            $bg = 'bg-card'; $text = 'text-zinc-400'; $border = 'border-gray-600';
                                            if ($member->assignment_status == 'active') { $bg = 'bg-green-900'; $text = 'text-green-300'; $border = 'border-green-700'; }
                                            else if ($member->assignment_status == 'suspended') { $bg = 'bg-yellow-900'; $text = 'text-yellow-300'; $border = 'border-yellow-700'; }
                                            else if ($member->assignment_status == 'transferred') { $bg = 'bg-purple-900'; $text = 'text-purple-300'; $border = 'border-purple-700'; }
                                        ?>
                                        <span class="px-2 py-1 <?= $bg ?> <?= $text ?> rounded-full text-xs font-medium border <?= $border ?>">
                                            <?= ucfirst($member->assignment_status) ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex justify-center space-x-2">
                                        <!-- Actions Dropdown Simulation -->
                                        <?php if ($member->assignment_status === 'active'): ?>
                                            <form action="<?= base_url('owner/staff/suspend/' . $member->id) ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to suspend this staff?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-xs bg-yellow-900 text-yellow-300 border border-yellow-700 px-2 py-1 rounded hover:bg-yellow-800" title="Suspend">
                                                    Suspend
                                                </button>
                                            </form>
                                        <?php elseif ($member->assignment_status === 'suspended'): ?>
                                            <form action="<?= base_url('owner/staff/activate/' . $member->id) ?>" method="POST" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-xs bg-green-900 text-green-300 border border-green-700 px-2 py-1 rounded hover:bg-green-800" title="Activate">
                                                    Activate
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if (in_array($member->assignment_status, ['active', 'suspended'])): ?>
                                            <form action="<?= base_url('owner/staff/reset-password/' . $member->user_id) ?>" method="POST" class="inline" onsubmit="return confirm('Generate a new temporary password for this user?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-xs bg-blue-900 text-blue-300 border border-blue-700 px-2 py-1 rounded hover:bg-blue-800" title="Reset Password">
                                                    Reset PW
                                                </button>
                                            </form>
                                            <form action="<?= base_url('owner/staff/archive/' . $member->id) ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to archive this assignment? They will lose access to this cinema immediately.');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-xs bg-red-900 text-red-300 border border-red-700 px-2 py-1 rounded hover:bg-red-800" title="Archive">
                                                    Archive
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
