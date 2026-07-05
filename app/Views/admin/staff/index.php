<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="mb-8">
    <h2 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
        <i class="fa-solid fa-user-check text-primary"></i> Pending Staff Approvals
    </h2>
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-card/70 border-b border-zinc-800">
                    <tr>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Email</th>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Role</th>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Department</th>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Cinema</th>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Invited By</th>
                        <th class="text-left px-6 py-4 font-medium text-zinc-600">Date</th>
                        <th class="text-right px-6 py-4 font-medium text-zinc-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    <?php if (empty($invitations)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-full bg-card flex items-center justify-center">
                                    <i class="fa-solid fa-check text-2xl text-zinc-600"></i>
                                </div>
                                <p class="text-zinc-600 text-sm">No pending staff invitations to approve.</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($invitations as $inv): ?>
                    <tr class="hover:bg-card/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-envelope text-zinc-600 text-xs"></i>
                                <span class="text-white"><?= esc($inv->email) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-zinc-500 capitalize"><?= esc(str_replace('_', ' ', $inv->role)) ?></span>
                        </td>
                        <td class="px-6 py-4 text-zinc-600">
                            <?= esc($inv->department ?? '-') ?>
                        </td>
                        <td class="px-6 py-4 text-zinc-500 font-medium">
                            <?= esc($inv->cinema_name ?? '-') ?>
                        </td>
                        <td class="px-6 py-4 text-zinc-600">
                            <?= esc($inv->invited_by_name ?? '-') ?>
                        </td>
                        <td class="px-6 py-4 text-zinc-600 text-xs">
                            <?= date('d M Y, H:i', strtotime($inv->created_at)) ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="<?= base_url('admin/staff/verify/' . $inv->id) ?>" onsubmit="return confirm('Approve this staff invitation?')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="<?= base_url('admin/staff/reject/' . $inv->id) ?>" onsubmit="return confirm('Reject this staff invitation?')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
