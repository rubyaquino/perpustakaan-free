<?php
require_once '../konfigurasi/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../halaman/login.php");
    exit();
}

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'pinjam') {
    $id_anggota     = mysqli_real_escape_string($koneksi, $_POST['id_anggota']);
    $tanggal_pinjam = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    $batas_kembali  = mysqli_real_escape_string($koneksi, $_POST['batas_kembali']);
    $id_buku_array  = $_POST['id_buku'] ?? []; // Ini array

    if (empty($id_anggota) || empty($id_buku_array) || empty($tanggal_pinjam) || empty($batas_kembali)) {
        header("Location: ../halaman/transaksi/pinjam.php?pesan=error_input");
        exit();
    }

    $berhasil_semua = true;
    mysqli_begin_transaction($koneksi);

    try {
        foreach ($id_buku_array as $id_buku) {
            $id_buku = mysqli_real_escape_string($koneksi, $id_buku);
            if(empty($id_buku)) continue;

            // Kurangi Stok Buku
            $q_stok = "UPDATE buku SET stok = stok - 1 WHERE id = '$id_buku' AND stok > 0";
            if (!mysqli_query($koneksi, $q_stok) || mysqli_affected_rows($koneksi) == 0) {
                throw new Exception("Stok tidak mencukupi");
            }

            // Simpan Transaksi
            $q_transaksi = "INSERT INTO transaksi_peminjaman (id_buku, id_anggota, tanggal_pinjam, batas_kembali, status) 
                           VALUES ('$id_buku', '$id_anggota', '$tanggal_pinjam', '$batas_kembali', 'Dipinjam')";
            if (!mysqli_query($koneksi, $q_transaksi)) {
                throw new Exception("Gagal simpan transaksi");
            }
        }
        mysqli_commit($koneksi);
        header("Location: ../halaman/transaksi/index.php?pesan=berhasil_pinjam");
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        header("Location: ../halaman/transaksi/pinjam.php?pesan=error_db");
    }
}

elseif ($aksi == 'kembali') {
    $id             = mysqli_real_escape_string($koneksi, $_POST['id']);
    $hari_terlambat = mysqli_real_escape_string($koneksi, $_POST['hari_terlambat']);
    $denda          = mysqli_real_escape_string($koneksi, $_POST['denda']);
    $tanggal_kembali = date('Y-m-d');

    // Ambil ID Buku
    $q_trans = mysqli_query($koneksi, "SELECT id_buku FROM transaksi_peminjaman WHERE id = '$id'");
    $data_trans = mysqli_fetch_assoc($q_trans);
    $id_buku = $data_trans['id_buku'];

    mysqli_begin_transaction($koneksi);

    try {
        // Update Transaksi
        $q_update = "UPDATE transaksi_peminjaman SET 
                    tanggal_kembali = '$tanggal_kembali', 
                    status = 'Dikembalikan', 
                    hari_terlambat = '$hari_terlambat', 
                    denda = '$denda' 
                    WHERE id = '$id'";
        
        if (!mysqli_query($koneksi, $q_update)) throw new Exception("Gagal update transaksi");

        // Tambah Stok Buku
        $q_stok = "UPDATE buku SET stok = stok + 1 WHERE id = '$id_buku'";
        if (!mysqli_query($koneksi, $q_stok)) throw new Exception("Gagal update stok");

        mysqli_commit($koneksi);
        header("Location: ../halaman/transaksi/index.php?pesan=berhasil_kembali");
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        header("Location: ../halaman/transaksi/index.php?pesan=error_kembali");
    }
}
?>
