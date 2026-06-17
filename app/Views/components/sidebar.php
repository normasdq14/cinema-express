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
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/dashboard') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-gauge w-6 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <!-- Movies Management -->
            <?php if (can('movies.view')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Catalog</span>
            </li>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-400 hover:bg-zinc-900 hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-film w-6 text-center"></i>
                        <span class="ml-3">Movies</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <li><a href="<?= base_url('admin/movies') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800">All Movies</a></li>
                    <?php if (can('movies.create')): ?>
                    <li><a href="<?= base_url('admin/movies/create') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800">Add New Movie</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('admin/genres') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800">Genres</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <!-- Cinema Management -->
            <?php if (can('cinemas.view')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Operations</span>
            </li>
            <li>
                <a href="<?= base_url('admin/cinemas') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/cinemas*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-building w-6 text-center"></i>
                    <span class="ml-3">Cinemas</span>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (can('schedules.view')): ?>
            <li>
                <a href="<?= base_url('admin/schedules') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/schedules*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-regular fa-calendar-alt w-6 text-center"></i>
                    <span class="ml-3">Schedules</span>
                </a>
            </li>
            <?php endif; ?>

            <!-- Administration -->
            <?php if (can('users.view') || hasRole('super_admin')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Administration</span>
            </li>
            <li>
                <a href="<?= base_url('admin/users') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/users*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-users w-6 text-center"></i>
                    <span class="ml-3">Users</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (hasRole('super_admin')): ?>
            <li>
                <a href="#" class="submenu-toggle flex items-center justify-between px-4 py-3 rounded-lg text-zinc-400 hover:bg-zinc-900 hover:text-white transition-colors">
                    <div class="flex items-center">
                        <i class="fa-solid fa-shield-halved w-6 text-center"></i>
                        <span class="ml-3">Access Control</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"></i>
                </a>
                <ul class="submenu hidden mt-1 space-y-1 px-2">
                    <li><a href="<?= base_url('admin/roles') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800">Roles</a></li>
                    <li><a href="<?= base_url('admin/permissions') ?>" class="block px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-white hover:bg-zinc-800">Permissions</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (hasRole('super_admin') || hasRole('owner')): ?>
            <li>
                <a href="<?= base_url('admin/audit-logs') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/audit-logs*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center"></i>
                    <span class="ml-3">Audit Logs</span>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (hasRole('cashier') || hasRole('super_admin') || hasRole('branch_manager')): ?>
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-500 uppercase tracking-wider">Point of Sales</span>
            </li>
            <li>
                <a href="<?= base_url('admin/cashier') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('admin/cashier*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-cash-register w-6 text-center text-green-400"></i>
                    <span class="ml-3 text-white font-bold">Cashier POS</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>

<!-- Mobile sidebar backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>
