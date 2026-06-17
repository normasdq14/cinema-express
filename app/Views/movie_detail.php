<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($movie->title) ?> - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#E50914', dark: '#141414', darker: '#0a0a0a' }
                }
            }
        }
    </script>
</head>
<body class="bg-darker text-gray-200 font-sans antialiased">
    <!-- Navbar -->
    <nav class="border-b border-zinc-800 bg-black/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-2 hover:opacity-80 transition">
                    <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center shadow-[0_0_10px_rgba(229,9,20,0.5)]">CX</span>
                    <span class="text-xl font-bold tracking-tight text-white">CINEMA<span class="text-primary">EXPRESS</span></span>
                </a>
                <div class="flex items-center gap-4">
                    <?php if(session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url(hasRole('customer') ? 'profile' : 'admin/dashboard') ?>" class="text-zinc-300 hover:text-white transition">Dashboard</a>
                        <a href="<?= base_url('logout') ?>" class="bg-zinc-800 hover:bg-zinc-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Logout</a>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="text-zinc-300 hover:text-white transition">Sign In</a>
                        <a href="<?= base_url('register') ?>" class="bg-primary hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-[0_0_15px_rgba(229,9,20,0.4)] transition">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Movie Header -->
        <div class="flex flex-col md:flex-row gap-10 mb-16">
            <div class="w-full md:w-1/3 lg:w-1/4 flex-shrink-0">
                <div class="rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-800 shadow-2xl aspect-[2/3] relative">
                    <?php if($movie->poster_url): ?>
                        <img src="<?= base_url('uploads/posters/' . $movie->poster_url) ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="flex items-center justify-center h-full text-zinc-600">No Poster</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="flex-grow pt-4">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?= ucfirst(str_replace('_', ' ', $movie->status)) ?></span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4"><?= esc($movie->title) ?></h1>
                
                <div class="flex flex-wrap items-center text-zinc-400 gap-6 mb-8 text-sm md:text-base">
                    <span class="flex items-center"><i class="fa-regular fa-clock mr-2"></i> <?= esc($movie->duration) ?> Minutes</span>
                    <span class="flex items-center"><i class="fa-solid fa-calendar mr-2"></i> Release: <?= date('d M Y', strtotime($movie->created_at)) ?></span>
                </div>

                <div class="mb-8">
                    <h3 class="text-xl font-bold text-white mb-3">Synopsis</h3>
                    <p class="text-zinc-400 leading-relaxed text-lg max-w-3xl">
                        <?= nl2br(esc($movie->description)) ?: 'No description available for this movie.' ?>
                    </p>
                </div>
                
                <?php if($movie->trailer_url): ?>
                <a href="<?= esc($movie->trailer_url) ?>" target="_blank" class="inline-flex items-center justify-center px-6 py-3 text-sm font-medium text-white bg-zinc-800 rounded-lg hover:bg-zinc-700 transition border border-zinc-700">
                    <i class="fa-brands fa-youtube text-red-500 mr-2 text-lg"></i> Watch Trailer
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Schedules Section -->
        <div>
            <div class="flex items-end justify-between mb-8 border-b border-zinc-800 pb-4">
                <div>
                    <h2 class="text-3xl font-bold text-white">Schedules for Today</h2>
                    <p class="text-zinc-400 mt-1"><?= date('l, d F Y') ?></p>
                </div>
            </div>

            <?php if(empty($cinemas)): ?>
                <div class="py-16 text-center border border-zinc-800 rounded-2xl bg-zinc-900/50">
                    <i class="fa-solid fa-calendar-xmark text-4xl text-zinc-600 mb-4"></i>
                    <h3 class="text-xl font-medium text-white mb-2">No Schedules Available</h3>
                    <p class="text-zinc-400">There are no shows scheduled for this movie today.</p>
                </div>
            <?php else: ?>
                <div class="space-y-8">
                    <?php foreach($cinemas as $cinemaName => $cinemaSchedules): ?>
                        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-zinc-800">
                                <i class="fa-solid fa-building text-primary text-xl"></i>
                                <h3 class="text-xl font-bold text-white"><?= esc($cinemaName) ?></h3>
                            </div>
                            
                            <div class="flex flex-wrap gap-4">
                                <?php foreach($cinemaSchedules as $sch): ?>
                                    <div class="bg-zinc-950 border border-zinc-800 rounded-xl p-4 min-w-[140px] hover:border-primary transition group">
                                        <div class="text-center mb-3">
                                            <div class="text-lg font-bold text-white group-hover:text-primary transition"><?= date('H:i', strtotime($sch->start_time)) ?></div>
                                            <div class="text-xs text-zinc-500"><?= esc($sch->studio_type) ?></div>
                                        </div>
                                        
                                        <?php if(session()->get('isLoggedIn')): ?>
                                            <a href="<?= base_url('customer/booking/seat-selection/' . $sch->id) ?>" class="block w-full py-2 bg-primary/10 text-primary text-center rounded text-sm font-medium hover:bg-primary hover:text-white transition">
                                                Buy Ticket
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= base_url('login') ?>" class="block w-full py-2 bg-zinc-800 text-zinc-300 text-center rounded text-sm font-medium hover:bg-zinc-700 transition">
                                                Login to Buy
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 bg-black py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-zinc-500 text-sm">© <?= date('Y') ?> Cinema Express. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
