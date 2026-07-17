<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = $voucher !== null; ?>





<form action="<?= $isEdit ? base_url('admin/vouchers/update/'.$voucher->id) : base_url('admin/vouchers/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Voucher Details</h2>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Voucher Code <span class="text-primary">*</span></label>
                        <input type="text" name="code" value="<?= old('code', $voucher?->code ?? '') ?>"
                               required placeholder="e.g. SUMMERPROMO24" minlength="4" maxlength="20"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors uppercase font-mono">
                        <p class="text-xs text-zinc-600 mt-1">Must be unique, alphanumeric, 4-20 characters.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Discount Type <span class="text-primary">*</span></label>
                            <select name="type" id="discount_type" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                                <option value="nominal"    <?= old('type', $voucher?->type) === 'nominal'    ? 'selected' : '' ?>>Fixed Amount (Rp)</option>
                                <option value="percentage" <?= old('type', $voucher?->type) === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Discount Value <span class="text-primary">*</span></label>
                            <input type="number" name="discount_value" id="discount_value" value="<?= old('discount_value', isset($voucher) ? (float)$voucher->discount_value : '') ?>"
                                   required min="1" placeholder="e.g. 50000 or 20"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Max Discount (Rp)</label>
                            <input type="number" name="max_discount" id="max_discount" value="<?= old('max_discount', isset($voucher) ? (int)$voucher->max_discount : '') ?>"
                                   min="0" placeholder="Optional. e.g. 50000"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                            <p class="text-xs text-zinc-600 mt-1" id="max_discount_hint">Only applies to Percentage type.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Min Purchase (Rp)</label>
                            <input type="number" name="min_purchase" value="<?= old('min_purchase', isset($voucher) ? (int)$voucher->min_purchase : '') ?>"
                                   min="0" placeholder="Optional. e.g. 100000"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Usage Limits & Validity</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Usage Limit <span class="text-primary">*</span></label>
                        <input type="number" name="usage_limit" value="<?= old('usage_limit', $voucher?->usage_limit ?? '') ?>"
                               required min="1" placeholder="e.g. 100"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        <p class="text-xs text-zinc-600 mt-1">Total number of times this voucher can be used.</p>
                    </div>


                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Start Date & Time <span class="text-primary">*</span></label>
                        <input type="datetime-local" name="start_date" value="<?= old('start_date', isset($voucher) ? date('Y-m-d\TH:i', strtotime($voucher->start_date)) : '') ?>"
                               required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">End Date & Time <span class="text-primary">*</span></label>
                        <input type="datetime-local" name="end_date" value="<?= old('end_date', isset($voucher) ? date('Y-m-d\TH:i', strtotime($voucher->end_date)) : '') ?>"
                               required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <div class="bg-card border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Settings</h2>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Status <span class="text-primary">*</span></label>
                        <select name="status" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                            <option value="active" <?= old('status', $voucher?->status) === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $voucher?->status) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-1.5">Voucher Type <span class="text-primary">*</span></label>
                        <select name="voucher_type" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                            <option value="public_code" <?= old('voucher_type', $voucher?->voucher_type) === 'public_code' ? 'selected' : '' ?>>Public Code</option>
                            <option value="claim_required" <?= old('voucher_type', $voucher?->voucher_type) === 'claim_required' ? 'selected' : '' ?>>Claim Required</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Save -->
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-red-700 text-white font-medium px-4 py-3 rounded-xl shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $isEdit ? 'Save Changes' : 'Create Voucher' ?>
            </button>

        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleMaxDiscount() {
        const type = $('#discount_type').val();
        const maxInput = $('#max_discount');
        const hint = $('#max_discount_hint');
        
        if (type === 'percentage') {
            maxInput.prop('readonly', false).removeClass('bg-card cursor-not-allowed text-zinc-600').addClass('bg-card text-white');
            hint.removeClass('text-red-400 opacity-50').text('Maximum discount amount in Rupiah.');
        } else {
            maxInput.val('').prop('readonly', true).removeClass('bg-card text-white').addClass('bg-card cursor-not-allowed text-zinc-600');
            hint.addClass('text-red-400 opacity-50').text('Only applies to Percentage type.');
        }
    }

    $('#discount_type').change(toggleMaxDiscount);
    // Initial load
    toggleMaxDiscount();
</script>
<?= $this->endSection() ?>
