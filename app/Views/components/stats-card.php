<?php
/**
 * @var string $title
 * @var string $value
 * @var string $icon  (FontAwesome classes)
 * @var string $color (Tailwind color name e.g., 'blue', 'green', 'red', 'primary')
 * @var string $trend_value (e.g. '+5%')
 * @var bool   $trend_up
 */

$color = $color ?? 'primary';
$bgClass = $color === 'primary' ? 'bg-primary/10 text-primary' : "bg-{$color}-500/10 text-{$color}-500";
?>

<div class="bg-card border border-zinc-800 rounded-xl p-6 shadow-sm hover:shadow-md hover:border-zinc-700 transition-all">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-zinc-500 text-sm font-medium mb-1"><?= esc($title) ?></p>
            <h3 class="text-3xl font-bold text-white"><?= esc($value) ?></h3>
        </div>
        <div class="w-12 h-12 rounded-lg <?= $bgClass ?> flex items-center justify-center">
            <i class="<?= $icon ?> text-xl"></i>
        </div>
    </div>
    
    <?php if (isset($trend_value)): ?>
    <div class="mt-4 flex items-center text-sm">
        <?php if ($trend_up): ?>
            <span class="text-green-500 font-medium flex items-center">
                <i class="fa-solid fa-arrow-trend-up mr-1 text-xs"></i> <?= esc($trend_value) ?>
            </span>
        <?php else: ?>
            <span class="text-red-500 font-medium flex items-center">
                <i class="fa-solid fa-arrow-trend-down mr-1 text-xs"></i> <?= esc($trend_value) ?>
            </span>
        <?php endif; ?>
        <span class="text-zinc-600 ml-2">vs last month</span>
    </div>
    <?php endif; ?>
</div>
