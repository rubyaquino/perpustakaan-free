<?php
require_once '../konfigurasi/database.php';
session_start();

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE nama_pengguna = '$username'");
$data  = mysqli_fetch_assoc($query);

if ($data) {
    // Verifikasi password (menggunakan password_verify jika dihash)
    if (password_verify($password, $data['kata_sandi'])) {
        $_SESSION['login'] = true;
        $_SESSION['admin_id'] = $data['id'];
        $_SESSION['admin_nama'] = $data['nama_lengkap'];
        
        header("Location: ../halaman/beranda.php?pesan=berhasil_login");
        exit();
    }
}

header("Location: ../login.php?pesan=gagal");
exit();
?>
