<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="index.php" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-400 hover:text-blue-600 transition-all shadow-sm hover:shadow-md">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Tambah Buku</h1>
            <p class="text-gray-500 text-sm">Lengkapi detail koleksi buku baru Anda.</p>
        </div>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-100/50 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fa-solid fa-book-medical text-[12rem] -rotate-12"></i>
        </div>

        <form action="../../proses/proses_buku.php?aksi=tambah" method="POST" class="space-y-8 relative">
            <div class="grid grid-cols-1 gap-8">
                <div class="space-y-3">
                    <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Judul Koleksi</label>
                    <input type="text" name="judul" required placeholder="Contoh: Pemrograman Web Modern" 
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700 placeholder:font-normal placeholder:text-gray-300">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Penulis</label>
                        <input type="text" name="penulis" required placeholder="Nama Penulis" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700 placeholder:font-normal placeholder:text-gray-300">
                    </div>
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Penerbit</label>
                        <input type="text" name="penerbit" required placeholder="Nama Penerbit" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700 placeholder:font-normal placeholder:text-gray-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" min="1900" max="<?php echo date('Y'); ?>" required value="<?php echo date('Y'); ?>"
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                    <div class="space-y-3">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Jumlah Stok</label>
                        <input type="number" name="stok" min="1" required placeholder="0"
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-gray-700">
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                    <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
                    Simpan Koleksi Buku
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../komponen/footer.php'; ?>
