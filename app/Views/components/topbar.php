<header class="h-16 bg-black border-b border-zinc-800 flex items-center justify-between px-6 z-10 shrink-0">
    
    <!-- Left side -->
    <div class="flex items-center gap-4">
        <button id="sidebar-toggle" class="text-zinc-500 hover:text-white focus:outline-none md:hidden">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Right side -->
    <div class="flex items-center gap-4">
        <!-- Notifications -->
        <div class="relative">
            <button id="notif-btn" class="relative p-2 text-zinc-500 hover:text-white transition-colors focus:outline-none">
                <i class="fa-regular fa-bell text-lg"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-primary rounded-full ring-2 ring-black"></span>
            </button>
            <!-- Dropdown Menu -->
            <div id="notif-dropdown" class="absolute right-0 mt-3 w-64 bg-card border border-zinc-700 rounded-lg shadow-xl py-2 hidden z-50">
                <div class="px-4 py-2 border-b border-zinc-800">
                    <h4 class="text-sm font-bold text-white">Notifikasi</h4>
                </div>
                <div class="px-4 py-6 text-center">
                    <i class="fa-regular fa-bell-slash text-2xl text-zinc-600 mb-2"></i>
                    <p class="text-xs text-zinc-500">Tidak ada notifikasi baru</p>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative">
            <button id="profile-btn" class="flex items-center gap-3 focus:outline-none pl-2 border-l border-zinc-800">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-white leading-tight"><?= esc(session('userName')) ?></p>
                    <p class="text-xs text-zinc-500 capitalize"><?= hasRole('super_admin') ? 'Super Admin' : (hasRole('owner') ? 'Owner' : 'Admin') ?></p>
                </div>
                <div class="w-9 h-9 rounded-full bg-card flex items-center justify-center border border-zinc-700 text-zinc-400">
                    <i class="fa-solid fa-user"></i>
                </div>
                <i class="fa-solid fa-chevron-down text-xs text-zinc-600"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="profile-dropdown" class="absolute right-0 mt-3 w-48 bg-card border border-zinc-700 rounded-lg shadow-xl py-2 hidden z-50">

                <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-500 hover:bg-card hover:text-red-400 transition-colors">
                    <i class="fa-solid fa-sign-out-alt mr-2 w-4 text-center"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</header>
