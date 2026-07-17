<div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6 h-[400px] flex flex-col">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center">
            <i class="<?= esc($widget->icon ?? 'fa-solid fa-table') ?> text-xl"></i>
        </div>
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Revenue Trend Table') ?></h3>
    </div>
    
    <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
        <?php if (empty($chartData['data']) || array_sum($chartData['data']) == 0): ?>
            <div class="flex flex-col items-center justify-center h-full text-zinc-600 text-center">
                <i class="fa-solid fa-table text-3xl mb-3 text-zinc-700"></i>
                <p>No revenue data available for the selected period.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-800/50">
                            <th class="py-3 px-4 text-sm font-medium text-zinc-600">Date</th>
                            <th class="py-3 px-4 text-sm font-medium text-zinc-600 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/50">
                        <?php 
                        // Show newest date first
                        $labels = array_reverse($chartData['labels'] ?? []);
                        $data = array_reverse($chartData['data'] ?? []);
                        
                        foreach ($labels as $index => $label): 
                            $revenue = $data[$index] ?? 0;
                        ?>
                        <tr class="hover:bg-card/50 transition-colors">
                            <td class="py-3 px-4 text-sm text-zinc-500"><?= esc($label) ?></td>
                            <td class="py-3 px-4 text-sm text-zinc-100 font-medium text-right"><?= format_rupiah($revenue) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
