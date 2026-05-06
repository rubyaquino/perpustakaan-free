<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';

$buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE stok > 0");
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");

// Ambil semua buku untuk pilihan dinamis
$daftar_buku = [];
while($b = mysqli_fetch_assoc($buku)) {
    $daftar_buku[] = $b;
}
?>

<div class="max-w-4xl mx-auto space-y-6" x-data="{ 
    items: [{ id_buku: '' }],
    addBook() { this.items.push({ id_buku: '' }) },
    removeBook(index) { if(this.items.length > 1) this.items.splice(index, 1) }
}">
    <div class="flex items-center gap-4">
        <a href="index.php" class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-gray-500 hover:text-blue-600 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pinjam Buku Baru</h1>
            <p class="text-gray-500 text-sm">Pilih anggota dan satu atau lebih buku yang ingin dipinjam.</p>
        </div>
    </div>

    <form action="../../proses/proses_transaksi.php?aksi=pinjam" method="POST" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sisi Kiri: Anggota & Tanggal -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest">Informasi Utama</h3>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase ml-1">Nama Anggota</label>
                        <select name="id_anggota" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-sm">
                            <option value="">-- Pilih Anggota --</option>
                            <?php foreach($anggota as $a): ?>
                                <option value="<?php echo $a['id']; ?>"><?php echo $a['nama_lengkap']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase ml-1">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" required value="<?php echo date('Y-m-d'); ?>"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-sm">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-700 uppercase ml-1">Batas Kembali</label>
                        <input type="date" name="batas_kembali" required value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center gap-3">
                    <i class="fa-solid fa-check-double text-lg"></i>
                    Proses Peminjaman
                </button>
            </div>

            <!-- Sisi Kanan: Daftar Buku -->
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest">Koleksi Buku</h3>
                    <button type="button" @click="addBook()" class="text-xs font-bold text-indigo-600 hover:bg-indigo-50 px-3 py-1.5 rounded-lg transition-colors border border-indigo-100">
                        <i class="fa-solid fa-plus mr-1"></i> Tambah Baris
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-center gap-3 group">
                            <div class="flex-1 relative">
                                <span class="absolute -left-2 -top-2 w-5 h-5 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-400 border border-white" x-text="index + 1"></span>
                                <select name="id_buku[]" required class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-sm appearance-none">
                                    <option value="">-- Pilih Buku --</option>
                                    <?php foreach($daftar_buku as $b): ?>
                                        <option value="<?php echo $b['id']; ?>"><?php echo $b['judul']; ?> (Stok: <?php echo $b['stok']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-indigo-500">
                                    <i class="fa-solid fa-book-open text-xs"></i>
                                </div>
                            </div>
                            <button type="button" @click="removeBook(index)" x-show="items.length > 1" class="p-3 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-xl transition-all">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="p-4 bg-gray-50 rounded-2xl border border-dashed border-gray-200 flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-indigo-500 mt-1"></i>
                    <p class="text-[11px] text-gray-500 leading-relaxed">
                        Anda dapat meminjam beberapa buku sekaligus dalam satu transaksi. Stok buku akan dikurangi secara otomatis setelah dikonfirmasi.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include '../../komponen/footer.php'; ?>
