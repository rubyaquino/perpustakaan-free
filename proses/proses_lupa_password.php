<?php
require_once '../konfigurasi/database.php';
session_start();

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'verifikasi') {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);

    if (empty($username) || empty($nama_lengkap)) {
        header("Location: ../lupa_password.php?pesan=error_input");
        exit();
    }

    // Cek kecocokan username dan nama lengkap
    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE nama_pengguna = '$username' AND nama_lengkap = '$nama_lengkap'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $_SESSION['reset_username'] = $username;
        header("Location: ../lupa_password.php?step=2");
    } else {
        header("Location: ../lupa_password.php?pesan=error_verifikasi");
    }
    exit();
}

elseif ($aksi == 'reset') {
    $username   = $_SESSION['reset_username'] ?? '';
    $pass_baru  = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if (empty($username)) {
        header("Location: ../lupa_password.php");
        exit();
    }

    if (empty($pass_baru) || $pass_baru !== $konfirmasi) {
        header("Location: ../lupa_password.php?step=2&pesan=error_input");
        exit();
    }

    // Hash password baru
    $hash_password = password_hash($pass_baru, PASSWORD_DEFAULT);
    
    $query = "UPDATE admin SET kata_sandi = '$hash_password' WHERE nama_pengguna = '$username'";

    if (mysqli_query($koneksi, $query)) {
        unset($_SESSION['reset_username']);
        header("Location: ../login.php?pesan=berhasil_reset");
    } else {
        header("Location: ../lupa_password.php?step=2&pesan=error_db");
    }
    exit();
}
?>
