<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $schedule !== null; ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white"><?= $isEdit ? 'Edit Schedule' : 'Add New Schedule' ?></h1>
        <nav class="text-sm text-zinc-500 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('admin/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('admin/schedules') ?>" class="hover:text-white">Schedules</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-300 font-medium"><?= $isEdit ? 'Edit' : 'Add New' ?></span>
        </nav>
    </div>
    <a href="<?= base_url('admin/schedules') ?>"
       class="inline-flex items-center gap-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<?= $this->include('components/alert') ?>

<form action="<?= $isEdit ? base_url('admin/schedules/update/'.$schedule->id) : base_url('admin/schedules/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Schedule Details</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Movie <span class="text-primary">*</span></label>
                        <select name="movie_id" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="">-- Choose Movie --</option>
                            <?php foreach ($movies as $movie): ?>
                                <option value="<?= $movie->id ?>" <?= old('movie_id', $schedule?->movie_id) == $movie->id ? 'selected' : '' ?>><?= esc($movie->title) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Cinema <span class="text-primary">*</span></label>
                            <select id="sel_cinema_id" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                                <option value="">-- Choose Cinema --</option>
                                <?php foreach ($cinemas as $cinema): ?>
                                    <option value="<?= $cinema->id ?>" <?= ($selectedCinemaId == $cinema->id) ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Studio <span class="text-primary">*</span></label>
                            <select name="studio_id" id="sel_studio_id" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors" <?= empty($studios) ? 'disabled' : '' ?>>
                                <option value="">-- Choose Studio --</option>
                                <?php foreach ($studios as $studio): ?>
                                    <option value="<?= $studio->id ?>" <?= old('studio_id', $schedule?->studio_id) == $studio->id ? 'selected' : '' ?>><?= esc($studio->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Date <span class="text-primary">*</span></label>
                            <input type="date" name="show_date" value="<?= old('show_date', $schedule?->show_date ?? '') ?>"
                                   required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">Start Time <span class="text-primary">*</span></label>
                            <input type="time" name="start_time" value="<?= old('start_time', isset($schedule) ? date('H:i', strtotime($schedule->start_time)) : '') ?>"
                                   required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-300 mb-1.5">End Time <span class="text-primary">*</span></label>
                            <input type="time" name="end_time" value="<?= old('end_time', isset($schedule) ? date('H:i', strtotime($schedule->end_time)) : '') ?>"
                                   required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Ticket Price (Rp) <span class="text-primary">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500 font-medium">Rp</span>
                            <input type="number" name="price" value="<?= old('price', isset($schedule) ? (int)$schedule->price : '') ?>"
                                   required min="0" step="1000" placeholder="e.g. 50000"
                                   class="w-full pl-10 pr-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Status <span class="text-primary">*</span></label>
                        <select name="status" required class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                            <option value="active"  <?= old('status', $schedule?->status ?? 'active') === 'active'   ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $schedule?->status ?? 'active') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">


            <!-- Save -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create Schedule' ?>
            </button>

        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $('#sel_cinema_id').change(function() {
        const cinemaId = $(this).val();
        const studioSelect = $('#sel_studio_id');
        
        studioSelect.empty().append('<option value="">-- Choose Studio --</option>');
        
        if (cinemaId) {
            studioSelect.prop('disabled', false);
            $.get('<?= base_url('admin/seats/api-studios/') ?>' + cinemaId, function(data) {
                data.forEach(function(studio) {
                    studioSelect.append(new Option(studio.name, studio.id));
                });
            });
        } else {
            studioSelect.prop('disabled', true);
        }
    });
</script>
<?= $this->endSection() ?>
