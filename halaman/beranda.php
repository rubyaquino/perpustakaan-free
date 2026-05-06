<?php
require_once '../konfigurasi/database.php';

// Ambil statistik sederhana
$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota"))['total'];
$total_pinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi_peminjaman WHERE status = 'Dipinjam'"))['total'];

include '../komponen/header.php';
?>

<div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)" x-show="loaded" 
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="space-y-8">
    
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Halo, Administrator! 👋</h1>
            <p class="text-gray-500 mt-1">Selamat datang kembali di dashboard kendali perpustakaan Anda.</p>
        </div>
        <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Tanggal Hari Ini</p>
                <p class="text-sm font-semibold text-gray-700"><?php echo date('d F Y'); ?></p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Koleksi Buku</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $total_buku; ?></h3>
                </div>
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-book-bookmark text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-blue-600 font-semibold bg-blue-50 w-fit px-2 py-1 rounded-full">
                <i class="fa-solid fa-arrow-up mr-1"></i> +2 buku baru minggu ini
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Anggota Terdaftar</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $total_anggota; ?></h3>
                </div>
                <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-user-group text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-purple-600 font-semibold bg-purple-50 w-fit px-2 py-1 rounded-full">
                <i class="fa-solid fa-check mr-1"></i> Semua akun aktif
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1"><?php echo $total_pinjam; ?></h3>
                </div>
                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-orange-600 font-semibold bg-orange-50 w-fit px-2 py-1 rounded-full">
                <i class="fa-solid fa-bolt mr-1"></i> Perlu tindak lanjut
            </div>
        </div>
    </div>

    <!-- Charts & Lists -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Chart Section -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-lg font-bold text-gray-800">Statistik Peminjaman Bulanan</h4>
                <select class="bg-gray-50 border-none text-xs font-bold text-gray-500 rounded-lg px-3 py-2 outline-none">
                    <option>Tahun 2026</option>
                </select>
            </div>
            <canvas id="peminjamanChart" height="200"></canvas>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col">
            <h4 class="text-lg font-bold text-gray-800 mb-6">Peminjaman Terbaru</h4>
            <div class="space-y-6 flex-1">
                <?php
                $q_terbaru = mysqli_query($koneksi, "SELECT t.*, b.judul, a.nama_lengkap 
                                                    FROM transaksi_peminjaman t 
                                                    JOIN buku b ON t.id_buku = b.id 
                                                    JOIN anggota a ON t.id_anggota = a.id 
                                                    ORDER BY t.tanggal_pinjam DESC LIMIT 3");
                if (mysqli_num_rows($q_terbaru) > 0):
                    while($row = mysqli_fetch_assoc($q_terbaru)):
                ?>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 shrink-0">
                        <i class="fa-solid fa-exchange"></i>
                    </div>
                    <div class="flex-1 border-b border-gray-50 pb-4">
                        <p class="text-sm font-bold text-gray-800"><?php echo $row['nama_lengkap']; ?></p>
                        <p class="text-xs text-gray-500 mt-0.5">Meminjam buku <span class="font-semibold text-gray-700">"<?php echo $row['judul']; ?>"</span></p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-[10px] text-gray-400 font-medium italic"><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo $row['status'] == 'Dipinjam' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="flex flex-col items-center justify-center py-10 opacity-30">
                    <i class="fa-solid fa-folder-open text-5xl mb-3"></i>
                    <p class="text-sm">Belum ada aktivitas</p>
                </div>
                <?php endif; ?>
            </div>
            <a href="transaksi/index.php" class="mt-6 text-center text-sm font-bold text-blue-600 hover:text-blue-700 transition-colors">
                Lihat Semua Transaksi <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('peminjamanChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#3b82f6',
                    borderWidth: 3,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>

<?php include '../komponen/footer.php'; ?>
