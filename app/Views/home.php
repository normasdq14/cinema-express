<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - Book Your Tickets Now!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center shadow-[0_0_10px_rgba(229,9,20,0.5)]">CX</span>
                    <span class="text-xl font-bold tracking-tight text-white">CINEMA<span class="text-primary">EXPRESS</span></span>
                </div>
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

    <!-- Hero Section -->
    <div class="relative bg-black overflow-hidden border-b border-zinc-800">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-transparent z-10"></div>
        <!-- Abstract Background -->
        <div class="absolute inset-0 opacity-30 flex items-center justify-end">
            <div class="w-96 h-96 bg-primary rounded-full filter blur-[100px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 pt-24 pb-32">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight">Experience <br>Movies Like <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-red-400">Never Before.</span></h1>
            <p class="text-xl text-zinc-400 max-w-xl mb-10">Book your tickets instantly, skip the queue, and enjoy the show. Cinema Express brings the magic of the big screen to your fingertips.</p>
            <a href="#movies" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-primary rounded-full hover:bg-red-700 transition shadow-[0_0_20px_rgba(229,9,20,0.5)]">
                Browse Movies
            </a>
        </div>
    </div>

    <!-- Movies Section -->
    <div id="movies" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-white">Now Playing</h2>
                <p class="text-zinc-400 mt-2">Catch the latest blockbusters in our theaters</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php if(empty($movies)): ?>
                <div class="col-span-full py-12 text-center border border-zinc-800 rounded-2xl bg-zinc-900/50">
                    <p class="text-zinc-400">No movies currently available.</p>
                </div>
            <?php else: ?>
                <?php foreach($movies as $movie): ?>
                    <div class="group relative rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-800 transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(229,9,20,0.2)]">
                        <!-- Poster -->
                        <div class="aspect-[2/3] w-full bg-zinc-800 relative">
                            <?php if($movie->poster_url): ?>
                                <img src="<?= base_url('uploads/posters/' . $movie->poster_url) ?>" alt="<?= esc($movie->title) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="flex items-center justify-center h-full text-zinc-600">No Poster</div>
                            <?php endif; ?>
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                                <a href="<?= base_url('movie/' . $movie->id) ?>" class="w-full py-2 bg-primary text-white text-center rounded-lg font-medium shadow-lg hover:bg-red-600 transition">Get Tickets</a>
                            </div>
                        </div>
                        
                        <!-- Details -->
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-white leading-tight truncate"><?= esc($movie->title) ?></h3>
                                <span class="bg-zinc-800 text-xs text-zinc-300 px-2 py-1 rounded border border-zinc-700"><?= ucfirst(str_replace('_', ' ', $movie->status)) ?></span>
                            </div>
                            <div class="flex items-center text-sm text-zinc-400">
                                <span><i class="fa-regular fa-clock mr-1"></i> <?= esc($movie->duration) ?> min</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 bg-black py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center gap-2 mb-6">
                <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center">CX</span>
                <span class="text-xl font-bold tracking-tight text-white">CINEMA<span class="text-primary">EXPRESS</span></span>
            </div>
            <p class="text-zinc-500 text-sm">© <?= date('Y') ?> Cinema Express. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
