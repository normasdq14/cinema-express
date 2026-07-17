<?= $this->extend('layouts/owner') ?>
<?= $this->section('content') ?>

<?php $isEdit = $voucher !== null; ?>
<?php
    $validDaysArray = [];
    if ($isEdit && !empty($voucher->valid_days)) {
        $validDaysArray = json_decode($voucher->valid_days, true) ?? [];
    }
?>

<?php $this->section('header_actions') ?>
    <a href="<?= base_url('owner/vouchers') ?>"
       class="inline-flex items-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
<?php $this->endSection() ?>

<form action="<?= $isEdit ? base_url('owner/vouchers/update/'.$voucher->id) : base_url('owner/vouchers/store') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Voucher Details -->
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Voucher Details</h2>
                
                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Voucher Code <span class="text-primary">*</span></label>
                            <input type="text" name="code" value="<?= old('code', $voucher?->code ?? '') ?>"
                                   required placeholder="e.g. SUMMERPROMO24" minlength="4" maxlength="20"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors uppercase font-mono">
                            <p class="text-xs text-zinc-600 mt-1">Unique, alphanumeric, 4-20 characters.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Status</label>
                            <div class="flex gap-3 pt-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="active" <?= old('status', $voucher?->status ?? 'active') === 'active' ? 'checked' : '' ?> class="accent-primary w-4 h-4">
                                    <span class="text-sm text-green-400 font-medium">Active</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="inactive" <?= old('status', $voucher?->status ?? '') === 'inactive' ? 'checked' : '' ?> class="accent-primary w-4 h-4">
                                    <span class="text-sm text-zinc-600 font-medium">Inactive</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 mt-4">
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Voucher Type <span class="text-primary">*</span></label>
                        <select name="voucher_type" class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                            <option value="public_code" <?= old('voucher_type', $voucher?->voucher_type ?? 'public_code') === 'public_code' ? 'selected' : '' ?>>Public Code (No claim needed)</option>
                            <option value="claim_required" <?= old('voucher_type', $voucher?->voucher_type ?? '') === 'claim_required' ? 'selected' : '' ?>>Claim Required (Added to Wallet)</option>
                        </select>
                        <p class="text-xs text-zinc-600 mt-1">Public Code can be used directly at checkout.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Discount Type <span class="text-primary">*</span></label>
                            <select name="type" id="discount_type" required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                                <option value="nominal"    <?= old('type', $voucher?->type) === 'nominal'    ? 'selected' : '' ?>>Fixed Amount (Rp)</option>
                                <option value="percentage" <?= old('type', $voucher?->type) === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Discount Value <span class="text-primary">*</span></label>
                            <input type="number" name="discount_value" id="discount_value" value="<?= old('discount_value', isset($voucher) ? (float)$voucher->discount_value : '') ?>"
                                   required min="1" placeholder="e.g. 50000 or 20"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Max Discount (Rp)</label>
                            <input type="number" name="max_discount" id="max_discount" value="<?= old('max_discount', isset($voucher) ? (int)$voucher->max_discount : '') ?>"
                                   min="0" placeholder="Optional"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                            <p class="text-xs text-zinc-600 mt-1" id="max_discount_hint">Only applies to Percentage type.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-500 mb-1.5">Min Purchase (Rp)</label>
                            <input type="number" name="min_purchase" value="<?= old('min_purchase', isset($voucher) ? (int)$voucher->min_purchase : '') ?>"
                                   min="0" placeholder="Optional"
                                   class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage Limits & Validity -->
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Usage Limits & Validity</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Usage Limit (Checkout Quota)</label>
                        <input type="number" name="usage_limit" value="<?= old('usage_limit', $voucher?->usage_limit ?? '') ?>"
                               min="0" placeholder="Unlimited"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        <p class="text-xs text-zinc-600 mt-1">Total uses.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Claim Limit (Wallet Quota)</label>
                        <input type="number" name="claim_limit" value="<?= old('claim_limit', $voucher?->claim_limit ?? '') ?>"
                               min="0" placeholder="Unlimited"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        <p class="text-xs text-zinc-600 mt-1">Total claims allowed.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Usage Per User</label>
                        <input type="number" name="usage_per_user" value="<?= old('usage_per_user', $voucher?->usage_per_user ?? '') ?>"
                               min="1" placeholder="Unlimited"
                               class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary placeholder-zinc-500 transition-colors">
                        <p class="text-xs text-zinc-600 mt-1">e.g. 1 for one-time.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Start Date & Time <span class="text-primary">*</span></label>
                        <input type="datetime-local" name="start_date" value="<?= old('start_date', isset($voucher) ? date('Y-m-d\TH:i', strtotime($voucher->start_date)) : '') ?>"
                               required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">End Date & Time <span class="text-primary">*</span></label>
                        <input type="datetime-local" name="end_date" value="<?= old('end_date', isset($voucher) ? date('Y-m-d\TH:i', strtotime($voucher->end_date)) : '') ?>"
                               required class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-colors">
                    </div>
                </div>
            </div>

            <!-- Restrictions -->
            <div class="bg-card/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-zinc-800 rounded-xl p-6">
                <h2 class="text-base font-semibold text-white mb-5 pb-4 border-b border-zinc-800">Restrictions</h2>
                
                <div class="space-y-6">
                    <!-- Valid Days -->
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-3">Valid Days <span class="text-zinc-600 font-normal">(leave all unchecked = every day)</span></label>
                        <div class="flex flex-wrap gap-3">
                            <?php
                            $days = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday'];
                            foreach ($days as $abbr => $name):
                                $checked = in_array($abbr, $validDaysArray) ? 'checked' : '';
                            ?>
                                <label class="flex items-center gap-2 cursor-pointer bg-card border border-zinc-700 rounded-lg px-3 py-2 hover:border-primary/50 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/10">
                                    <input type="checkbox" name="valid_days[]" value="<?= $abbr ?>" <?= $checked ?> class="accent-primary w-4 h-4">
                                    <span class="text-sm text-zinc-500"><?= $name ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- First Booking Only -->
                    <div>
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="first_booking_only" value="1"
                                   <?= old('first_booking_only', $voucher?->first_booking_only ?? 0) ? 'checked' : '' ?>
                                   class="accent-primary w-4 h-4 mt-0.5">
                            <div>
                                <span class="text-sm font-medium text-zinc-500 block">First Booking Only</span>
                                <span class="text-xs text-zinc-600">Voucher can only be used by customers who have never booked before.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Movie Restriction -->
                    <div>
                        <label class="block text-sm font-medium text-zinc-500 mb-1.5">Specific Movie <span class="text-zinc-600 font-normal">(optional)</span></label>
                        <select name="movie_id" class="w-full px-3 py-2.5 bg-card border border-zinc-700 text-white text-sm rounded-lg focus:outline-none focus:ring-1 focus:ring-primary transition-colors">
                            <option value="">— All Movies —</option>
                            <?php foreach ($movies as $movie): ?>
                                <option value="<?= $movie->id ?>" <?= old('movie_id', $voucher?->movie_id) == $movie->id ? 'selected' : '' ?>>
                                    <?= esc($movie->title) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-zinc-600 mt-1">Restrict this voucher to a single movie only.</p>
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
                <?= $isEdit ? 'Save Changes' : 'Create Voucher' ?>
            </button>

            <?php if ($isEdit): ?>
            <a href="<?= base_url('owner/vouchers/' . $voucher->id) ?>"
               class="w-full inline-flex items-center justify-center gap-2 bg-card hover:bg-card border border-zinc-700 text-zinc-500 font-medium px-4 py-3 rounded-xl transition-colors">
                <i class="fa-solid fa-eye"></i> View Detail
            </a>
            <?php endif; ?>

            <!-- Quick Summary Card -->
            <div class="bg-card border border-zinc-800 rounded-xl p-5">
                <h3 class="text-sm font-semibold text-zinc-600 mb-4 uppercase tracking-wider">Validation Summary</h3>
                <ul class="space-y-2 text-xs text-zinc-600">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Status (active/inactive)</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Date range validity</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Global quota limit</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Minimum purchase</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Per-user usage limit</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> First booking only</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Valid days</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-green-500"></i> Specific movie</li>
                </ul>
            </div>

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
    toggleMaxDiscount();
</script>
<?= $this->endSection() ?>
