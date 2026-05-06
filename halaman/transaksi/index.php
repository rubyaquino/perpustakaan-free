<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';

$query = mysqli_query($koneksi, "SELECT t.*, b.judul, a.nama_lengkap 
                                FROM transaksi_peminjaman t 
                                JOIN buku b ON t.id_buku = b.id 
                                JOIN anggota a ON t.id_anggota = a.id 
                                ORDER BY t.status ASC, t.tanggal_pinjam DESC");
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Transaksi Peminjaman</h1>
            <p class="text-gray-500 text-sm">Pantau buku yang dipinjam dan kelola pengembalian.</p>
        </div>
        <a href="pinjam.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl flex items-center gap-2 transition-colors shadow-lg shadow-indigo-200">
            <i class="fa-solid fa-hand-holding-hand"></i>
            <span>Pinjam Buku Baru</span>
        </a>
    </div>

    <!-- Info Banner -->
    <div class="bg-blue-50 border border-blue-100 p-4 rounded-2xl flex items-center gap-4 text-blue-700 shadow-sm">
        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center shrink-0">
            <i class="fa-solid fa-info-circle"></i>
        </div>
        <p class="text-sm">
            <span class="font-bold">Tips:</span> Masukkan hari keterlambatan dan denda secara manual saat memproses pengembalian buku.
        </p>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Peminjam</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Batas Kembali</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Status / Denda</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-800"><?php echo $row['nama_lengkap']; ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo $row['judul']; ?></td>
                            <td class="px-6 py-4 text-center text-xs text-gray-500 font-medium"><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td class="px-6 py-4 text-center text-xs text-red-500 font-bold"><?php echo date('d/m/Y', strtotime($row['batas_kembali'])); ?></td>
                            <td class="px-6 py-4 text-center">
                                <?php if ($row['status'] == 'Dipinjam'): ?>
                                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Dipinjam</span>
                                <?php else: ?>
                                    <div class="flex flex-col items-center">
                                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Kembali</span>
                                        <?php if ($row['denda'] > 0): ?>
                                            <span class="text-[10px] text-red-500 font-bold mt-1 italic">Denda: Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <?php if ($row['status'] == 'Dipinjam'): ?>
                                    <a href="kembali.php?id=<?php echo $row['id']; ?>" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition-all shadow-md shadow-green-100">
                                        Kembalikan
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400 italic">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center opacity-40">
                                <i class="fa-solid fa-receipt text-5xl mb-3 block"></i>
                                <p>Belum ada transaksi.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../komponen/footer.php'; ?>
