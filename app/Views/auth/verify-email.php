<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Cinema Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#E50914',
                        dark: '#141414',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-white font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-zinc-900 rounded-xl shadow-2xl border border-zinc-800 text-center">
        <h1 class="text-3xl font-bold text-primary tracking-tight">Cinema Express</h1>
        <p class="mt-2 text-lg text-zinc-300">Please Verify Your Email</p>
        <p class="text-sm text-zinc-400">
            We have sent a verification link to your email address. 
            Please check your inbox and click the link to activate your account.
        </p>
        <a href="<?= base_url('login') ?>" class="inline-block mt-4 text-primary hover:text-red-400 font-medium">Return to Login</a>
    </div>
</body>
</html>
