<?php
// Deteksi kedalaman folder untuk path yang dinamis
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$is_subfolder = ($current_dir == 'buku' || $current_dir == 'anggota' || $current_dir == 'transaksi');

if ($is_subfolder) {
    require_once '../../konfigurasi/fungsi_keamanan.php';
    proteksi_halaman_dalam();
} else {
    require_once '../konfigurasi/fungsi_keamanan.php';
    proteksi_halaman();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraSystem | Perpustakaan Modern</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-item-active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0) 100%);
            border-left: 4px solid #3b82f6;
            color: #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-900" x-data="{ sidebarOpen: true }">
    <?php include 'notifikasi.php'; ?>
    <div class="min-h-screen flex">
        <!-- Sidebar dimuat di sini -->
        <?php include 'sidebar.php'; ?>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col transition-all duration-300" :class="sidebarOpen ? 'ml-64' : 'ml-20'">
            <!-- Top Navbar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-gray-100 text-gray-600 transition-colors">
                        <i class="fa-solid fa-bars-staggered text-xl"></i>
                    </button>
                    <h2 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent hidden md:block">
                        Perpustakaan Kita
                    </h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-sm font-semibold text-gray-700"><?php echo $_SESSION['admin_nama']; ?></span>
                        <span class="text-xs text-green-500 flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            Online
                        </span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 border border-blue-200 shadow-sm">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-6">
