<?php
require_once '../konfigurasi/database.php';

// Buat tabel jika belum ada
$sql = "CREATE TABLE IF NOT EXISTS pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kunci VARCHAR(50) UNIQUE,
    nilai_kunci VARCHAR(255)
) ENGINE=InnoDB";
mysqli_query($koneksi, $sql);

// Masukkan data default jika kosong
mysqli_query($koneksi, "INSERT IGNORE INTO pengaturan (nama_kunci, nilai_kunci) VALUES ('denda_per_hari', '1000')");

include '../komponen/header.php';

$query = mysqli_query($koneksi, "SELECT nilai_kunci FROM pengaturan WHERE nama_kunci = 'denda_per_hari'");
$data = mysqli_fetch_assoc($query);
$denda_sekarang = $data['nilai_kunci'] ?? '0';
?>

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
            <i class="fa-solid fa-gears text-xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengaturan Sistem</h1>
            <p class="text-gray-500 text-sm">Konfigurasi denda dan parameter perpustakaan lainnya.</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
        <form action="../proses/proses_pengaturan.php?aksi=denda" method="POST" class="space-y-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Denda Per Hari (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold">Rp</span>
                    <input type="number" name="denda_per_hari" required value="<?php echo $denda_sekarang; ?>" 
                           class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                </div>
                <p class="text-[10px] text-gray-400 mt-2 px-1">Nilai ini akan digunakan untuk menghitung denda secara otomatis pada proses pengembalian buku.</p>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../komponen/footer.php'; ?>
