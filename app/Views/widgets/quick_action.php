<div class="bg-card border border-zinc-700/50 rounded-xl p-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-lg bg-blue-500/20 text-blue-500 flex items-center justify-center">
            <i class="<?= esc($widget->icon ?? 'ri-flashlight-line') ?> text-xl"></i>
        </div>
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Quick Actions') ?></h3>
    </div>
    
    <div class="space-y-3">
        <?php if ($state === \App\Services\DashboardStateService::STATE_APPROVED): ?>
            <a href="<?= base_url('admin/studios/create') ?>" class="flex items-center justify-between p-3 rounded-lg bg-card/50 border border-zinc-700/50 hover:border-primary hover:bg-primary/5 transition-colors group">
                <div class="flex items-center gap-3">
                    <i class="ri-tv-line text-zinc-600 group-hover:text-primary transition-colors"></i>
                    <span class="text-zinc-400 group-hover:text-white transition-colors">Setup First Studio</span>
                </div>
                <i class="ri-arrow-right-line text-zinc-600 group-hover:text-primary transition-colors"></i>
            </a>
        <?php endif; ?>
        
        <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-card/50 border border-zinc-700/50 hover:border-primary hover:bg-primary/5 transition-colors group">
            <div class="flex items-center gap-3">
                <i class="ri-user-add-line text-zinc-600 group-hover:text-primary transition-colors"></i>
                <span class="text-zinc-400 group-hover:text-white transition-colors">Invite Staff</span>
            </div>
            <i class="ri-arrow-right-line text-zinc-600 group-hover:text-primary transition-colors"></i>
        </a>
        
        <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-card/50 border border-zinc-700/50 hover:border-primary hover:bg-primary/5 transition-colors group">
            <div class="flex items-center gap-3">
                <i class="ri-settings-3-line text-zinc-600 group-hover:text-primary transition-colors"></i>
                <span class="text-zinc-400 group-hover:text-white transition-colors">Workspace Settings</span>
            </div>
            <i class="ri-arrow-right-line text-zinc-600 group-hover:text-primary transition-colors"></i>
        </a>
    </div>
</div>
