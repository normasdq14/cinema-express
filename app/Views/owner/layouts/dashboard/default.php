<div class="space-y-6">
    <?php foreach ($slots as $slotName => $html): ?>
        <div class="widget-slot widget-slot-<?= esc($slotName) ?>">
            <?= $html ?>
        </div>
    <?php endforeach; ?>
</div>
