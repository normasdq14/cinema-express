<aside id="sidebar" class="bg-black w-64 flex-shrink-0 border-r border-zinc-800 transition-transform duration-300 transform -translate-x-full md:translate-x-0 absolute md:relative z-20 h-full">
    
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-zinc-800 bg-black sticky top-0 z-10">
        <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center gap-2">
            <span class="w-8 h-8 rounded bg-primary text-white font-bold flex items-center justify-center shadow-[0_0_10px_rgba(229,9,20,0.5)]">CX</span>
            <span class="text-xl font-bold tracking-tight text-white">CINEMA<span class="text-primary">EXPRESS</span></span>
        </a>
    </div>

    <!-- Navigation -->
    <div class="overflow-y-auto h-[calc(100vh-4rem)] p-4 pb-20">
        <ul class="space-y-1">
            
            <!-- Dashboard -->
            <li>
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/dashboard') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-gauge w-6 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <!-- Movies Management -->
            <?php if (can('movies.view')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Katalog</span>
            </li>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-500 hover:bg-card hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-film w-6 text-center"></i>
                        <span class="ml-3">Film</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <li><a href="<?= base_url('admin/movies') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Semua Film</a></li>
                    <?php if (can('movies.create')): ?>
                    <li><a href="<?= base_url('admin/movies/create') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Tambah Film</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('admin/genres') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Genre</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (can('promotions.view') || can('vouchers.view')): ?>
            <li class="pt-2">
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-500 hover:bg-card hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-tags w-6 text-center"></i>
                        <span class="ml-3">Pemasaran</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <?php if (can('promotions.view')): ?>
                    <li><a href="<?= base_url('admin/promotions') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Promosi</a></li>
                    <?php endif; ?>
                    <?php if (can('vouchers.view')): ?>
                    <li><a href="<?= base_url('admin/vouchers') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Voucer</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?>

            <!-- Operations -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Operasional</span>
            </li>
            <?php if (can('cinemas.view')): ?>
            <li>
                <a href="<?= base_url('admin/cinemas') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/cinemas*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-building w-6 text-center"></i>
                    <span class="ml-3">Bioskop</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (can('studios.view')): ?>
            <li>
                <a href="<?= base_url('admin/studios') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/studios*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-door-open w-6 text-center"></i>
                    <span class="ml-3">Studio</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (can('schedules.view')): ?>
            <li>
                <a href="<?= base_url('admin/schedules') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/schedules*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-regular fa-calendar-alt w-6 text-center"></i>
                    <span class="ml-3">Jadwal Tayang</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (can('bookings.view')): ?>
            <li>
                <a href="<?= base_url('admin/bookings') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/bookings*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-ticket w-6 text-center"></i>
                    <span class="ml-3">Pesanan Tiket</span>
                </a>
            </li>
            <?php endif; ?>

            <!-- Food & Beverages -->
            <?php if (can('food_orders.view') || can('food_items.view') || can('food_categories.view')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Makanan & Minuman</span>
            </li>
            <?php if (can('food_orders.view')): ?>
            <li>
                <a href="<?= base_url('admin/food-orders') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/food-orders*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-burger w-6 text-center"></i>
                    <span class="ml-3">Pesanan M&M</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (can('food_items.view') || can('food_categories.view')): ?>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-500 hover:bg-card hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-utensils w-6 text-center"></i>
                        <span class="ml-3">Menu M&M</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <?php if (can('food_items.view')): ?>
                    <li><a href="<?= base_url('admin/food-items') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Item Makanan</a></li>
                    <?php endif; ?>
                    <?php if (can('food_categories.view')): ?>
                    <li><a href="<?= base_url('admin/food-categories') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Kategori Makanan</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('admin/food-inventory') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Manajemen Inventaris</a></li>
                </ul>
            </li>
            <?php endif; ?>
            <?php endif; ?>

            <!-- Administration -->
            <?php if (can('users.view') || hasRole('super_admin')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Administrasi</span>
            </li>
            <li>
                <a href="<?= base_url('admin/users') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/users*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-users w-6 text-center"></i>
                    <span class="ml-3">Pengguna</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (hasRole('super_admin')): ?>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-500 hover:bg-card hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-shield-halved w-6 text-center"></i>
                        <span class="ml-3">Kontrol Akses</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <li><a href="<?= base_url('admin/roles') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Peran (Roles)</a></li>
                    <li><a href="<?= base_url('admin/permissions') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-500 hover:text-white hover:bg-card">Hak Akses</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (hasRole('super_admin') || hasRole('owner')): ?>
            <li>
                <a href="<?= base_url('admin/audit-logs') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/audit-logs*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-500 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center"></i>
                    <span class="ml-3">Catatan Audit</span>
                </a>
            </li>
            <?php endif; ?>
            

        </ul>
    </div>
</aside>

<!-- Mobile sidebar backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>
