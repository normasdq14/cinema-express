<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - Admin Dashboard</title>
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
    
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #141414; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #52525b; }
        .transition-width { transition: width 0.3s ease; }
    </style>
    
    <?= $this->renderSection('head') ?>
</head>
<body class="bg-dark text-gray-200 font-sans antialiased overflow-hidden">
    
    <div class="flex h-screen w-full">
        <!-- Sidebar -->
        <?= $this->include('components/sidebar') ?>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden transition-all duration-300 relative" id="main-content">
            
            <!-- Topbar -->
            <?= $this->include('components/topbar') ?>

            <!-- Main Scrollable Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-card p-6">
                
                <?php
                ob_start();
                $this->renderSection('header_actions');
                $headerActions = ob_get_clean();
                ?>
                <?= $this->include('components/breadcrumb', ['header_actions' => $headerActions]) ?>
                
                <?= $this->include('components/alert') ?>

                <!-- Dynamic Content -->
                <?= $this->renderSection('content') ?>

            </main>

            <!-- Footer -->
            <?= $this->include('components/footer') ?>
        </div>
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
            $('#profile-btn').click(function(e) {
                e.stopPropagation();
                $('#notif-dropdown').fadeOut(100);
                $('#profile-dropdown').fadeToggle(100);
            });
            
            // Notification Dropdown
            $('#notif-btn').click(function(e) {
                e.stopPropagation();
                $('#profile-dropdown').fadeOut(100);
                $('#notif-dropdown').fadeToggle(100);
            });
            
            // Hide dropdown when clicking outside
            $(document).click(function(event) {
                if (!$(event.target).closest('#profile-btn, #profile-dropdown').length) {
                    $('#profile-dropdown').fadeOut(100);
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
