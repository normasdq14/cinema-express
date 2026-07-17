<?= $this->extend('layouts/owner') ?>

<?= $this->section('title') ?>Cinema Approvals<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-white tracking-tight">Cinema Approvals</h1>
        <p class="text-zinc-600 text-sm mt-1">Manage and verify new cinema owner registrations.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-xl mb-6 flex items-start">
        <i class="fa-solid fa-check-circle mt-1 mr-3"></i>
        <div><?= session()->getFlashdata('success') ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="bg-red-500/10 border border-red-500 text-red-500 p-4 rounded-xl mb-6 flex items-start">
        <i class="fa-solid fa-triangle-exclamation mt-1 mr-3"></i>
        <div><?= session()->getFlashdata('error') ?></div>
    </div>
<?php endif; ?>

<div class="bg-card border border-zinc-800 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-card/50 text-zinc-600">
                <tr>
                    <th class="px-6 py-4 font-medium">Cinema Info</th>
                    <th class="px-6 py-4 font-medium">Owner</th>
                    <th class="px-6 py-4 font-medium">Legal Docs</th>
                    <th class="px-6 py-4 font-medium">Date Submitted</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($registrations)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-zinc-600">
                            <i class="fa-solid fa-inbox text-4xl mb-3 block opacity-50"></i>
                            No cinema registrations found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registrations as $reg): ?>
                        <tr class="hover:bg-card/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white"><?= esc($reg->cinema_name) ?></div>
                                <div class="text-xs text-zinc-600"><?= esc($reg->company_name) ?></div>
                                <div class="text-xs text-zinc-600 mt-1"><i class="fa-solid fa-location-dot mr-1"></i><?= esc($reg->city) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-white"><?= esc($reg->applicant_name) ?></div>
                                <div class="text-xs text-zinc-600"><?= esc($reg->applicant_email) ?></div>
                                <div class="text-xs text-zinc-600"><?= esc($reg->phone) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-zinc-500">NIB: <?= esc($reg->business_license) ?></div>
                                <div class="text-xs text-zinc-500">NPWP: <?= esc($reg->npwp) ?></div>
                                <?php if ($reg->document_path): ?>
                                    <a href="<?= base_url(esc($reg->document_path)) ?>" target="_blank" class="text-xs text-primary hover:text-blue-400 mt-2 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-file-arrow-down"></i> View Attachment
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-zinc-600 text-sm">
                                <?= date('d M Y, H:i', strtotime($reg->created_at)) ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($reg->status === 'pending'): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">
                                        Pending
                                    </span>
                                <?php elseif ($reg->status === 'approved'): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">
                                        Approved
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">
                                        <?= ucfirst($reg->status) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <?php if ($reg->status === 'pending'): ?>
                                <div class="flex items-center justify-end gap-2">
                                    <form action="<?= base_url('owner/cinema-registrations/approve/' . $reg->id) ?>" method="POST" onsubmit="return confirm('Approve this cinema registration? This will activate the owner account and create a draft cinema.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-500 text-white text-xs font-medium rounded-lg transition-colors">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="<?= base_url('owner/cinema-registrations/reject/' . $reg->id) ?>" method="POST" onsubmit="return confirm('Reject this cinema registration?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs font-medium rounded-lg transition-colors">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                                <?php else: ?>
                                    <span class="text-zinc-600 text-xs italic">No actions available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
