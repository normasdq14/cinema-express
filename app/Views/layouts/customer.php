<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - <?= $this->renderSection('title') ?? 'Book Tickets' ?></title>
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
                        darker: '#0a0a0a',
                        card: '#1e1e1e',
                    }
                }
            }
        }
    </script>
    
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-dark text-gray-200 font-sans antialiased flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <?= $this->include('components/navbar') ?>

    <!-- Main Content -->
    <main class="flex-grow pt-16">
        <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session('errors')): ?>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <?= $this->include('components/alert') ?>
        </div>
        <?php endif; ?>
        <?= $this->renderSection('full_width_content') ?>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <!-- Footer -->
    <footer class="bg-card pt-16 pb-8 border-t border-zinc-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <h2 class="text-2xl font-black text-transparent bg-clip-text bg-primary tracking-tighter uppercase italic mb-4">Cinema Express</h2>
                    <p class="text-zinc-500 text-sm leading-relaxed max-w-sm mb-6">Nikmati pengalaman sinematik magis dengan teknologi audiovisual terbaik, kursi nyaman, dan pelayanan premium.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-card border border-zinc-800 flex items-center justify-center text-zinc-500 hover:text-white hover:border-primary transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-card border border-zinc-800 flex items-center justify-center text-zinc-500 hover:text-white hover:border-primary transition-colors"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-card border border-zinc-800 flex items-center justify-center text-zinc-500 hover:text-white hover:border-primary transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-white font-bold mb-4 uppercase tracking-wider text-sm">Tautan Cepat</h3>
                    <ul class="space-y-3">
                        <li><a href="<?= base_url() ?>" class="text-zinc-600 hover:text-primary transition-colors text-sm">Beranda</a></li>
                        <li><a href="<?= base_url('movies') ?>" class="text-zinc-600 hover:text-primary transition-colors text-sm">Jelajahi Film</a></li>
                        <li><a href="<?= base_url('cinemas') ?>" class="text-zinc-600 hover:text-primary transition-colors text-sm">Lokasi Bioskop</a></li>
                        <li><a href="<?= base_url('promotions') ?>" class="text-zinc-600 hover:text-primary transition-colors text-sm">Promosi & Voucer</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-4 uppercase tracking-wider text-sm">Bantuan & Dukungan</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-zinc-600 hover:text-primary transition-colors text-sm">Tanya Jawab (FAQ)</a></li>
                        <li><a href="#" class="text-zinc-600 hover:text-primary transition-colors text-sm">Hubungi Kami</a></li>
                        <li><a href="#" class="text-zinc-600 hover:text-primary transition-colors text-sm">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-zinc-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-zinc-600 text-sm">
                    &copy; <?= date('Y') ?> Cinema Express. Hak cipta dilindungi undang-undang.
                </p>
            </div>
        </div>
    </footer>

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
    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-btn').click(function() {
                $('#mobile-menu').slideToggle(200);
            });
            
            // Profile Dropdown
            $('#cust-profile-btn').click(function() {
                $('#cust-profile-dropdown').fadeToggle(100);
                $('#notif-dropdown').fadeOut(100);
            });

            // Notification Dropdown
            $('#notif-btn').click(function() {
                $('#notif-dropdown').fadeToggle(100);
                $('#cust-profile-dropdown').fadeOut(100);
            });
            
            $(document).click(function(event) {
                if (!$(event.target).closest('#cust-profile-btn, #cust-profile-dropdown').length) {
                    $('#cust-profile-dropdown').fadeOut(100);
                }
                if (!$(event.target).closest('#notif-btn, #notif-dropdown').length) {
                    $('#notif-dropdown').fadeOut(100);
                }
            });
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
