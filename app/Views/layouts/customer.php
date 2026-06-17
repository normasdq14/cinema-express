<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Express - <?= $this->renderSection('title') ?? 'Book Tickets' ?></title>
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
<body class="bg-darker text-gray-200 font-sans antialiased flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <?= $this->include('components/navbar') ?>

    <!-- Main Content -->
    <main class="flex-grow pt-20 pb-10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <?= $this->include('components/alert') ?>
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark py-8 border-t border-zinc-800">
        <div class="container mx-auto px-4 text-center text-zinc-500 text-sm">
            &copy; <?= date('Y') ?> Cinema Express. All rights reserved.
        </div>
    </footer>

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
            });
            
            $(document).click(function(event) {
                if (!$(event.target).closest('#cust-profile-btn, #cust-profile-dropdown').length) {
                    $('#cust-profile-dropdown').fadeOut(100);
                }
            });
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
