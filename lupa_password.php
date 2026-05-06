<?php
session_start();
require_once 'konfigurasi/database.php';

$step = $_GET['step'] ?? '1';
$username = $_SESSION['reset_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | LibraSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .bg-pattern {
            background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 h-screen font-sans" x-data="{ showPass: false }">
    
    <?php include 'komponen/notifikasi.php'; ?>

    <div class="flex h-full w-full overflow-hidden">
        <!-- Bagian Kiri: Gambar -->
        <div class="hidden lg:flex lg:w-3/5 bg-pattern relative flex-col justify-center px-20">
            <div class="absolute inset-0 bg-indigo-900/60 backdrop-blur-[2px]"></div>
            <div class="relative z-10 text-white max-w-xl">
                <a href="login.php" class="inline-flex items-center gap-2 text-blue-200 hover:text-white transition-colors mb-12 font-bold uppercase tracking-widest text-xs">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali Ke Login
                </a>
                <h2 class="text-5xl font-black leading-tight mb-6">Jangan Khawatir, Akses Anda Aman.</h2>
                <p class="text-xl text-blue-50 font-medium leading-relaxed opacity-90">
                    Sistem pemulihan mandiri kami membantu Anda kembali mengelola perpustakaan dengan cepat dan aman.
                </p>
            </div>
        </div>

        <!-- Bagian Kanan: Form -->
        <div class="w-full lg:w-2/5 flex flex-col justify-center items-center p-8 sm:p-12 bg-white relative">
            <div class="w-full max-w-md">
                
                <?php if ($step == '1'): ?>
                    <!-- Step 1: Identifikasi Username & Nama Lengkap -->
                    <div class="mb-10">
                        <h1 class="text-3xl font-black text-gray-800 tracking-tight mb-2">Verifikasi Akun</h1>
                        <p class="text-gray-400 font-medium text-sm">Masukkan username dan nama lengkap Anda untuk verifikasi identitas.</p>
                    </div>

                    <form action="proses/proses_lupa_password.php?aksi=verifikasi" method="POST" class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Username Admin</label>
                            <input type="text" name="username" required placeholder="admin" 
                                   class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap (Sesuai Profil)</label>
                            <input type="text" name="nama_lengkap" required placeholder="Nama Lengkap Anda" 
                                   class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                            Verifikasi Identitas
                            <i class="fa-solid fa-shield-check text-lg"></i>
                        </button>
                    </form>

                <?php elseif ($step == '2' && !empty($username)): ?>
                    <!-- Step 2: Input Password Baru -->
                    <div class="mb-10">
                        <h1 class="text-3xl font-black text-gray-800 tracking-tight mb-2">Ganti Password</h1>
                        <p class="text-gray-400 font-medium text-sm">Identitas terverifikasi. Silakan masukkan password baru untuk admin <span class="text-blue-600 font-bold">@<?php echo $username; ?></span>.</p>
                    </div>

                    <form action="proses/proses_lupa_password.php?aksi=reset" method="POST" class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Password Baru</label>
                            <div class="relative group">
                                <input :type="showPass ? 'text' : 'password'" name="password_baru" required placeholder="••••••••" 
                                       class="w-full pl-6 pr-14 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                                <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-5 flex items-center text-gray-400 hover:text-blue-600">
                                    <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Konfirmasi Password Baru</label>
                            <input :type="showPass ? 'text' : 'password'" name="konfirmasi_password" required placeholder="••••••••" 
                                   class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-green-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                            Perbarui Password
                            <i class="fa-solid fa-circle-check text-lg"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <script>window.location.href = 'lupa_password.php';</script>
                <?php endif; ?>

                <div class="mt-12 text-center lg:text-left">
                    <a href="login.php" class="text-xs font-bold text-gray-400 hover:text-blue-600 transition-colors">
                        Sudah ingat password? <span class="text-blue-600">Masuk di sini</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
