<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';

$id = $_GET['id'] ?? '';
$query = mysqli_query($koneksi, "SELECT t.*, b.judul, a.nama_lengkap 
                                FROM transaksi_peminjaman t 
                                JOIN buku b ON t.id_buku = b.id 
                                JOIN anggota a ON t.id_anggota = a.id 
                                WHERE t.id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: index.php");
    exit();
}

// Ambil nilai denda per hari dari pengaturan
$q_denda = mysqli_query($koneksi, "SELECT nilai_kunci FROM pengaturan WHERE nama_kunci = 'denda_per_hari'");
$r_denda = mysqli_fetch_assoc($q_denda);
$denda_per_hari = $r_denda['nilai_kunci'] ?? 0;
?>

<div class="max-w-2xl mx-auto space-y-6" x-data="{ 
    hari_terlambat: 0,
    denda_per_hari: <?php echo $denda_per_hari; ?>,
    get total_denda() {
        return this.hari_terlambat * this.denda_per_hari;
    },
    formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }
}">
    <div class="flex items-center gap-4">
        <a href="index.php" class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-gray-500 hover:text-blue-600 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Proses Pengembalian</h1>
            <p class="text-gray-500 text-sm">Hitung denda otomatis berdasarkan jumlah hari keterlambatan.</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-8">
        <!-- Info Transaksi -->
        <div class="grid grid-cols-2 gap-6 p-6 bg-gray-50 rounded-2xl border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <i class="fa-solid fa-calendar-check text-6xl"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Peminjam</p>
                <p class="text-sm font-bold text-gray-700"><?php echo $data['nama_lengkap']; ?></p>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Judul Buku</p>
                <p class="text-sm font-bold text-gray-700"><?php echo $data['judul']; ?></p>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Tanggal Pinjam</p>
                <p class="text-sm font-bold text-gray-700"><?php echo date('d M Y', strtotime($data['tanggal_pinjam'])); ?></p>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Batas Kembali</p>
                <p class="text-sm font-bold text-red-500"><?php echo date('d M Y', strtotime($data['batas_kembali'])); ?></p>
            </div>
        </div>

        <!-- Form Pengembalian -->
        <form action="../../proses/proses_transaksi.php?aksi=kembali" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-700 uppercase ml-1">Hari Terlambat</label>
                    <div class="relative">
                        <input type="number" name="hari_terlambat" min="0" x-model="hari_terlambat" required
                               class="w-full pl-4 pr-14 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-500/10 outline-none transition-all font-bold">
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 text-[10px] font-black uppercase tracking-widest">Hari</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-700 uppercase ml-1">Estimasi Denda</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">Rp</span>
                        <input type="text" readonly :value="new Intl.NumberFormat('id-ID').format(total_denda)"
                               class="w-full pl-11 pr-4 py-3.5 bg-gray-100 border border-gray-100 rounded-2xl outline-none font-bold text-red-500 cursor-not-allowed">
                        <input type="hidden" name="denda" :value="total_denda">
                    </div>
                </div>
            </div>

            <div class="p-4 bg-green-50 border border-green-100 rounded-2xl flex items-start gap-4">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-shield-check text-green-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-xs font-bold text-green-700 mb-0.5">Automasi Denda Aktif</p>
                    <p class="text-[10px] text-green-600 leading-relaxed">
                        Sistem menggunakan tarif denda <span class="font-bold" x-text="formatRupiah(denda_per_hari)"></span> per hari sesuai pengaturan. Stok buku akan otomatis dikembalikan ke koleksi.
                    </p>
                </div>
            </div>

            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-green-100 transition-all active:scale-95 flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                Selesaikan Pengembalian
            </button>
        </form>
    </div>
</div>

<?php include '../../komponen/footer.php'; ?>
