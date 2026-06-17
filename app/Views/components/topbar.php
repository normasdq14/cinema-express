<header class="h-16 bg-black border-b border-zinc-800 flex items-center justify-between px-6 z-10 shrink-0">
    
    <!-- Left side -->
    <div class="flex items-center gap-4">
        <button id="sidebar-toggle" class="text-zinc-400 hover:text-white focus:outline-none md:hidden">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        
        <!-- Search bar (Optional) -->
        <div class="hidden md:flex items-center bg-zinc-900 rounded-full px-4 py-1.5 border border-zinc-800 focus-within:border-zinc-600 focus-within:ring-1 focus-within:ring-zinc-600 transition-all">
            <i class="fa-solid fa-search text-zinc-500 text-sm"></i>
            <input type="text" placeholder="Search..." class="bg-transparent border-none focus:outline-none text-sm ml-2 text-white placeholder-zinc-500 w-64">
        </div>
    </div>

    <!-- Right side -->
    <div class="flex items-center gap-4">
        <!-- Notifications -->
        <button class="relative p-2 text-zinc-400 hover:text-white transition-colors">
            <i class="fa-regular fa-bell text-lg"></i>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-primary rounded-full ring-2 ring-black"></span>
        </button>

        <!-- Profile Dropdown -->
        <div class="relative">
            <button id="profile-btn" class="flex items-center gap-3 focus:outline-none pl-2 border-l border-zinc-800">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-white leading-tight"><?= esc(session('userName')) ?></p>
                    <p class="text-xs text-zinc-400 capitalize"><?= hasRole('super_admin') ? 'Super Admin' : (hasRole('owner') ? 'Owner' : 'Admin') ?></p>
                </div>
                <div class="w-9 h-9 rounded-full bg-zinc-800 flex items-center justify-center border border-zinc-700 text-zinc-300">
                    <i class="fa-solid fa-user"></i>
                </div>
                <i class="fa-solid fa-chevron-down text-xs text-zinc-500"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="profile-dropdown" class="absolute right-0 mt-3 w-48 bg-zinc-900 border border-zinc-700 rounded-lg shadow-xl py-2 hidden z-50">
                <a href="<?= base_url('profile') ?>" class="block px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-user text-zinc-400 mr-2"></i> View Profile
                </a>
                <a href="<?= base_url() ?>" class="block px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors" target="_blank">
                    <i class="fa-solid fa-globe mr-2 w-4 text-center"></i> View Site
                </a>
                <div class="border-t border-zinc-800 my-1"></div>
                <a href="<?= base_url('logout') ?>" class="block px-4 py-2 text-sm text-red-500 hover:bg-zinc-800 hover:text-red-400 transition-colors">
                    <i class="fa-solid fa-sign-out-alt mr-2 w-4 text-center"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header>
