<nav class="bg-card/80 backdrop-blur-md border-b border-zinc-800 fixed w-full z-50 top-0 transition-all shadow-lg">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="<?= base_url() ?>" class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center shadow-[0_0_10px_rgba(229,9,20,0.5)]">CX</span>
                    <span class="text-xl font-bold tracking-tight text-white hidden sm:block">CINEMA<span class="text-primary">EXPRESS</span></span>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="<?= base_url('movies') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors"><i class="fa-solid fa-film mr-2"></i>Film</a>
                    <a href="<?= base_url('cinemas') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors"><i class="fa-solid fa-location-dot mr-2"></i>Bioskop</a>
                    <a href="<?= base_url('promotions') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors"><i class="fa-solid fa-tags mr-2"></i>Promosi</a>
                </div>
            </div>
            
            <!-- Right side -->
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <?php if (session('isLoggedIn')): ?>
                        
                        <?php
                            $unreadCount = 0;
                            $notifications = [];
                            if (session('isLoggedIn')) {
                                $notifModel = new \App\Models\NotificationModel();
                                $notifications = $notifModel->where('target_user_id', session('userId'))
                                                            ->orderBy('created_at', 'DESC')
                                                            ->limit(5)
                                                            ->findAll();
                                $unreadCount = $notifModel->where('target_user_id', session('userId'))->where('is_read', 0)->countAllResults();
                            }
                        ?>
                        <!-- Notification Bell -->
                        <div class="relative mr-4">
                            <button type="button" class="p-1 rounded-full text-zinc-500 hover:text-white relative focus:outline-none" id="notif-btn">
                                <span class="sr-only">View notifications</span>
                                <i class="fa-regular fa-bell text-lg"></i>
                                <?php if($unreadCount > 0): ?>
                                <span class="absolute top-0 right-0 block h-4 w-4 rounded-full bg-primary ring-2 ring-dark text-[10px] font-bold text-white text-center leading-4"><?= $unreadCount ?></span>
                                <?php endif; ?>
                            </button>

                            <!-- Notification Dropdown -->
                            <div class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg py-1 bg-card ring-1 ring-white ring-opacity-5 focus:outline-none hidden border border-zinc-700 z-50" id="notif-dropdown">
                                <div class="px-4 py-2 border-b border-zinc-700 flex justify-between items-center bg-zinc-800/50 rounded-t-md">
                                    <h3 class="text-sm font-semibold text-white">Notifikasi</h3>
                                    <?php if($unreadCount > 0): ?>
                                    <form action="<?= base_url('notifications/mark-all-read') ?>" method="POST" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-xs text-primary hover:text-red-400">Tandai semua dibaca</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <div class="max-h-64 overflow-y-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                                    <?php if(empty($notifications)): ?>
                                        <p class="text-sm text-zinc-500 text-center py-4">Belum ada notifikasi.</p>
                                    <?php else: ?>
                                        <?php foreach($notifications as $notif): ?>
                                            <div class="px-4 py-3 hover:bg-zinc-800/50 border-b border-zinc-800/50 last:border-0 <?= $notif->is_read ? 'opacity-75' : 'bg-zinc-800/30' ?>">
                                                <div class="flex items-start gap-3">
                                                    <div class="mt-0.5 text-primary">
                                                        <i class="fa-solid <?= str_contains($notif->title, 'Ticket') ? 'fa-ticket' : (str_contains($notif->title, 'Food') ? 'fa-burger' : 'fa-bell') ?>"></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-sm font-medium <?= $notif->is_read ? 'text-zinc-300' : 'text-white' ?>"><?= esc($notif->title) ?></p>
                                                        <p class="text-xs text-zinc-300 mt-1"><?= esc($notif->message) ?></p>
                                                        <p class="text-[10px] text-zinc-400 mt-1"><?= date('d M Y H:i', strtotime($notif->created_at)) ?></p>
                                                    </div>
                                                    <?php if(!$notif->is_read): ?>
                                                    <form action="<?= base_url('notifications/mark-read/' . $notif->id) ?>" method="POST" class="ml-2">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="text-primary hover:text-red-400" title="Mark as read"><i class="fa-solid fa-check text-xs"></i></button>
                                                    </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- Profile dropdown -->
                        <div class="ml-3 relative">
                            <div>
                                <button type="button" class="max-w-xs flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-dark focus:ring-primary gap-2" id="cust-profile-btn" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Buka menu pengguna</span>
                                    <div class="w-8 h-8 rounded-full bg-zinc-700 flex items-center justify-center">
                                        <i class="fa-solid fa-user text-zinc-400"></i>
                                    </div>
                                    <span class="text-sm font-medium text-gray-300 hidden lg:block"><?= esc(session('userName')) ?></span>
                                    <i class="fa-solid fa-chevron-down text-xs text-zinc-500"></i>
                                </button>
                            </div>
                            <!-- Dropdown menu -->
                            <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-card ring-1 ring-white ring-opacity-5 focus:outline-none hidden border border-zinc-700" role="menu" aria-orientation="vertical" tabindex="-1" id="cust-profile-dropdown">
                                <?php if (can('dashboard.view')): ?>
                                <a href="<?= base_url('admin/dashboard') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-gauge mr-2 w-4 text-center"></i> Dasbor</a>
                                <?php endif; ?>
                                <a href="<?= base_url('my-bookings') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-ticket mr-2 w-4 text-center"></i> Tiket Saya</a>
                                <a href="<?= base_url('food-orders') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-burger mr-2 w-4 text-center"></i> Pesanan M&M</a>
                                <a href="<?= base_url('customer/watchlist') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-heart mr-2 w-4 text-center"></i> Daftar Tontonan</a>
                                <a href="<?= base_url('profile') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-user-circle mr-2 w-4 text-center"></i> Profil</a>
                                <div class="border-t border-zinc-700 my-1"></div>
                                <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-400 hover:bg-zinc-700 hover:text-red-300" role="menuitem"><i class="fa-solid fa-sign-out-alt mr-2 w-4 text-center"></i> Keluar</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex gap-3">
                            <a href="<?= base_url('login') ?>" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Masuk</a>
                            <a href="<?= base_url('register') ?>" class="bg-primary hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-md shadow-primary/30 transition-all">Daftar</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mobile menu button -->
            <div class="-mr-2 flex md:hidden">
                <button type="button" id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-md text-zinc-500 hover:text-white hover:bg-card focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-dark focus:ring-primary" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="md:hidden hidden bg-card border-b border-zinc-800" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="<?= base_url('movies') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium"><i class="fa-solid fa-film mr-2 w-5 text-center"></i>Film</a>
            <a href="<?= base_url('cinemas') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium"><i class="fa-solid fa-location-dot mr-2 w-5 text-center"></i>Bioskop</a>
            <a href="<?= base_url('promotions') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium"><i class="fa-solid fa-tags mr-2 w-5 text-center"></i>Promosi</a>
        </div>
        
        <?php if (session('isLoggedIn')): ?>
        <div class="pt-4 pb-3 border-t border-zinc-800">
            <div class="flex items-center px-5">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-zinc-700 flex items-center justify-center">
                        <i class="fa-solid fa-user text-zinc-400"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <div class="text-base font-medium leading-none text-white"><?= esc(session('userName')) ?></div>
                    <div class="text-sm font-medium leading-none text-zinc-500 mt-1"><?= esc(session('userEmail')) ?></div>
                </div>
            </div>
            <div class="mt-3 px-2 space-y-1">
                <?php if (can('dashboard.view')): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-card">Dasbor</a>
                <?php endif; ?>
                <a href="<?= base_url('my-bookings') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-card">Tiket Saya</a>
                <a href="<?= base_url('food-orders') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-card">Pesanan M&M</a>
                <a href="<?= base_url('customer/watchlist') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-card">Daftar Tontonan</a>
                <a href="<?= base_url('profile') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-card">Profil</a>
                <a href="<?= base_url('logout') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-red-400 hover:text-white hover:bg-card">Keluar</a>
            </div>
        </div>
        <?php else: ?>
        <div class="pt-4 pb-4 border-t border-zinc-800 flex flex-col gap-2 px-5">
            <a href="<?= base_url('login') ?>" class="w-full text-center block text-gray-300 hover:text-white border border-zinc-700 px-3 py-2 rounded-md text-base font-medium">Masuk</a>
            <a href="<?= base_url('register') ?>" class="w-full text-center block bg-primary text-white px-3 py-2 rounded-md text-base font-medium">Daftar</a>
        </div>
        <?php endif; ?>
    </div>
</nav>
