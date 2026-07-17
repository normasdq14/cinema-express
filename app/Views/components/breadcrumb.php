<?php if (isset($title)): ?>
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-white tracking-tight"><?= esc($title) ?></h1>
        <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
        <nav class="flex text-sm text-zinc-600 mt-1" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white transition-colors">
                        <i class="fa-solid fa-house mr-1"></i> Dashboard
                    </a>
                </li>
                <?php foreach($breadcrumbs as $label => $url): ?>
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-xs mx-1"></i>
                            <?php if ($url === '#'): ?>
                                <span class="text-zinc-400 ml-1 font-medium"><?= esc($label) ?></span>
                            <?php else: ?>
                                <a href="<?= $url ?>" class="hover:text-white ml-1 transition-colors"><?= esc($label) ?></a>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
        <?php endif; ?>
    </div>
    
    <!-- Optional Actions Block from view -->
    <?php if (isset($header_actions)): ?>
        <div class="flex gap-2">
            <?= $header_actions ?>
        </div>
    <?php elseif ($this->renderSection('header_actions')): ?>
        <div class="flex gap-2">
            <?= $this->renderSection('header_actions') ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
