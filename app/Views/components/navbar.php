<nav class="bg-dark/95 backdrop-blur-md border-b border-zinc-800 fixed w-full z-50 top-0 transition-all shadow-lg">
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
                    <a href="<?= base_url('movies') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors">Movies</a>
                    <a href="<?= base_url('cinemas') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors">Cinemas</a>
                    <a href="<?= base_url('promotions') ?>" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium text-gray-300 transition-colors">Promotions</a>
                </div>
            </div>
            
            <!-- Right side -->
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <?php if (session('isLoggedIn')): ?>
                        
                        <!-- Notification Bell -->
                        <button class="p-1 rounded-full text-zinc-400 hover:text-white relative mr-4">
                            <span class="sr-only">View notifications</span>
                            <i class="fa-regular fa-bell text-lg"></i>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-primary ring-2 ring-dark"></span>
                        </button>
                        
                        <!-- Profile dropdown -->
                        <div class="ml-3 relative">
                            <div>
                                <button type="button" class="max-w-xs flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-dark focus:ring-primary gap-2" id="cust-profile-btn" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <div class="w-8 h-8 rounded-full bg-zinc-700 flex items-center justify-center">
                                        <i class="fa-solid fa-user text-zinc-300"></i>
                                    </div>
                                    <span class="text-sm font-medium text-gray-300 hidden lg:block"><?= esc(session('userName')) ?></span>
                                    <i class="fa-solid fa-chevron-down text-xs text-zinc-400"></i>
                                </button>
                            </div>
                            <!-- Dropdown menu -->
                            <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-zinc-800 ring-1 ring-black ring-opacity-5 focus:outline-none hidden border border-zinc-700" role="menu" aria-orientation="vertical" tabindex="-1" id="cust-profile-dropdown">
                                <?php if (can('dashboard.view')): ?>
                                <a href="<?= base_url('admin/dashboard') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-gauge mr-2 w-4 text-center"></i> Dashboard</a>
                                <?php endif; ?>
                                <a href="<?= base_url('my-bookings') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-ticket mr-2 w-4 text-center"></i> My Tickets</a>
                                <a href="<?= base_url('profile') ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-zinc-700 hover:text-white" role="menuitem"><i class="fa-solid fa-user-circle mr-2 w-4 text-center"></i> Profile</a>
                                <div class="border-t border-zinc-700 my-1"></div>
                                <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-400 hover:bg-zinc-700 hover:text-red-300" role="menuitem"><i class="fa-solid fa-sign-out-alt mr-2 w-4 text-center"></i> Sign out</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex gap-3">
                            <a href="<?= base_url('login') ?>" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Log in</a>
                            <a href="<?= base_url('register') ?>" class="bg-primary hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow-md shadow-primary/30 transition-all">Sign up</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mobile menu button -->
            <div class="-mr-2 flex md:hidden">
                <button type="button" id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-md text-zinc-400 hover:text-white hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-dark focus:ring-primary" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="md:hidden hidden bg-zinc-900 border-b border-zinc-800" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="<?= base_url('movies') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Movies</a>
            <a href="<?= base_url('cinemas') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Cinemas</a>
            <a href="<?= base_url('promotions') ?>" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Promotions</a>
        </div>
        
        <?php if (session('isLoggedIn')): ?>
        <div class="pt-4 pb-3 border-t border-zinc-800">
            <div class="flex items-center px-5">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-zinc-700 flex items-center justify-center">
                        <i class="fa-solid fa-user text-zinc-300"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <div class="text-base font-medium leading-none text-white"><?= esc(session('userName')) ?></div>
                    <div class="text-sm font-medium leading-none text-zinc-400 mt-1"><?= esc(session('userEmail')) ?></div>
                </div>
            </div>
            <div class="mt-3 px-2 space-y-1">
                <?php if (can('dashboard.view')): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-zinc-800">Dashboard</a>
                <?php endif; ?>
                <a href="<?= base_url('my-bookings') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-zinc-800">My Tickets</a>
                <a href="<?= base_url('logout') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-red-400 hover:text-white hover:bg-zinc-800">Sign out</a>
            </div>
        </div>
        <?php else: ?>
        <div class="pt-4 pb-4 border-t border-zinc-800 flex flex-col gap-2 px-5">
            <a href="<?= base_url('login') ?>" class="w-full text-center block text-gray-300 hover:text-white border border-zinc-700 px-3 py-2 rounded-md text-base font-medium">Log in</a>
            <a href="<?= base_url('register') ?>" class="w-full text-center block bg-primary text-white px-3 py-2 rounded-md text-base font-medium">Sign up</a>
        </div>
        <?php endif; ?>
    </div>
</nav>
