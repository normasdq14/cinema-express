<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$statusMap = [
    'now_playing' => ['label' => 'Now Playing', 'class' => 'bg-green-500/10 text-green-400 border-green-500/20'],
    'coming_soon' => ['label' => 'Coming Soon', 'class' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20'],
    'archived'    => ['label' => 'Archived',    'class' => 'bg-zinc-500/10 text-zinc-500 border-zinc-500/20'],
];
$s = $statusMap[$movie->status] ?? ['label' => $movie->status, 'class' => 'bg-zinc-700 text-zinc-400 border-zinc-600'];
?>


<?= $this->include('components/alert') ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Poster -->
    <div class="bg-card border border-zinc-800 rounded-xl overflow-hidden">
        <?php 
            $posterSrc = '';
            if ($movie->poster_url) {
                if (filter_var($movie->poster_url, FILTER_VALIDATE_URL)) {
                    $posterSrc = $movie->poster_url;
                } else {
                    $posterSrc = base_url('uploads/posters/' . $movie->poster_url);
                }
            }
        ?>
        <?php if ($posterSrc): ?>
            <img src="<?= esc($posterSrc) ?>" alt="<?= esc($movie->title) ?>" class="w-full object-cover">
        <?php else: ?>
            <div class="aspect-[2/3] bg-card flex items-center justify-center text-zinc-700">
                <i class="fa-solid fa-film text-6xl"></i>
            </div>
        <?php endif; ?>
        <div class="p-4 text-center">
            <span class="text-xs font-medium px-3 py-1 rounded-full border <?= $s['class'] ?>">
                <?= $s['label'] ?>
            </span>
        </div>
    </div>

    <!-- Detail Panel -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h2 class="text-2xl font-bold text-white mb-1"><?= esc($movie->title) ?></h2>
            <div class="flex flex-wrap gap-3 mb-5 text-sm text-zinc-500">
                <span><i class="fa-solid fa-clock mr-1 text-zinc-600"></i><?= $movie->duration ?> min</span>
                <?php if ($movie->rating): ?>
                <span><i class="fa-solid fa-star mr-1 text-zinc-600"></i><?= esc($movie->rating) ?></span>
                <?php endif; ?>
            </div>

            <!-- Genres -->
            <div class="flex flex-wrap gap-2 mb-5">
                <?php foreach ($movie->genres as $g): ?>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    <?= esc($g->name) ?>
                </span>
                <?php endforeach; ?>
                <?php if (empty($movie->genres)): ?>
                <span class="text-xs text-zinc-600">No genres assigned</span>
                <?php endif; ?>
            </div>

            <!-- Synopsis -->
            <div class="border-t border-zinc-800 pt-5">
                <h3 class="text-sm font-semibold text-zinc-400 mb-2">Synopsis</h3>
                <p class="text-zinc-500 text-sm leading-relaxed"><?= nl2br(esc($movie->description ?? 'No description provided.')) ?></p>
            </div>
        </div>

        <!-- Trailer -->
        <?php if ($movie->trailer_url): ?>
        <?php
            $embedUrl = $movie->trailer_url;
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $movie->trailer_url, $matches)) {
                if (isset($matches[1]) && strlen($matches[1]) == 11) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0&modestbranding=1';
                }
            }
        ?>
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4">Official Trailer</h3>
            <div class="aspect-video rounded-lg overflow-hidden bg-card">
                <iframe src="<?= esc($embedUrl) ?>" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen class="w-full h-full"></iframe>
            </div>
        </div>
        <?php endif; ?>

        <!-- Meta info -->
        <div class="bg-card border border-zinc-800 rounded-xl p-6">
            <h3 class="text-base font-semibold text-white mb-4 pb-3 border-b border-zinc-800">Record Info</h3>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-zinc-600 mb-1">Created</dt>
                    <dd class="text-white"><?= date('d M Y, H:i', strtotime($movie->created_at)) ?></dd>
                </div>
                <div>
                    <dt class="text-zinc-600 mb-1">Last Updated</dt>
                    <dd class="text-white"><?= date('d M Y, H:i', strtotime($movie->updated_at)) ?></dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
