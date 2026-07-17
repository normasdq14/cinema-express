<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier Scanner - Cinema Express</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#E50914',
                        dark: '#141414',
                        darker: '#0a0a0a',
                        card: '#1e1e1e',
                    }
                }
            }
        }
    </script>
    
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-dark text-gray-200 font-sans antialiased h-screen flex flex-col">
    
    <!-- Minimal Topbar -->
    <header class="bg-card border-b border-zinc-800 px-6 py-4 flex justify-between items-center shrink-0 shadow-md">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded bg-primary flex items-center justify-center font-bold text-white">CX</div>
            <h1 class="text-xl font-bold text-white hidden sm:block">Cashier Station</h1>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-sm text-zinc-500">Kasir: <span class="font-semibold text-white"><?= session('userName') ?></span></span>
            <a href="<?= base_url('logout') ?>" class="text-red-500 hover:text-red-400"><i class="fa-solid fa-power-off"></i></a>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-grow overflow-hidden flex">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
