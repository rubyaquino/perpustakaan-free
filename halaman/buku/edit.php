<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';

$id = $_GET['id'] ?? '';
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = '$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    header("Location: index.php");
    exit();
}
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="index.php" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-400 hover:text-blue-600 transition-all shadow-sm hover:shadow-md">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Edit Buku</h1>
            <p class="text-gray-500 text-sm">Perbarui informasi koleksi buku <span class="text-blue-600 font-bold">#<?php echo $row['id']; ?></span></p>
        </div>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-100/50 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fa-solid fa-pen-nib text-[12rem] -rotate-12"></i>
        </div>

        <form action="../../proses/proses_buku.php?aksi=edit" method="POST" class="space-y-8 relative">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <div class="grid grid-cols-1 gap-8">
                <div class="space-y-3">
                    <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Judul Koleksi</label>
                    <input type="text" name="judul" required value="<?php echo $row['judul']; ?>" 
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Penulis</label>
                        <input type="text" name="penulis" required value="<?php echo $row['penulis']; ?>" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Penerbit</label>
                        <input type="text" name="penerbit" required value="<?php echo $row['penerbit']; ?>" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" min="1900" max="<?php echo date('Y'); ?>" required value="<?php echo $row['tahun_terbit']; ?>"
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Jumlah Stok</label>
                        <input type="number" name="stok" min="0" required value="<?php echo $row['stok']; ?>"
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                    <i class="fa-solid fa-rotate text-lg"></i>
                    Perbarui Data Buku
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../komponen/footer.php'; ?>
