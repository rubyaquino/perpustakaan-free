<?php
require_once '../../konfigurasi/database.php';
include '../../komponen/header.php';

$cari = $_GET['cari'] ?? '';
$query_str = "SELECT * FROM anggota";
if ($cari != '') {
    $query_str .= " WHERE nama_lengkap LIKE '%$cari%' OR email LIKE '%$cari%' OR nomor_telepon LIKE '%$cari%'";
}
$query_str .= " ORDER BY id DESC";
$query = mysqli_query($koneksi, $query_str);
?>

<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Anggota</h1>
            <p class="text-gray-500 text-sm">Kelola data pembaca dan pelanggan perpustakaan.</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Search Bar -->
            <form action="" method="GET" class="relative group">
                <input type="text" name="cari" value="<?php echo $cari; ?>" placeholder="Cari nama/email..." 
                       class="pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none transition-all w-64 group-hover:border-gray-300 shadow-sm">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
            </form>
            <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl flex items-center gap-2 transition-all shadow-lg shadow-blue-200 active:scale-95">
                <i class="fa-solid fa-user-plus text-xs"></i>
                <span class="text-sm font-bold tracking-tight">Tambah Anggota</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xs">
                                        <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                    </div>
                                    <p class="font-bold text-gray-800"><?php echo $row['nama_lengkap']; ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs font-medium text-gray-700"><?php echo $row['email']; ?></p>
                                <p class="text-[10px] text-gray-400 mt-1"><?php echo $row['nomor_telepon']; ?></p>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 max-w-xs truncate"><?php echo $row['alamat']; ?></td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $row['id']; ?>)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center opacity-40">
                                <i class="fa-solid fa-users-slash text-5xl mb-3 block"></i>
                                <p>Belum ada anggota.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Anggota?',
            text: "Data anggota yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            borderRadius: '1.5rem',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl font-bold px-6 py-3',
                cancelButton: 'rounded-xl font-bold px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../../proses/proses_anggota.php?aksi=hapus&id=' + id;
            }
        })
    }
</script>

<?php include '../../komponen/footer.php'; ?>
