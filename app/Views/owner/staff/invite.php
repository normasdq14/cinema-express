<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="max-w-xl mx-auto">
    <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-2xl shadow-xl overflow-hidden">

        <!-- Header -->
        <div class="px-8 pt-8 pb-6 border-b border-zinc-800">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                    <i class="fa-solid fa-user-plus text-primary text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Invite Staff Member</h2>
                    <p class="text-sm text-zinc-600 mt-0.5">Send an invitation to join your cinema team</p>
                </div>
            </div>
        </div>

        <!-- Info banner -->
        <div class="mx-8 mt-6 px-4 py-3 bg-yellow-500/10 border border-yellow-500/20 rounded-xl flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-yellow-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-xs text-yellow-300 leading-relaxed">
                Invitations require <strong>admin verification</strong> before being sent to the invitee.
                Once verified, the invitee will receive a link to accept.
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="<?= base_url('owner/staff/send-invite') ?>" class="px-8 py-6 space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="cinema_id" value="<?= esc($cinemaId) ?>">

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-zinc-500 mb-2">
                    Email Address <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-zinc-600"></i>
                    <input type="email" id="email" name="email"
                           value="<?= old('email') ?>"
                           placeholder="staff@example.com"
                           class="w-full pl-11 pr-4 py-3 bg-card border border-zinc-700 text-white text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder-zinc-600 transition-all <?= session('errors.email') ? 'border-red-500' : '' ?>">
                </div>
                <?php if (session('errors.email')): ?>
                <p class="mt-1.5 text-xs text-red-400"><?= session('errors.email') ?></p>
                <?php endif; ?>
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-sm font-medium text-zinc-500 mb-2">
                    Role <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <i class="fa-solid fa-shield-halved absolute left-4 top-1/2 -translate-y-1/2 text-zinc-600 pointer-events-none"></i>
                    <select id="role" name="role"
                            class="w-full pl-11 pr-4 py-3 bg-card border border-zinc-700 text-white text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary appearance-none transition-all <?= session('errors.role') ? 'border-red-500' : '' ?>">
                        <option value="">— Select Role —</option>
                        <option value="branch_manager" <?= old('role') === 'branch_manager' ? 'selected' : '' ?>>Branch Manager</option>
                        <option value="cashier" <?= old('role') === 'cashier' ? 'selected' : '' ?>>Cashier</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-zinc-600 pointer-events-none text-xs"></i>
                </div>
                <?php if (session('errors.role')): ?>
                <p class="mt-1.5 text-xs text-red-400"><?= session('errors.role') ?></p>
                <?php endif; ?>

                <!-- Role descriptions -->
                <div id="role-desc" class="mt-3 hidden">
                    <div id="desc-branch_manager" class="hidden px-4 py-3 bg-blue-500/5 border border-blue-500/20 rounded-xl">
                        <p class="text-xs text-blue-300"><strong>Branch Manager</strong> — Can manage schedules, studios, staff, and view analytics for this cinema.</p>
                    </div>
                    <div id="desc-cashier" class="hidden px-4 py-3 bg-green-500/5 border border-green-500/20 rounded-xl">
                        <p class="text-xs text-green-300"><strong>Cashier</strong> — Access to Point of Sale (POS) terminal only. Can process ticket and F&B transactions.</p>
                    </div>
                </div>
            </div>

            <!-- Department -->
            <div>
                <label for="department" class="block text-sm font-medium text-zinc-500 mb-2">
                    Department <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <i class="fa-solid fa-building absolute left-4 top-1/2 -translate-y-1/2 text-zinc-600"></i>
                    <input type="text" id="department" name="department"
                           value="<?= old('department') ?>"
                           placeholder="e.g. Operations, Box Office"
                           class="w-full pl-11 pr-4 py-3 bg-card border border-zinc-700 text-white text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder-zinc-600 transition-all <?= session('errors.department') ? 'border-red-500' : '' ?>">
                </div>
                <?php if (session('errors.department')): ?>
                <p class="mt-1.5 text-xs text-red-400"><?= session('errors.department') ?></p>
                <?php endif; ?>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-primary hover:bg-red-700 text-white font-medium py-3 px-6 rounded-xl transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    Send Invitation
                </button>
                <a href="<?= base_url('owner/staff') ?>"
                   class="flex-1 text-center bg-card hover:bg-card text-zinc-500 hover:text-white font-medium py-3 px-6 rounded-xl transition-all border border-zinc-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
document.getElementById('role').addEventListener('change', function() {
    const role = this.value;
    const descContainer = document.getElementById('role-desc');
    
    document.querySelectorAll('[id^="desc-"]').forEach(el => el.classList.add('hidden'));
    
    if (role) {
        descContainer.classList.remove('hidden');
        const desc = document.getElementById('desc-' + role);
        if (desc) desc.classList.remove('hidden');
    } else {
        descContainer.classList.add('hidden');
    }
});

// Trigger on load if old value
const roleSelect = document.getElementById('role');
if (roleSelect.value) roleSelect.dispatchEvent(new Event('change'));
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
