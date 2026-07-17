<div class="bg-card border border-zinc-700/50 rounded-xl p-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-lg bg-yellow-500/20 text-yellow-500 flex items-center justify-center">
            <i class="<?= esc($widget->icon ?? 'ri-file-list-3-line') ?> text-xl"></i>
        </div>
        <h3 class="text-zinc-100 font-medium"><?= esc($widget->title ?? 'Registration Progress') ?></h3>
    </div>
    
    <div class="space-y-4 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-zinc-700 before:to-transparent">
        
        <!-- Step 1: Account Created -->
        <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
            <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-zinc-900 bg-green-500 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                <i class="ri-check-line"></i>
            </div>
            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-green-500/30 bg-green-500/10">
                <div class="flex items-center justify-between space-x-2 mb-1">
                    <div class="font-bold text-green-500">Account Created</div>
                </div>
                <div class="text-sm text-zinc-600">Welcome to Cinema Express, <?= esc($user->name ?? 'Owner') ?>!</div>
            </div>
        </div>

        <!-- Step 2: Form Submitted -->
        <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
            <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-zinc-900 bg-green-500 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                <i class="ri-check-line"></i>
            </div>
            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-green-500/30 bg-green-500/10">
                <div class="flex items-center justify-between space-x-2 mb-1">
                    <div class="font-bold text-green-500">Registration Submitted</div>
                </div>
                <div class="text-sm text-zinc-600">Your cinema details and legal documents have been received.</div>
            </div>
        </div>

        <!-- Step 3: Pending Verification -->
        <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
            <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-zinc-900 bg-yellow-500 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                <i class="ri-loader-4-line animate-spin"></i>
            </div>
            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-yellow-500/30 bg-yellow-500/10">
                <div class="flex items-center justify-between space-x-2 mb-1">
                    <div class="font-bold text-yellow-500">Pending Verification</div>
                </div>
                <div class="text-sm text-zinc-500">Our team is currently reviewing your application. This usually takes 1-2 business days.</div>
            </div>
        </div>

        <!-- Step 4: Approved -->
        <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
            <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-zinc-900 bg-card text-zinc-600 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                <i class="ri-checkbox-circle-line"></i>
            </div>
            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-zinc-700/50 bg-card/50">
                <div class="flex items-center justify-between space-x-2 mb-1">
                    <div class="font-bold text-zinc-600">Account Activation</div>
                </div>
                <div class="text-sm text-zinc-600">Once approved, you can start setting up your cinema.</div>
            </div>
        </div>
        
    </div>
</div>
