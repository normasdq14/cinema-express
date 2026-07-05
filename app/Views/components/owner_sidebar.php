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
                <a href="<?= base_url('owner/dashboard') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/dashboard') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-gauge w-6 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <!-- My Cinema -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">My Cinema</span>
            </li>

            <li>
                <a href="<?= base_url('owner/studios') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/studios*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-door-open w-6 text-center"></i>
                    <span class="ml-3">Studios</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/staff') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/staff*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-user-tie w-6 text-center"></i>
                    <span class="ml-3">Manage Staff</span>
                </a>
            </li>

            <!-- Movies Management -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Catalog</span>
            </li>
            <li>
                <a href="<?= base_url('owner/movies') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/movies*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-film w-6 text-center"></i>
                    <span class="ml-3">Movies</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('owner/schedules') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/schedules*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-regular fa-calendar-alt w-6 text-center"></i>
                    <span class="ml-3">Schedules</span>
                </a>
            </li>

            <!-- Bookings & Vouchers -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">Transactions</span>
            </li>
            <li>
                <a href="<?= base_url('owner/vouchers') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/vouchers*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-ticket w-6 text-center"></i>
                    <span class="ml-3">Vouchers</span>
                </a>
            </li>




            <!-- System -->
            <li class="pt-4 pb-1">
                <span class="px-4 text-xs font-semibold text-zinc-600 uppercase tracking-wider">System</span>
            </li>
            <li>
                <a href="<?= base_url('owner/audit-logs') ?>" class="flex items-center px-4 py-3 rounded-lg <?= url_is('owner/audit-logs*') ? 'bg-primary/10 text-primary font-medium' : 'text-zinc-600 hover:bg-card hover:text-white' ?> transition-colors">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center"></i>
                    <span class="ml-3">Audit Logs</span>
                </a>
            </li>
            
        </ul>
    </div>
</aside>

<!-- Mobile sidebar backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>
