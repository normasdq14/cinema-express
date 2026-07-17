<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Registration Wizard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-2xl p-8 space-y-8 bg-card rounded-xl shadow-2xl border border-yellow-500/50">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-yellow-500 tracking-tight">Cinema Registration Wizard</h1>
            <p class="mt-2 text-sm text-zinc-600">Step 2: Complete your cinema profile to start selling tickets.</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')) : ?>
            <div class="bg-blue-500/10 border border-blue-500 text-blue-500 text-sm p-3 rounded-md">
                <?= session()->getFlashdata('info') ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="<?= base_url('owner/process-registration') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="cinema_name" class="block text-sm font-medium text-zinc-500">Cinema Name</label>
                    <input id="cinema_name" name="cinema_name" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('cinema_name') ?>">
                </div>

                <div>
                    <label for="company_name" class="block text-sm font-medium text-zinc-500">Legal Company Name</label>
                    <input id="company_name" name="company_name" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('company_name') ?>">
                </div>

                <div>
                    <label for="business_license" class="block text-sm font-medium text-zinc-500">Business License Number</label>
                    <input id="business_license" name="business_license" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('business_license') ?>">
                </div>

                <div>
                    <label for="tax_number" class="block text-sm font-medium text-zinc-500">Tax Number (NPWP)</label>
                    <input id="tax_number" name="tax_number" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('tax_number') ?>">
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-zinc-500">Cinema Phone Number</label>
                    <input id="contact_phone" name="contact_phone" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('contact_phone') ?>">
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-zinc-500">City</label>
                    <input id="city" name="city" type="text" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500" value="<?= old('city') ?>">
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-zinc-500">Full Address</label>
                    <textarea id="address" name="address" rows="3" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500"><?= old('address') ?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="legal_document" class="block text-sm font-medium text-zinc-500">Legal Document (PDF/ZIP)</label>
                    <input id="legal_document" name="legal_document" type="file" accept=".pdf,.zip" required class="mt-1 block w-full px-3 py-2 bg-card border border-zinc-700 rounded-md text-white focus:ring-yellow-500">
                    <p class="text-xs text-zinc-600 mt-1">Upload a combined PDF or ZIP containing your NIB, NPWP, and Business License.</p>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 mt-6 border border-transparent rounded-md shadow-sm text-sm font-medium text-zinc-900 bg-yellow-500 hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-yellow-500 transition-colors">
                Submit for Verification
            </button>
        </form>
    </div>
</body>
</html>
