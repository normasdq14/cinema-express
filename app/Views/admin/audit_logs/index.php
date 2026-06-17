<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$actionIcons = [
    'create' => 'fa-plus text-green-400',
    'update' => 'fa-pen text-blue-400',
    'delete' => 'fa-trash text-red-400',
    'login'  => 'fa-right-to-bracket text-yellow-400',
    'logout' => 'fa-right-from-bracket text-zinc-400',
    'view'   => 'fa-eye text-cyan-400',
    'export' => 'fa-download text-purple-400',
];

$actionColors = [
    'create' => 'bg-green-500/10 text-green-400 border-green-500/20',
    'update' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
    'delete' => 'bg-red-500/10 text-red-400 border-red-500/20',
    'login'  => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
    'logout' => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20',
    'view'   => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
    'export' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
];
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white flex items-center gap-3">
            <span class="w-10 h-10 bg-primary/20 text-primary rounded-xl flex items-center justify-center"><i class="fa-solid fa-clock-rotate-left"></i></span>
            Audit Logs
        </h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium">Audit Logs</span>
        </nav>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="" class="bg-card border border-zinc-800 rounded-xl p-4 mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <div>
            <label class="block text-xs font-medium text-zinc-400 mb-1">Search</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 text-xs"></i>
                <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>"
                       placeholder="Description, user..."
                       class="w-full pl-8 pr-3 py-2 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary placeholder-zinc-500 transition-colors">
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-400 mb-1">Module</label>
            <select name="module" class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                <option value="">All Modules</option>
                <?php foreach($modules as $m): ?>
                    <option value="<?= esc($m->module) ?>" <?= ($filters['module'] ?? '') === $m->module ? 'selected' : '' ?>><?= ucfirst(esc($m->module)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-400 mb-1">Action</label>
            <select name="action" class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                <option value="">All Actions</option>
                <?php foreach($actions as $a): ?>
                    <option value="<?= esc($a->action) ?>" <?= ($filters['action'] ?? '') === $a->action ? 'selected' : '' ?>><?= ucfirst(esc($a->action)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-400 mb-1">From Date</label>
            <input type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"
                   class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-400 mb-1">To Date</label>
            <input type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"
                   class="w-full bg-zinc-900 border border-zinc-700 text-sm text-zinc-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
        </div>
    </div>
    <div class="flex items-center gap-2 mt-3">
        <button type="submit" class="bg-zinc-700 hover:bg-zinc-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-filter mr-1"></i> Filter
        </button>
        <a href="<?= base_url('admin/audit-logs') ?>" class="bg-zinc-900 border border-zinc-700 hover:bg-zinc-800 text-zinc-400 text-sm px-4 py-2 rounded-lg transition-colors">Reset</a>
    </div>
</form>

<!-- Timeline / Table -->
<div class="bg-card border border-zinc-800 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-zinc-900/70 border-b border-zinc-800">
                <tr>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400 w-14"></th>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400">Activity</th>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400">User</th>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400">Module</th>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400">IP Address</th>
                    <th class="text-left px-5 py-3.5 font-medium text-zinc-400">Timestamp</th>
                    <th class="text-right px-5 py-3.5 font-medium text-zinc-400 w-16"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="7" class="text-center py-16 text-zinc-500">
                        <i class="fa-solid fa-clock-rotate-left text-4xl mb-3 block opacity-30"></i>
                        No audit logs found.
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($logs as $log): ?>
                <tr class="hover:bg-zinc-900/40 transition-colors">
                    <td class="px-5 py-3.5 text-center">
                        <div class="w-8 h-8 rounded-full bg-zinc-800 flex items-center justify-center">
                            <i class="fa-solid <?= $actionIcons[$log->action] ?? 'fa-circle-info text-zinc-500' ?> text-xs"></i>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-white text-sm font-medium"><?= esc($log->description) ?></p>
                        <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full border <?= $actionColors[$log->action] ?? 'bg-zinc-800 text-zinc-500 border-zinc-700' ?>">
                            <?= esc($log->action) ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-zinc-300 font-medium"><?= esc($log->user_name) ?></p>
                        <p class="text-[11px] text-zinc-500">ID: <?= $log->user_id ?></p>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="bg-zinc-800 text-zinc-300 text-xs font-medium px-2.5 py-1 rounded-lg border border-zinc-700"><?= ucfirst(esc($log->module)) ?></span>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-zinc-400 font-mono text-xs"><?= esc($log->ip_address) ?></p>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-zinc-300 text-xs"><?= date('d M Y', strtotime($log->created_at)) ?></p>
                        <p class="text-zinc-500 text-[11px]"><?= date('H:i:s', strtotime($log->created_at)) ?></p>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <?php if ($log->old_data || $log->new_data): ?>
                        <button onclick="showLogDetail(<?= $log->id ?>)" class="p-1.5 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-white transition-colors" title="View Changes">
                            <i class="fa-solid fa-code-compare text-xs"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (isset($pager)): ?>
    <div class="mt-4">
        <?= $pager->links('default', 'pagination') ?>
    </div>
<?php endif; ?>

<!-- Detail Modal -->
<div id="logDetailModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="$('#logDetailModal').addClass('hidden')"></div>
    <div class="relative max-w-2xl mx-auto mt-20">
        <div class="bg-card border border-zinc-800 rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-800 bg-zinc-900/70">
                <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-code-compare mr-2 text-primary"></i> Data Changes</h3>
                <button onclick="$('#logDetailModal').addClass('hidden')" class="w-8 h-8 rounded-full bg-zinc-800 hover:bg-zinc-700 text-zinc-400 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-6 max-h-[60vh] overflow-y-auto space-y-4" id="log-detail-body">
                <p class="text-zinc-500 text-center">Loading...</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function showLogDetail(id) {
        $('#log-detail-body').html('<p class="text-zinc-500 text-center py-8"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Loading...</p>');
        $('#logDetailModal').removeClass('hidden');

        $.ajax({
            url: '<?= base_url('admin/audit-logs/') ?>' + id,
            type: 'GET',
            success: function(res) {
                if (res.success) {
                    let html = '';
                    
                    if (res.data.old_data) {
                        html += '<div>';
                        html += '<h4 class="text-sm font-bold text-red-400 mb-2"><i class="fa-solid fa-minus-circle mr-1"></i> Old Data</h4>';
                        html += '<pre class="bg-zinc-900 border border-zinc-800 rounded-lg p-4 text-xs text-zinc-300 overflow-x-auto whitespace-pre-wrap font-mono">' + formatJson(res.data.old_data) + '</pre>';
                        html += '</div>';
                    }
                    
                    if (res.data.new_data) {
                        html += '<div>';
                        html += '<h4 class="text-sm font-bold text-green-400 mb-2"><i class="fa-solid fa-plus-circle mr-1"></i> New Data</h4>';
                        html += '<pre class="bg-zinc-900 border border-zinc-800 rounded-lg p-4 text-xs text-zinc-300 overflow-x-auto whitespace-pre-wrap font-mono">' + formatJson(res.data.new_data) + '</pre>';
                        html += '</div>';
                    }

                    if (!res.data.old_data && !res.data.new_data) {
                        html = '<p class="text-zinc-500 text-center py-4">No change data recorded.</p>';
                    }

                    $('#log-detail-body').html(html);
                } else {
                    $('#log-detail-body').html('<p class="text-red-400 text-center py-4">' + res.message + '</p>');
                }
            }
        });
    }

    function formatJson(str) {
        try {
            return JSON.stringify(JSON.parse(str), null, 2);
        } catch(e) {
            return str;
        }
    }
</script>
<?= $this->endSection() ?>
