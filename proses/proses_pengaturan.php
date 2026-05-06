<?php
require_once '../konfigurasi/database.php';
session_start();

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'denda') {
    $denda = mysqli_real_escape_string($koneksi, $_POST['denda_per_hari']);
    
    $query = "INSERT INTO pengaturan (nama_kunci, nilai_kunci) 
              VALUES ('denda_per_hari', '$denda') 
              ON DUPLICATE KEY UPDATE nilai_kunci = '$denda'";
              
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/pengaturan.php?pesan=berhasil_pengaturan");
    } else {
        header("Location: ../halaman/pengaturan.php?pesan=error_db");
    }
}
?>
