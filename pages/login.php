<?php
// pages/login.php
session_start();
require_once '../config/database.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

 $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan Password tidak boleh kosong!";
    } else {
        // Cari user berdasarkan email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'Aktif'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verifikasi password (password_verify untuk hash yang kita buat di SQL tadi)
        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Abbasy Digital Printing</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'abbasy-bg': '#0f172a',      // Slate 900
                        'abbasy-card': '#1e293b',    // Slate 800
                        'abbasy-blue': '#3b82f6',    // Blue 500
                        'abbasy-blue-hover': '#2563eb' // Blue 600
                    },
                    fontFamily: {
                        'jakarta': ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Animasi sederhana untuk form */
        .login-card {
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-abbasy-bg min-h-screen flex items-center justify-center p-4">

    <!-- Container Login Split Screen -->
    <div class="flex w-full max-w-4xl rounded-2xl overflow-hidden shadow-2xl border border-slate-700/50">
        
        <!-- Sisi Kiri: Branding Area -->
        <div class="hidden md:flex flex-col justify-center items-center w-1/2 bg-abbasy-card p-10 relative overflow-hidden">
            <!-- Abstract Background Elements -->
            <div class="absolute top-0 left-0 w-32 h-32 bg-abbasy-blue/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-0 w-40 h-40 bg-blue-900/40 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 text-center">
    <!-- Tambahkan tag img untuk logo -->
    <img src="/abbasy_stok/assets/img/logo.png" alt="Logo Abbasy" class="w-23 h-23 object-contain mx-auto mb-6 drop-shadow-lg">
    <h1 class="text-3xl font-bold text-white mb-2">Abbasy</h1>
                <h2 class="text-xl font-semibold text-slate-300 mb-4">Digital Printing</h2>
                <p class="text-slate-400 text-sm leading-relaxed">Sistem Manajemen Stok Cerdas & Terintegrasi</p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="w-full md:w-1/2 bg-slate-900 p-8 md:p-12 login-card">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white">Masuk ke Akun Anda</h2>
                <p class="text-slate-400 text-sm mt-2">Silakan masukkan kredensial untuk mengakses sistem</p>
            </div>

            <!-- Notifikasi Error -->
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="text-sm"><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <!-- Input Email -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-slate-500"></i>
                        </div>
                        <input type="email" name="email" required
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:border-abbasy-blue focus:ring-1 focus:ring-abbasy-blue transition-colors"
                            placeholder="admin@abbasy.com">
                    </div>
                </div>

                <!-- Input Password -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-slate-500"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full bg-slate-800 border border-slate-700 text-white rounded-lg pl-10 pr-10 py-3 focus:outline-none focus:border-abbasy-blue focus:ring-1 focus:ring-abbasy-blue transition-colors"
                            placeholder="Masukkan password">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-300">
                            <i id="eye-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Tombol Login -->
                <button type="submit" 
                    class="w-full bg-abbasy-blue hover:bg-abbasy-blue-hover text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40 mb-4">
                    MASUK
                </button>
            </form>

            <p class="text-center text-slate-500 text-xs mt-8">&copy; 2026 Abbasy Digital Printing. All rights reserved.</p>
        </div>
    </div>

    <!-- Script Ikon Mata (Show/Hide Password) -->
    <script>
        function togglePassword() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>