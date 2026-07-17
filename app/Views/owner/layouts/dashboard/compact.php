<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Area -->
    <?php if (isset($slots['header'])): ?>
    <div>
        <?= $slots['header'] ?>
    </div>
    <?php endif; ?>

    <!-- Main Content Area -->
    <div class="space-y-6">
        <?= $slots['main'] ?? '' ?>
    </div>
</div>
