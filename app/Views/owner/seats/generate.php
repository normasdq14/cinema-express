<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Generate Seats Layout</h1>
        <nav class="text-sm text-zinc-600 mt-1">
            <i class="fa-solid fa-house mr-1"></i>
            <a href="<?= base_url('owner/dashboard') ?>" class="hover:text-white">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <a href="<?= base_url('owner/seats') ?>" class="hover:text-white">Seats</a>
            <i class="fa-solid fa-chevron-right text-xs mx-2"></i>
            <span class="text-zinc-500 font-medium">Generate</span>
        </nav>
    </div>
    <a href="<?= base_url('owner/seats') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>
<div class="bg-yellow-500/10 border border-yellow-500/30 text-yellow-400 p-4 rounded-lg mb-6 flex items-start">
    <i class="fa-solid fa-triangle-exclamation mt-0.5 mr-3"></i>
    <div>
        <h4 class="font-medium text-yellow-300">Warning!</h4>
        <p class="text-sm opacity-90">Generating seats for a studio will <strong>permanently delete</strong> all existing seats in that studio. Make sure this studio does not have any active bookings.</p>
    </div>
</div>

<form action="<?= base_url('owner/seats/generate-process') ?>" method="POST" id="generate-form">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Target Selection -->
        <div class="space-y-6">
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Target Studio</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Cinema <span class="text-primary">*</span></label>
                        <select name="cinema_id" id="gen_cinema_id" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                            <option value="">-- Choose Cinema --</option>
                            <?php foreach ($cinemas as $cinema): ?>
                                <option value="<?= $cinema->id ?>" <?= ($selectedCinemaId == $cinema->id) ? 'selected' : '' ?>><?= esc($cinema->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Studio <span class="text-primary">*</span></label>
                        <select name="studio_id" id="gen_studio_id" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors" <?= empty($studios) ? 'disabled' : '' ?>>
                            <option value="">-- Choose Studio --</option>
                            <?php foreach ($studios as $studio): ?>
                                <option value="<?= $studio->id ?>"><?= esc($studio->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Save -->
            <button type="submit" onclick="return confirm('Are you sure you want to generate seats? Existing seats will be cleared.')"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-cogs"></i> Generate & Save Layout
            </button>
        </div>

        <!-- Row Configuration -->
        <div class="lg:col-span-2">
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <div class="flex justify-between items-center mb-5 pb-4 border-b border-zinc-800">
                    <h2 class="text-base font-semibold text-white">Row Configuration</h2>
                    <button type="button" id="add-row-btn" class="bg-card hover:bg-card text-zinc-500 text-xs font-medium px-3 py-1.5 rounded transition-colors">
                        <i class="fa-solid fa-plus mr-1"></i> Add Row
                    </button>
                </div>
                
                <div class="bg-card/50 rounded-lg border border-zinc-800 p-4">
                    <!-- Table Header -->
                    <div class="grid grid-cols-12 gap-4 mb-2 pb-2 border-b border-zinc-800 text-xs font-semibold text-zinc-600">
                        <div class="col-span-2 text-center">Row Letter</div>
                        <div class="col-span-4 text-center">Number of Columns</div>
                        <div class="col-span-4 text-center">Seat Type</div>
                        <div class="col-span-2 text-center">Action</div>
                    </div>

                    <!-- Rows Container -->
                    <div id="rows-container" class="space-y-3">
                        <!-- Initial Row A -->
                        <div class="grid grid-cols-12 gap-4 items-center row-item">
                            <div class="col-span-2">
                                <input type="text" name="rows[A][name]" value="A" readonly class="w-full px-2 py-2 bg-card border border-zinc-700 text-white text-center text-sm rounded-lg font-bold">
                            </div>
                            <div class="col-span-4">
                                <input type="number" name="rows[A][cols]" value="10" min="1" max="50" required class="w-full px-3 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary text-center">
                            </div>
                            <div class="col-span-4">
                                <select name="rows[A][type]" class="w-full px-3 py-2 bg-card border border-zinc-700 text-zinc-500 text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary">
                                    <option value="regular">Regular</option>
                                    <option value="sweetbox">Sweetbox</option>
                                    <option value="wheelchair">Wheelchair</option>
                                </select>
                            </div>
                            <div class="col-span-2 text-center">
                                <button type="button" class="text-red-500 hover:text-red-400 p-2 remove-row-btn" disabled>
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <p class="text-xs text-zinc-600 mt-4"><i class="fa-solid fa-circle-info mr-1"></i> Row letters will automatically increment (A, B, C...). Number of columns defines how many seats are in that row (e.g. 1 to 10).</p>
            </div>
        </div>

    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // AJAX Cinema -> Studio Dropdown
    $('#gen_cinema_id').change(function() {
        const cinemaId = $(this).val();
        const studioSelect = $('#gen_studio_id');
        
        studioSelect.empty().append('<option value="">-- Choose Studio --</option>');
        
        if (cinemaId) {
            studioSelect.prop('disabled', false);
            $.get('<?= base_url('owner/seats/api-studios/') ?>' + cinemaId, function(data) {
                data.forEach(function(studio) {
                    studioSelect.append(new Option(studio.name, studio.id));
                });
            });
        } else {
            studioSelect.prop('disabled', true);
        }
    });

    // Dynamic Row Logic
    let currentRowCode = 65; // ASCII for 'A'
    
    function getNextLetter(code) {
        let res = '';
        if (code > 90) {
            // handle AA, AB etc if needed. Keep it simple for now (A-Z)
            res = 'Z' + (code - 90);
        } else {
            res = String.fromCharCode(code);
        }
        return res;
    }

    $('#add-row-btn').click(function() {
        currentRowCode++;
        const rowChar = getNextLetter(currentRowCode);
        
        const html = `
            <div class="grid grid-cols-12 gap-4 items-center row-item">
                <div class="col-span-2">
                    <input type="text" name="rows[${rowChar}][name]" value="${rowChar}" readonly class="w-full px-2 py-2 bg-card border border-zinc-700 text-white text-center text-sm rounded-lg font-bold">
                </div>
                <div class="col-span-4">
                    <input type="number" name="rows[${rowChar}][cols]" value="10" min="1" max="50" required class="w-full px-3 py-2 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary text-center">
                </div>
                <div class="col-span-4">
                    <select name="rows[${rowChar}][type]" class="w-full px-3 py-2 bg-card border border-zinc-700 text-zinc-500 text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary">
                        <option value="regular">Regular</option>
                        <option value="sweetbox">Sweetbox</option>
                        <option value="wheelchair">Wheelchair</option>
                    </select>
                </div>
                <div class="col-span-2 text-center">
                    <button type="button" class="text-red-500 hover:text-red-400 p-2 remove-row-btn">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        
        $('#rows-container').append(html);
        updateRemoveButtons();
    });

    $(document).on('click', '.remove-row-btn', function() {
        $(this).closest('.row-item').remove();
        // We don't recalculate letters to avoid breaking user flow if they delete from middle
        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        const items = $('.row-item');
        if (items.length <= 1) {
            $('.remove-row-btn').prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
        } else {
            $('.remove-row-btn').prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
        }
    }
</script>
<?= $this->endSection() ?>
