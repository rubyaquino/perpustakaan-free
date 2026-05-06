<?php
require_once '../konfigurasi/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../halaman/login.php");
    exit();
}

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'tambah') {
    $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nomor_telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($nama_lengkap) || empty($email)) {
        header("Location: ../halaman/anggota/tambah.php?pesan=error_input");
        exit();
    }

    $query = "INSERT INTO anggota (nama_lengkap, email, nomor_telepon, alamat) 
              VALUES ('$nama_lengkap', '$email', '$nomor_telepon', '$alamat')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/anggota/index.php?pesan=berhasil_tambah");
    } else {
        header("Location: ../halaman/anggota/tambah.php?pesan=error_db");
    }
}

elseif ($aksi == 'edit') {
    $id            = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email         = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nomor_telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($nama_lengkap) || empty($email)) {
        header("Location: ../halaman/anggota/edit.php?id=$id&pesan=error_input");
        exit();
    }

    $query = "UPDATE anggota SET 
              nama_lengkap = '$nama_lengkap', 
              email = '$email', 
              nomor_telepon = '$nomor_telepon', 
              alamat = '$alamat' 
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/anggota/index.php?pesan=berhasil_edit");
    } else {
        header("Location: ../halaman/anggota/edit.php?id=$id&pesan=error_db");
    }
}

elseif ($aksi == 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = "DELETE FROM anggota WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/anggota/index.php?pesan=berhasil_hapus");
    } else {
        header("Location: ../halaman/anggota/index.php?pesan=error_hapus");
    }
}

else {
    header("Location: ../halaman/anggota/index.php");
}
?>
