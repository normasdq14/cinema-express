<div class="bg-card border border-zinc-700/50 rounded-xl p-8 text-center">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-primary/10 text-primary mb-6">
        <i class="<?= esc($widget->icon ?? 'ri-rocket-line') ?> text-4xl"></i>
    </div>
    
    <?php if ($state === \App\Services\DashboardStateService::STATE_APPROVED): ?>
        <h2 class="text-2xl font-bold text-white mb-4">Cinema Successfully Activated!</h2>
        <p class="text-zinc-600 mb-8 max-w-lg mx-auto">
            Welcome aboard! Your cinema is now active on our platform. 
            However, your workspace is still empty. Let's get things set up so you can start selling tickets.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left max-w-3xl mx-auto mb-8">
            <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/50">
                <i class="ri-tv-line text-primary text-xl mb-2 block"></i>
                <h4 class="text-white font-medium mb-1">1. Setup Studios</h4>
                <p class="text-xs text-zinc-600">Add your cinema halls and define seat layouts.</p>
            </div>
            <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/50 opacity-50">
                <i class="ri-movie-2-line text-zinc-600 text-xl mb-2 block"></i>
                <h4 class="text-zinc-500 font-medium mb-1">2. Add Movies</h4>
                <p class="text-xs text-zinc-600">Add currently showing movies to your catalog.</p>
            </div>
            <div class="p-4 bg-card/50 rounded-lg border border-zinc-700/50 opacity-50">
                <i class="ri-calendar-event-line text-zinc-600 text-xl mb-2 block"></i>
                <h4 class="text-zinc-500 font-medium mb-1">3. Create Schedules</h4>
                <p class="text-xs text-zinc-600">Map movies to studios and set showtimes.</p>
            </div>
        </div>
        
        <a href="<?= base_url('admin/studios/create') ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition-colors">
            <i class="ri-play-circle-line"></i> Start Setup Wizard
        </a>
    <?php else: ?>
        <h2 class="text-2xl font-bold text-white mb-4">No Data Available</h2>
        <p class="text-zinc-600">There is currently no data to display in this workspace.</p>
    <?php endif; ?>
</div>
