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
    $judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis      = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit     = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
    $stok         = mysqli_real_escape_string($koneksi, $_POST['stok']);

    if (empty($judul) || empty($penulis) || empty($stok)) {
        header("Location: ../halaman/buku/tambah.php?pesan=error_input");
        exit();
    }

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) 
              VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/buku/index.php?pesan=berhasil_tambah");
    } else {
        header("Location: ../halaman/buku/tambah.php?pesan=error_db");
    }
}

elseif ($aksi == 'edit') {
    $id           = mysqli_real_escape_string($koneksi, $_POST['id']);
    $judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis      = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit     = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
    $stok         = mysqli_real_escape_string($koneksi, $_POST['stok']);

    if (empty($id) || empty($judul)) {
        header("Location: ../halaman/buku/index.php?pesan=error_input");
        exit();
    }

    $query = "UPDATE buku SET 
              judul = '$judul', 
              penulis = '$penulis', 
              penerbit = '$penerbit', 
              tahun_terbit = '$tahun_terbit', 
              stok = '$stok' 
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/buku/index.php?pesan=berhasil_edit");
    } else {
        header("Location: ../halaman/buku/index.php?pesan=error_db");
    }
}

elseif ($aksi == 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = "DELETE FROM buku WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/buku/index.php?pesan=berhasil_hapus");
    } else {
        header("Location: ../halaman/buku/index.php?pesan=error_hapus");
    }
}

else {
    header("Location: ../halaman/buku/index.php");
}
?>
