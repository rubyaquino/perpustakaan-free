<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: halaman/beranda.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LibraSystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .bg-pattern {
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 h-screen font-sans" x-data="{ showPass: false }">
    
    <?php include 'komponen/notifikasi.php'; ?>

    <div class="flex h-full w-full overflow-hidden">
        <!-- Bagian Kiri: Gambar Library (Hanya muncul di Desktop) -->
        <div class="hidden lg:flex lg:w-3/5 bg-pattern relative flex-col justify-center px-20">
            <div class="absolute inset-0 bg-blue-900/40 backdrop-blur-[2px]"></div>
            <div class="relative z-10 text-white max-w-xl">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center mb-8 border border-white/30">
                    <i class="fa-solid fa-book-open-reader text-4xl"></i>
                </div>
                <h2 class="text-5xl font-black leading-tight mb-6">Kelola Perpustakaan Dengan Gaya Modern.</h2>
                <p class="text-xl text-blue-50 font-medium leading-relaxed opacity-90 mb-12">
                    Selamat datang di LibraSystem. Platform manajemen perpustakaan cerdas untuk pengalaman literasi yang lebih baik.
                </p>
            </div>
            <!-- Decorative badge -->
            <div class="absolute bottom-12 left-20 z-10 flex items-center gap-4 bg-white/10 backdrop-blur-xl p-4 rounded-2xl border border-white/20">
                <div class="flex -space-x-3">
                    <div class="w-8 h-8 rounded-full bg-blue-500 border-2 border-white"></div>
                    <div class="w-8 h-8 rounded-full bg-indigo-500 border-2 border-white"></div>
                    <div class="w-8 h-8 rounded-full bg-green-500 border-2 border-white"></div>
                </div>
                <span class="text-xs font-bold text-white tracking-wide">Trusted by 100+ Schools</span>
            </div>
        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="w-full lg:w-2/5 flex flex-col justify-center items-center p-8 sm:p-12 bg-white relative">
            <!-- Mobile Logo -->
            <div class="lg:hidden mb-8 text-center">
                <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white mx-auto shadow-lg shadow-blue-200 mb-4">
                    <i class="fa-solid fa-book-open-reader text-3xl"></i>
                </div>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">LibraSystem</h1>
            </div>

            <div class="w-full max-w-md">
                <div class="mb-10 hidden lg:block">
                    <h1 class="text-3xl font-black text-gray-800 tracking-tight mb-2">Selamat Datang Kembali</h1>
                    <p class="text-gray-400 font-medium">Silakan masuk untuk mengakses dashboard admin.</p>
                </div>

                <form action="proses/proses_login.php" method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Username</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" name="username" required placeholder="admin" 
                                   class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Password</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="••••••••" 
                                   class="w-full pl-12 pr-14 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                            
                            <!-- Toggle Password -->
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-5 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between px-1">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-xs font-bold text-gray-400 group-hover:text-gray-600 transition-colors">Ingat Sesi Ini</span>
                        </label>
                        <a href="lupa_password.php" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">Lupa Password?</a>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                        Masuk Sekarang
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-gray-400 text-[10px] uppercase tracking-[0.2em] font-black">
                        &copy; 2026 LibraSystem Native &bull; v2.0
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
