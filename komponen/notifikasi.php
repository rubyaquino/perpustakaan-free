<!-- Toast Notification System -->
<div x-data="{ 
    show: false, 
    message: '', 
    type: 'success',
    init() {
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');
        
        const messages = {
            'berhasil_tambah': { text: 'Data berhasil ditambahkan!', type: 'success' },
            'berhasil_edit': { text: 'Data berhasil diperbarui!', type: 'success' },
            'berhasil_hapus': { text: 'Data berhasil dihapus!', type: 'success' },
            'berhasil_pinjam': { text: 'Buku berhasil dipinjam!', type: 'success' },
            'berhasil_kembali': { text: 'Buku telah dikembalikan!', type: 'success' },
            'berhasil_login': { text: 'Selamat datang kembali!', type: 'success' },
            'berhasil_logout': { text: 'Berhasil keluar dari sistem.', type: 'success' },
            'berhasil_pengaturan': { text: 'Pengaturan berhasil disimpan!', type: 'success' },
            'berhasil_reset': { text: 'Password berhasil diperbarui!', type: 'success' },
            'error_verifikasi': { text: 'Data verifikasi tidak cocok!', type: 'error' },
            'error_input': { text: 'Harap lengkapi semua data!', type: 'error' },
            'error_db': { text: 'Terjadi kesalahan pada database.', type: 'error' },
            'error_hapus': { text: 'Gagal menghapus data.', type: 'error' },
            'error_kembali': { text: 'Gagal memproses pengembalian.', type: 'error' },
            'gagal': { text: 'Username atau Password salah!', type: 'error' }
        };

        if (pesan && messages[pesan]) {
            this.message = messages[pesan].text;
            this.type = messages[pesan].type;
            this.show = true;
            setTimeout(() => { this.show = false }, 4000);
            
            // Bersihkan URL dari parameter pesan tanpa reload
            const newUrl = window.location.pathname + window.location.search.replace(/[?&]pesan=[^&]+/, '').replace(/^&/, '?');
            window.history.replaceState({}, document.title, newUrl);
        }
    }
}" 
x-show="show" 
x-cloak
x-transition:enter="transition ease-out duration-300"
x-transition:enter-start="opacity-0 transform translate-x-8"
x-transition:enter-end="opacity-100 transform translate-x-0"
x-transition:leave="transition ease-in duration-200"
x-transition:leave-start="opacity-100 transform translate-x-0"
x-transition:leave-end="opacity-0 transform translate-x-8"
class="fixed top-6 right-6 z-[9999] flex items-center gap-3 p-4 rounded-2xl shadow-2xl border min-w-[300px]"
:class="{
    'bg-white border-green-100 text-green-600': type === 'success',
    'bg-white border-red-100 text-red-600': type === 'error'
}">
    <div class="flex items-center justify-center w-10 h-10 rounded-xl"
         :class="type === 'success' ? 'bg-green-50' : 'bg-red-50'">
        <template x-if="type === 'success'">
            <i class="fa-solid fa-check-circle text-xl"></i>
        </template>
        <template x-if="type === 'error'">
            <i class="fa-solid fa-triangle-exclamation text-xl"></i>
        </template>
    </div>
    <div class="flex-1">
        <p class="text-[10px] font-bold uppercase tracking-wider opacity-50" x-text="type === 'success' ? 'Notifikasi' : 'Peringatan'"></p>
        <p class="text-sm font-bold text-gray-800 leading-tight" x-text="message"></p>
    </div>
    <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
