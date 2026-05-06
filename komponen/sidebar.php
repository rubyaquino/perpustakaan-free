<!-- Sidebar -->
<aside class="fixed left-0 top-0 h-full bg-white border-r border-gray-200 transition-all duration-300 z-40 overflow-y-auto overflow-x-hidden" 
       :class="sidebarOpen ? 'w-64' : 'w-20'">
    
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-gray-100">
        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white shrink-0">
            <i class="fa-solid fa-book-open-reader"></i>
        </div>
        <span class="ml-3 font-bold text-xl text-gray-800 transition-opacity duration-300"
              :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">LibraSystem</span>
    </div>

    <!-- Menu -->
    <nav class="mt-6 px-3 space-y-2">
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        
        // Tentukan base path berdasarkan kedalaman folder
        $base_url = ($current_dir == 'buku' || $current_dir == 'anggota' || $current_dir == 'transaksi') ? '../../' : '../';

        function isActive($page, $active_page, $dir = '', $active_dir = '') {
            if ($dir !== '') {
                return ($page == $active_page && $dir == $active_dir) ? 'sidebar-item-active' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600';
            }
            return ($page == $active_page) ? 'sidebar-item-active' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-600';
        }
        ?>

        <a href="<?= $base_url ?>halaman/beranda.php" class="flex items-center px-3 py-3 rounded-xl transition-all group <?= isActive('beranda.php', $current_page) ?>">
            <div class="w-8 flex justify-center shrink-0">
                <i class="fa-solid fa-house text-lg"></i>
            </div>
            <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Beranda</span>
        </a>

        <div class="pt-4 pb-2 px-3 text-[10px] uppercase font-bold text-gray-400 tracking-wider" :class="sidebarOpen ? 'block' : 'hidden'">
            Master Data
        </div>

        <a href="<?= $base_url ?>halaman/buku/index.php" class="flex items-center px-3 py-3 rounded-xl transition-all group <?= isActive('index.php', $current_page, 'buku', $current_dir) ?>">
            <div class="w-8 flex justify-center shrink-0">
                <i class="fa-solid fa-book text-lg"></i>
            </div>
            <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Data Buku</span>
        </a>

        <a href="<?= $base_url ?>halaman/anggota/index.php" class="flex items-center px-3 py-3 rounded-xl transition-all group <?= isActive('index.php', $current_page, 'anggota', $current_dir) ?>">
            <div class="w-8 flex justify-center shrink-0">
                <i class="fa-solid fa-users text-lg"></i>
            </div>
            <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Data Anggota</span>
        </a>

        <div class="pt-4 pb-2 px-3 text-[10px] uppercase font-bold text-gray-400 tracking-wider" :class="sidebarOpen ? 'block' : 'hidden'">
            Transaksi
        </div>

        <a href="<?= $base_url ?>halaman/transaksi/index.php" class="flex items-center px-3 py-3 rounded-xl transition-all group <?= isActive('index.php', $current_page, 'transaksi', $current_dir) ?>">
            <div class="w-8 flex justify-center shrink-0">
                <i class="fa-solid fa-hand-holding-hand text-lg"></i>
            </div>
            <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Peminjaman</span>
        </a>

        <div class="pt-4 pb-2 px-3 text-[10px] uppercase font-bold text-gray-400 tracking-wider" :class="sidebarOpen ? 'block' : 'hidden'">
            Sistem
        </div>

        <a href="<?= $base_url ?>halaman/pengaturan.php" class="flex items-center px-3 py-3 rounded-xl transition-all group <?= isActive('pengaturan.php', $current_page) ?>">
            <div class="w-8 flex justify-center shrink-0">
                <i class="fa-solid fa-gears text-lg"></i>
            </div>
            <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Pengaturan</span>
        </a>

        <div class="pt-10">
            <a href="<?= $base_url ?>proses/proses_logout.php" class="flex items-center px-3 py-3 rounded-xl text-red-500 hover:bg-red-50 transition-all group">
                <div class="w-8 flex justify-center shrink-0">
                    <i class="fa-solid fa-right-from-bracket text-lg"></i>
                </div>
                <span class="ml-3 font-medium transition-all duration-300" :class="sidebarOpen ? 'opacity-100' : 'opacity-0 w-0'">Keluar</span>
            </a>
        </div>
    </nav>
</aside>
