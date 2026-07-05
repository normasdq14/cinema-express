<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
</head>
<body class="bg-card text-white font-sans antialiased flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-lg p-8 bg-card rounded-xl shadow-2xl border border-zinc-800">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-4 text-primary text-2xl shadow-[0_0_15px_rgba(229,9,20,0.3)]">
                <i class="fa-solid fa-handshake"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Staff Invitation</h1>
            <p class="mt-2 text-zinc-600">You have been invited to join a cinema team.</p>
        </div>

        <div class="bg-card rounded-lg p-6 mb-8 border border-zinc-700">
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-1/3 text-sm text-zinc-600 font-medium">Cinema</div>
                    <div class="w-2/3 text-sm text-white font-bold"><?= esc($invitation->cinema_name) ?></div>
                </div>
                <div class="flex items-start">
                    <div class="w-1/3 text-sm text-zinc-600 font-medium">Role</div>
                    <div class="w-2/3 text-sm text-white capitalize"><?= esc(str_replace('_', ' ', $invitation->role)) ?></div>
                </div>
                <div class="flex items-start">
                    <div class="w-1/3 text-sm text-zinc-600 font-medium">Department</div>
                    <div class="w-2/3 text-sm text-white"><?= esc($invitation->department) ?></div>
                </div>
                <div class="flex items-start">
                    <div class="w-1/3 text-sm text-zinc-600 font-medium">Account</div>
                    <div class="w-2/3 text-sm text-white"><?= esc($invitation->email) ?></div>
                </div>
            </div>
        </div>

        <form action="<?= base_url('invitation/process') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($invitation->invitation_token) ?>">
            
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-900 focus:ring-primary transition-colors items-center gap-2">
                <i class="fa-solid fa-check"></i> Accept Invitation
            </button>
            
            <div class="text-center mt-4">
                <a href="<?= base_url('logout') ?>" class="text-xs text-zinc-600 hover:text-white transition-colors">
                    Not you? Logout and switch account
                </a>
            </div>
        </form>

    </div>
</body>
</html>
