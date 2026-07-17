<div class="bg-card border border-zinc-700/50 rounded-xl p-6">
    <div class="flex items-center gap-3 mb-6">
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Analytics') ?></h3>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Revenue -->
        <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/30">
            <p class="text-sm text-zinc-600 mb-1">Total Revenue</p>
            <p class="text-2xl font-bold text-white"><?= format_rupiah($stats['total_revenue'] ?? 0) ?></p>
        </div>
        
        <!-- Tickets -->
        <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/30">
            <p class="text-sm text-zinc-600 mb-1">Tickets Sold</p>
            <p class="text-2xl font-bold text-white"><?= number_format($stats['total_tickets'] ?? 0) ?></p>
        </div>
        
        <!-- Bookings -->
        <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/30">
            <p class="text-sm text-zinc-600 mb-1">Total Bookings</p>
            <p class="text-2xl font-bold text-white"><?= number_format($stats['total_bookings'] ?? 0) ?></p>
        </div>

        <!-- Users -->
        <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/30">
            <p class="text-sm text-zinc-600 mb-1">Active Users</p>
            <p class="text-2xl font-bold text-white"><?= number_format($stats['total_users'] ?? 0) ?></p>
        </div>
    </div>
</div>
