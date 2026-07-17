<?php
$pager->setSurroundCount(2);
?>

<nav aria-label="Page navigation" class="mt-4 flex justify-center">
    <ul class="inline-flex items-center -space-x-px">
        <?php if ($pager->hasPrevious()) : ?>
            <li>
                <a href="<?= $pager->getFirst() ?>" aria-label="First" class="block px-3 py-2 ml-0 leading-tight text-zinc-500 bg-card border border-zinc-700 rounded-l-lg hover:bg-zinc-700 hover:text-white transition-colors">
                    <span aria-hidden="true">&laquo;&laquo;</span>
                </a>
            </li>
            <li>
                <a href="<?= $pager->getPrevious() ?>" aria-label="Previous" class="block px-3 py-2 leading-tight text-zinc-500 bg-card border border-zinc-700 hover:bg-zinc-700 hover:text-white transition-colors">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li>
                <a href="<?= $link['uri'] ?>" class="block px-3 py-2 leading-tight border border-zinc-700 <?= $link['active'] ? 'text-white bg-primary border-primary hover:bg-red-700' : 'text-zinc-500 bg-card hover:bg-zinc-700 hover:text-white' ?> transition-colors">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li>
                <a href="<?= $pager->getNext() ?>" aria-label="Next" class="block px-3 py-2 leading-tight text-zinc-500 bg-card border border-zinc-700 hover:bg-zinc-700 hover:text-white transition-colors">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
            <li>
                <a href="<?= $pager->getLast() ?>" aria-label="Last" class="block px-3 py-2 leading-tight text-zinc-500 bg-card border border-zinc-700 rounded-r-lg hover:bg-zinc-700 hover:text-white transition-colors">
                    <span aria-hidden="true">&raquo;&raquo;</span>
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>
