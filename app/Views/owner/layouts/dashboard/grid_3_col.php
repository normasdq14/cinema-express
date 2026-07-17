<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Header / Top full width -->
    <?php if (isset($slots['header'])): ?>
    <div class="col-span-1 md:col-span-3">
        <?= $slots['header'] ?>
    </div>
    <?php endif; ?>

    <!-- Main Content Area (2 columns wide on desktop) -->
    <div class="col-span-1 md:col-span-2 space-y-6">
        <?= $slots['main'] ?? '' ?>
    </div>

    <!-- Sidebar Area (1 column wide on desktop) -->
    <div class="col-span-1 space-y-6">
        <?= $slots['sidebar'] ?? '' ?>
    </div>
    
    <!-- Footer / Bottom full width -->
    <?php if (isset($slots['footer'])): ?>
    <div class="col-span-1 md:col-span-3">
        <?= $slots['footer'] ?>
    </div>
    <?php endif; ?>
</div>
