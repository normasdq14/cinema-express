<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 h-[400px] flex flex-col">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-lg bg-yellow-500/10 text-yellow-500 flex items-center justify-center">
            <i class="<?= esc($widget->icon ?? 'fa-solid fa-trophy') ?> text-xl"></i>
        </div>
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Top 5 Performing Movies') ?></h3>
    </div>
    
    <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
        <?php if (empty($topMovies)): ?>
            <div class="flex flex-col items-center justify-center h-full text-zinc-600 text-center">
                <i class="fa-solid fa-film text-3xl mb-3 text-zinc-700"></i>
                <p>No sales data yet to determine top movies.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($topMovies as $index => $movie): ?>
                    <div class="flex items-center gap-4 bg-card/50 p-3 rounded-lg border border-zinc-800/50 hover:border-zinc-700 transition-colors">
                        <!-- Rank -->
                        <div class="w-6 h-6 shrink-0 flex items-center justify-center rounded-full <?= $index === 0 ? 'bg-yellow-500/20 text-yellow-500' : ($index === 1 ? 'bg-zinc-300/20 text-zinc-500' : ($index === 2 ? 'bg-amber-600/20 text-amber-600' : 'bg-card text-zinc-600')) ?> font-bold text-xs">
                            <?= $index + 1 ?>
                        </div>
                        
                        <!-- Poster -->
                        <div class="w-12 h-16 shrink-0 rounded overflow-hidden bg-card">
                            <?php if ($movie->poster): ?>
                                <img src="<?= filter_var($movie->poster, FILTER_VALIDATE_URL) ? esc($movie->poster) : base_url('uploads/posters/' . esc($movie->poster)) ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-zinc-600">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-white truncate mb-1" title="<?= esc($movie->title) ?>"><?= esc($movie->title) ?></h4>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="text-zinc-600"><i class="fa-solid fa-ticket text-zinc-600 mr-1"></i> <?= number_format($movie->tickets_sold) ?> tickets</span>
                                <span class="text-primary font-medium"><?= format_rupiah($movie->revenue) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
