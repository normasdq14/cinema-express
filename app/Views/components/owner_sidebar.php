<aside id="sidebar" class="bg-black w-64 flex-shrink-0 border-r border-zinc-800 transition-transform duration-300 transform -translate-x-full md:translate-x-0 absolute md:relative z-20 h-full">
    
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-zinc-800 bg-black sticky top-0 z-10">
        <a href="<?= base_url('owner/dashboard') ?>" class="flex items-center gap-2">
            <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center shadow-[0_0_10px_rgba(229,9,20,0.5)]">CX</span>
            <span class="text-xl font-bold tracking-tight text-white">CINEMA<span class="text-primary">EXPRESS</span></span>
        </a>
    </div>

    <!-- Navigation -->
    <div class="overflow-y-auto h-[calc(100vh-4rem)] p-4 pb-20">
        <ul class="space-y-1">
            
            <!-- Dashboard -->
            <li>
                <a href="<?= base_url('owner/dashboard') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/dashboard') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-gauge w-6 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <!-- Bioskop Saya -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Bioskop Saya</span>
            </li>

            <li>
                <a href="<?= base_url('owner/cinemas') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/cinemas*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-building w-6 text-center"></i>
                    <span class="ml-3">Bioskop</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/studios') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/studios*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-door-open w-6 text-center"></i>
                    <span class="ml-3">Studio</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/staff') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/staff*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-user-tie w-6 text-center"></i>
                    <span class="ml-3">Kelola Staf</span>
                </a>
            </li>

            <!-- Katalog -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Katalog</span>
            </li>
            <li>
                <a href="<?= base_url('owner/movies') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/movies*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-film w-6 text-center"></i>
                    <span class="ml-3">Film</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/schedules') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/schedules*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-regular fa-calendar-alt w-6 text-center"></i>
                    <span class="ml-3">Jadwal Tayang</span>
                </a>
            </li>

            <!-- Makanan & Minuman -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Makanan & Minuman</span>
            </li>
            <li>
                <a href="<?= base_url('owner/food-orders') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/food-orders*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-burger w-6 text-center"></i>
                    <span class="ml-3">Pesanan M&M</span>
                </a>
            </li>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-500 hover:bg-card hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-utensils w-6 text-center"></i>
                        <span class="ml-3">Menu M&M</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <li><a href="<?= base_url('owner/food-items') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Item Makanan</a></li>
                    <li><a href="<?= base_url('owner/food-categories') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Kategori Makanan</a></li>
                    <li><a href="<?= base_url('owner/food-inventory') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Manajemen Inventaris</a></li>
                </ul>
            </li>

            <!-- Transaksi -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Transaksi</span>
            </li>
            <li>
                <a href="<?= base_url('owner/bookings') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/bookings*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-ticket w-6 text-center"></i>
                    <span class="ml-3">Pesanan Tiket</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/vouchers') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/vouchers*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-tags w-6 text-center"></i>
                    <span class="ml-3">Voucer</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/promotions') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/promotions*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-bullhorn w-6 text-center"></i>
                    <span class="ml-3">Promosi</span>
                </a>
            </li>

            <!-- Administrasi -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Administrasi</span>
            </li>
            <li>
                <a href="<?= base_url('owner/users') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/users*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-users w-6 text-center"></i>
                    <span class="ml-3">Pengguna</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/roles') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/roles*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-shield-halved w-6 text-center"></i>
                    <span class="ml-3">Peran & Akses</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/audit-logs') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/audit-logs*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center"></i>
                    <span class="ml-3">Catatan Audit</span>
                </a>
            </li>
            
        </ul>
    </div>
</aside>

<!-- Mobile sidebar backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>
