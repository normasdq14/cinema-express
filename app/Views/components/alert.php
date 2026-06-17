<?php if (session()->getFlashdata('success')) : ?>
    <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-6 flex items-start">
        <i class="fa-solid fa-check-circle mt-0.5 mr-3"></i>
        <div>
            <h4 class="font-medium text-green-300">Success!</h4>
            <p class="text-sm opacity-90"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-6 flex items-start">
        <i class="fa-solid fa-triangle-exclamation mt-0.5 mr-3"></i>
        <div>
            <h4 class="font-medium text-red-300">Error!</h4>
            <p class="text-sm opacity-90"><?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if (session('errors')) : ?>
    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-6 flex items-start">
        <i class="fa-solid fa-circle-xmark mt-0.5 mr-3"></i>
        <div>
            <h4 class="font-medium text-red-300">Validation Errors</h4>
            <ul class="list-disc list-inside text-sm mt-1 space-y-1">
            <?php foreach (session('errors') as $error) : ?>
                <li class="opacity-90"><?= esc($error) ?></li>
            <?php endforeach ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
