<?php
require_once 'konfigurasi/fungsi_keamanan.php';
proteksi_halaman_root();

header("Location: halaman/beranda.php");
exit();
?>
