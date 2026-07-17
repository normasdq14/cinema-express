<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - Authentication</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#E50914',
                        dark: '#141414',
                        card: '#1e1e1e',
                    }
                }
            }
        }
    </script>
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-card text-gray-200 font-sans antialiased flex items-center justify-center min-h-screen relative overflow-hidden">
    
    <!-- Background Decoration -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('<?= base_url('images/auth-bg.png') ?>');"></div>
        <!-- Dark overlay to ensure card visibility -->
        <div class="absolute inset-0 bg-black/85 backdrop-blur-[2px]"></div>
    </div>

    <!-- Auth Card container -->
    <div class="z-10 w-full max-w-md p-8 m-4 bg-card/90 backdrop-blur-sm rounded-2xl shadow-2xl border border-zinc-800">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
            <p class="mt-2 text-sm text-zinc-500"><?= $this->renderSection('subtitle') ?></p>
        </div>

        <?= $this->include('components/alert') ?>
        
        <?= $this->renderSection('content') ?>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.alert = function(message) {
            Swal.fire({
                text: message,
                icon: 'info',
                background: '#1e1e1e',
                color: '#e4e4e7',
                confirmButtonColor: '#E50914',
                customClass: {
                    popup: 'border border-zinc-800 rounded-2xl shadow-2xl'
                }
            });
        };
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
