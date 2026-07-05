<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Jadwal Minggu Ini<?= $this->endSection() ?>

<?= $this->section('head') ?>
<meta name="description" content="Lihat jadwal penayangan film di Cinema Express untuk 7 hari ke depan. Pilih jadwal favorit Anda dan pesan tiket sekarang.">
<meta property="og:title" content="Jadwal Film Minggu Ini — Cinema Express">
<meta property="og:description" content="Jadwal lengkap penayangan film di Cinema Express untuk 7 hari ke depan.">
<meta property="og:type" content="website">
<?= $this->endSection() ?>

<?= $this->section('full_width_content') ?>
<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .day-section { animation: fadeUp 0.45s ease-out both; }
    .day-section:nth-child(1) { animation-delay: 0.05s; }
    .day-section:nth-child(2) { animation-delay: 0.12s; }
    .day-section:nth-child(3) { animation-delay: 0.19s; }
    .day-section:nth-child(4) { animation-delay: 0.26s; }
    .day-section:nth-child(5) { animation-delay: 0.33s; }
    .day-section:nth-child(6) { animation-delay: 0.40s; }
    .day-section:nth-child(7) { animation-delay: 0.47s; }

    .schedule-row { transition: background 0.18s, box-shadow 0.18s; }
    .schedule-row:hover { background: rgba(212,175,55,0.06); box-shadow: inset 3px 0 0 #d4af37; }

    .time-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        background: rgba(212,175,55,0.1);
        color: #d4af37;
        border: 1px solid rgba(212,175,55,0.2);
        white-space: nowrap;
    }
    .day-header {
        position: sticky;
        top: 64px;
        z-index: 10;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }
</style>

<!-- Page Hero -->
<div class="relative bg-black border-b border-zinc-800 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-5">
                    <i class="fa-solid fa-calendar-week"></i>
                    Jadwal Mingguan
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight mb-2">
                    Film Pekan Ini
                </h1>
                <p class="text-zinc-600">
                    <?= date('d M Y') ?> &mdash; <?= date('d M Y', strtotime('+6 days')) ?>
                </p>
            </div>
            <div class="flex items-center gap-4 flex-wrap">
                <?php
                    $totalSchedules = 0;
                    $totalMovies = [];
                    foreach ($weeklyData as $daySchedules) {
                        $totalSchedules += count($daySchedules);
                        foreach ($daySchedules as $s) $totalMovies[$s->movie_title] = true;
                    }
                    $totalMovies = count($totalMovies);
                ?>
                <div class="text-center bg-card border border-zinc-800 rounded-xl px-5 py-3">
                    <div class="text-2xl font-black text-white"><?= count($weeklyData) ?></div>
                    <div class="text-[10px] text-zinc-600 uppercase tracking-widest">Hari</div>
                </div>
                <div class="text-center bg-card border border-zinc-800 rounded-xl px-5 py-3">
                    <div class="text-2xl font-black text-primary"><?= $totalMovies ?></div>
                    <div class="text-[10px] text-zinc-600 uppercase tracking-widest">Film</div>
                </div>
                <div class="text-center bg-card border border-zinc-800 rounded-xl px-5 py-3">
                    <div class="text-2xl font-black text-white"><?= $totalSchedules ?></div>
                    <div class="text-[10px] text-zinc-600 uppercase tracking-widest">Jadwal</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <?php if (empty($weeklyData)): ?>
    <div class="py-24 text-center rounded-3xl border border-zinc-800 bg-card/30">
        <div class="w-20 h-20 rounded-full bg-card flex items-center justify-center mx-auto mb-5">
            <i class="fa-solid fa-calendar-xmark text-3xl text-zinc-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-white mb-2">Tidak Ada Jadwal Minggu Ini</h3>
        <p class="text-zinc-600 max-w-sm mx-auto">Belum ada jadwal penayangan untuk 7 hari ke depan. Silakan cek kembali nanti.</p>
        <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-primary text-white font-bold rounded-xl hover:opacity-90 transition">
            <i class="fa-solid fa-house"></i> Kembali ke Beranda
        </a>
    </div>
    <?php else: ?>

    <div class="space-y-10">
        <?php foreach ($weeklyData as $date => $daySchedules): ?>
        <?php
            $isToday    = ($date === date('Y-m-d'));
            $isTomorrow = ($date === date('Y-m-d', strtotime('+1 day')));
            $dayLabel   = $isToday ? 'Hari Ini' : ($isTomorrow ? 'Besok' : '');
            $dayName    = date('l', strtotime($date));
            $dayNameId  = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu',
                           'Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'][$dayName] ?? $dayName;
            $dateFormatted = date('d F Y', strtotime($date));

            // Group this day's schedules by movie
            $movieGroups = [];
            foreach ($daySchedules as $sch) {
                $movieGroups[$sch->movie_title][] = $sch;
            }
        ?>
        <div class="day-section">
            <!-- Day Header -->
            <div class="day-header bg-black/80 border border-zinc-800 rounded-2xl px-5 py-3 mb-4 flex items-center gap-4">
                <div class="flex-shrink-0 text-center w-14 bg-primary/10 border border-primary/20 rounded-xl py-2">
                    <div class="text-xl font-black text-primary leading-none"><?= date('d', strtotime($date)) ?></div>
                    <div class="text-[9px] text-primary/70 font-bold uppercase tracking-wider"><?= date('M', strtotime($date)) ?></div>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-black text-white"><?= $dayNameId ?>, <?= $dateFormatted ?></span>
                        <?php if ($dayLabel): ?>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full
                            <?= $isToday ? 'bg-primary text-black' : 'bg-card text-zinc-500' ?>">
                            <?= $dayLabel ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-zinc-600 text-xs mt-0.5"><?= count($daySchedules) ?> jadwal &bull; <?= count($movieGroups) ?> film</p>
                </div>
            </div>

            <!-- Movie rows for this day -->
            <div class="bg-card border border-zinc-800 rounded-2xl overflow-hidden">
                <?php $firstMovie = true; foreach ($movieGroups as $movieTitle => $schGroup): ?>
                <?php
                    $firstSch   = $schGroup[0];
                    $posterUrl  = $firstSch->poster_url
                        ? (filter_var($firstSch->poster_url, FILTER_VALIDATE_URL)
                            ? esc($firstSch->poster_url)
                            : base_url('uploads/posters/' . $firstSch->poster_url))
                        : null;
                ?>
                <div class="schedule-row <?= !$firstMovie ? 'border-t border-zinc-800' : '' ?> flex flex-col sm:flex-row items-start sm:items-center gap-4 px-5 py-4">

                    <!-- Poster thumbnail -->
                    <div class="flex-shrink-0 w-12 h-16 rounded-lg overflow-hidden bg-card hidden sm:block">
                        <?php if ($posterUrl): ?>
                            <img src="<?= $posterUrl ?>" alt="<?= esc($movieTitle) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="flex items-center justify-center h-full text-zinc-600 text-xs"><i class="fa-solid fa-film"></i></div>
                        <?php endif; ?>
                    </div>

                    <!-- Movie info -->
                    <div class="flex-grow min-w-0">
                        <a href="<?= base_url('movie/' . $firstSch->movie_id . '?date=' . $date) ?>"
                           class="font-bold text-white hover:text-primary transition-colors truncate block text-base leading-tight mb-1">
                            <?= esc($movieTitle) ?>
                        </a>
                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-zinc-600">
                            <span class="flex items-center gap-1">
                                <i class="fa-solid fa-building text-zinc-600 text-[10px]"></i>
                                <?= esc($firstSch->cinema_name) ?>
                            </span>
                            <?php if (!empty($firstSch->rating)): ?>
                            <span class="flex items-center gap-1 text-yellow-500">
                                <i class="fa-solid fa-star text-[10px]"></i>
                                <?= esc($firstSch->rating) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Time slots -->
                    <div class="flex flex-wrap gap-2 flex-shrink-0">
                        <?php foreach ($schGroup as $sch):
                            $isPast = ($isToday && date('H:i:s') > $sch->start_time);
                            $bookUrl = session()->get('isLoggedIn')
                                ? base_url('customer/booking/seat-selection/' . $sch->id)
                                : base_url('login');
                        ?>
                        <?php if ($isPast): ?>
                            <span class="time-badge opacity-40 cursor-not-allowed"
                                  style="background:rgba(63,63,70,0.4);color:#71717a;border-color:rgba(63,63,70,0.4);"
                                  title="Jadwal ini sudah lewat">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                <?= date('H:i', strtotime($sch->start_time)) ?>
                            </span>
                        <?php else: ?>
                            <a href="<?= $bookUrl ?>" class="time-badge hover:bg-primary hover:text-black hover:border-primary transition-all duration-200"
                               title="<?= esc($sch->studio_name) ?> — Rp <?= number_format($sch->price, 0, ',', '.') ?>">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                <?= date('H:i', strtotime($sch->start_time)) ?>
                            </a>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- View detail CTA -->
                    <a href="<?= base_url('movie/' . $firstSch->movie_id . '?date=' . $date) ?>"
                       class="flex-shrink-0 hidden sm:flex items-center justify-center w-9 h-9 rounded-xl bg-card text-zinc-600 hover:bg-primary hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
                <?php $firstMovie = false; endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<?= $this->endSection() ?>
