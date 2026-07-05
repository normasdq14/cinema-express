<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - Admin Dashboard</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="<?= base_url('assets/js/tailwind.config.js') ?>"></script>
    
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .transition-width { transition: width 0.3s ease; }
        
        @keyframes drift {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(40px, -60px) scale(1.1); }
            66% { transform: translate(-30px, 30px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        @keyframes drift-reverse {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(-50px, 40px) scale(1.15); }
            66% { transform: translate(40px, -20px) scale(0.85); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-drift { animation: drift 5s infinite alternate ease-in-out; }
        .animate-drift-slow { animation: drift-reverse 6s infinite alternate ease-in-out; }
        .animate-drift-fast { animation: drift 4s infinite alternate ease-in-out; }
    </style>
    
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-card text-white font-sans antialiased overflow-hidden relative">
    
    <!-- Background Overlay (Minimalist Light) -->
    <!-- Background -->
    <div class="fixed inset-0 bg-card z-0 pointer-events-none"></div>

    <div class="flex h-screen w-full relative z-10">
        <!-- Sidebar -->
        <?= $this->include('components/owner_sidebar') ?>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden transition-all duration-300 relative" id="main-content">
            
            <!-- Topbar -->
            <?= $this->include('components/topbar') ?>

            <!-- Main Scrollable Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-transparent p-6">
                
                <?= $this->include('components/breadcrumb') ?>
                
                <?= $this->include('components/alert') ?>

                <!-- Dynamic Content -->
                <?= $this->renderSection('content') ?>

            </main>

            <!-- Footer -->
            <?= $this->include('components/footer') ?>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Sidebar Toggle Logic
            $('#sidebar-toggle').click(function() {
                $('#sidebar').toggleClass('-translate-x-full');
            });
            
            // Submenu Toggle
            $('.submenu-toggle').click(function(e) {
                e.preventDefault();
                $(this).next('.submenu').slideToggle(200);
                $(this).find('.fa-chevron-down').toggleClass('rotate-180');
            });

            // Profile Dropdown
            $('#profile-btn').click(function() {
                $('#profile-dropdown').fadeToggle(100);
            });
            
            // Hide dropdown when clicking outside
            $(document).click(function(event) {
                if (!$(event.target).closest('#profile-btn, #profile-dropdown').length) {
                    $('#profile-dropdown').fadeOut(100);
                }
            });
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
