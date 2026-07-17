<?= $this->extend('layouts/customer') ?>
<?= $this->section('title') ?>Profil Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Ambient Background -->
<div class="fixed inset-0 pointer-events-none z-[-1]">
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-[120px] mix-blend-screen opacity-50"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-red-900/10 rounded-full blur-[120px] mix-blend-screen opacity-30"></div>
</div>

<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Profile Header (Glassmorphism) -->
    <div class="anim-fade-up relative overflow-hidden bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 sm:p-10 flex flex-col sm:flex-row items-center gap-8 shadow-2xl">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-primary/20 to-transparent rounded-bl-full opacity-50 pointer-events-none"></div>

        <!-- Avatar -->
        <div class="relative group shrink-0">
            <div class="absolute inset-0 bg-primary/30 rounded-full blur-xl group-hover:bg-primary/50 transition duration-500"></div>
            <div class="relative w-32 h-32 rounded-full bg-gradient-to-br from-zinc-800 to-black border border-white/10 flex items-center justify-center text-white text-5xl font-black uppercase shadow-inner overflow-hidden">
                <?= mb_substr(session('userName'), 0, 1) ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            </div>
        </div>

        <!-- Info -->
        <div class="text-center sm:text-left z-10 flex-1">
            <h1 class="text-3xl sm:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-zinc-400 mb-2 tracking-tight">
                <?= esc($user->name) ?>
            </h1>
            <p class="text-zinc-400 font-medium text-lg flex items-center justify-center sm:justify-start gap-2">
                <i class="fa-regular fa-envelope text-primary/70"></i>
                <?= esc($user->email) ?>
            </p>
            
            <div class="flex flex-wrap gap-3 mt-6 justify-center sm:justify-start">
                <?php foreach ($userRoles as $role): ?>
                <span class="px-4 py-1.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 text-xs font-semibold uppercase tracking-wider backdrop-blur-sm">
                    <?= esc($role->name) ?>
                </span>
                <?php endforeach; ?>
                
                <?php if ($membership): ?>
                <span class="px-4 py-1.5 rounded-full bg-gradient-to-r from-yellow-500/20 to-yellow-600/10 text-yellow-400 border border-yellow-500/30 text-xs font-semibold tracking-wider flex items-center gap-2 backdrop-blur-sm shadow-[0_0_15px_rgba(234,179,8,0.2)]">
                    <i class="fa-solid fa-crown text-yellow-500"></i>
                    Member <?= esc($membership->name) ?>
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Stats or Extras (Optional extension) -->
        <div class="lg:col-span-1 space-y-8">
            <div class="anim-fade-up anim-delay-1 bg-white/5 backdrop-blur-lg border border-white/10 rounded-3xl p-6 sm:p-8 shadow-xl">
                <h3 class="text-white font-bold text-lg mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-chart-line text-primary"></i> Ringkasan Aktivitas
                </h3>
                <div class="space-y-4">
                    <div class="bg-black/40 rounded-2xl p-4 border border-white/5">
                        <p class="text-zinc-500 text-xs font-medium uppercase tracking-wider mb-1">Total Pemesanan</p>
                        <p class="text-2xl font-black text-white"><?= esc($totalPaidBookings) ?> <span class="text-sm font-medium text-zinc-500">tiket</span></p>
                    </div>
                    <div class="bg-black/40 rounded-2xl p-4 border border-white/5">
                        <p class="text-zinc-500 text-xs font-medium uppercase tracking-wider mb-1">Total Pengeluaran</p>
                        <p class="text-2xl font-black text-white">Rp <?= number_format($totalSpending, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Edit Profile Form -->
        <div class="lg:col-span-2">
            <div class="anim-fade-up anim-delay-2 bg-white/5 backdrop-blur-lg border border-white/10 rounded-3xl p-6 sm:p-10 shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-full blur-[80px] pointer-events-none"></div>
                
                <h2 class="text-xl font-bold text-white mb-8 pb-4 border-b border-white/10 flex items-center gap-3">
                    <i class="fa-solid fa-user-pen text-primary"></i>
                    Pengaturan Akun
                </h2>

                <form action="<?= base_url('profile/update') ?>" method="POST" class="space-y-6 relative z-10">
                    <?= csrf_field() ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-user text-zinc-500 group-focus-within:text-primary transition-colors"></i>
                                </div>
                                <input type="text" name="name" value="<?= old('name', $user->name) ?>"
                                       required class="w-full pl-11 pr-4 py-3.5 bg-black/40 border border-white/10 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-inner placeholder-zinc-600">
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Alamat Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-at text-zinc-600"></i>
                                </div>
                                <input type="email" value="<?= esc($user->email) ?>" readonly
                                       class="w-full pl-11 pr-4 py-3.5 bg-black/20 border border-white/5 text-zinc-500 rounded-xl cursor-not-allowed shadow-inner">
                            </div>
                            <p class="text-[10px] text-primary/80 mt-1.5 ml-1 font-medium"><i class="fa-solid fa-circle-info mr-1"></i>Email tidak dapat diubah</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Nomor Telepon</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-phone text-zinc-500 group-focus-within:text-primary transition-colors"></i>
                                </div>
                                <input type="text" name="phone" value="<?= old('phone', $user->phone ?? '') ?>"
                                       placeholder="08xxxxxxxxxx"
                                       class="w-full pl-11 pr-4 py-3.5 bg-black/40 border border-white/10 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder-zinc-600 transition-all shadow-inner">
                            </div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="pt-8 mt-8 border-t border-white/5">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Keamanan</h3>
                            <span class="text-xs text-zinc-500 font-medium px-2 py-1 bg-black/40 rounded border border-white/5">Opsional</span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Kata Sandi Baru</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-lock text-zinc-500 group-focus-within:text-primary transition-colors"></i>
                                    </div>
                                    <input type="password" name="password"
                                           placeholder="Min 8 karakter"
                                           class="w-full pl-11 pr-4 py-3.5 bg-black/40 border border-white/10 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder-zinc-600 transition-all shadow-inner">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Konfirmasi Kata Sandi</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-shield-check text-zinc-500 group-focus-within:text-primary transition-colors"></i>
                                    </div>
                                    <input type="password" name="confirm_password"
                                           placeholder="Ulangi kata sandi baru"
                                           class="w-full pl-11 pr-4 py-3.5 bg-black/40 border border-white/10 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder-zinc-600 transition-all shadow-inner">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-6 mt-4 border-t border-white/5 flex flex-col sm:flex-row items-center justify-end gap-4">
                        <button type="reset" class="w-full sm:w-auto px-6 py-3 text-sm font-bold text-zinc-400 hover:text-white transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="w-full sm:w-auto relative group overflow-hidden bg-primary text-white font-bold px-8 py-3 rounded-xl transition-all shadow-lg shadow-primary/30 hover:shadow-primary/50">
                            <span class="relative z-10 flex items-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Perubahan
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out"></div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
