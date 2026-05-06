<?php
/**
 * Fungsi Keamanan & Manajemen Session
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Proteksi untuk halaman yang ada di dalam folder 'halaman/...' (seperti beranda.php)
 */
function proteksi_halaman() {
    if (!isset($_SESSION['login'])) {
        header("Location: ../login.php");
        exit();
    }
}

/**
 * Proteksi untuk halaman yang ada di dalam folder sub-direktori (seperti halaman/buku/index.php)
 */
function proteksi_halaman_dalam() {
    if (!isset($_SESSION['login'])) {
        header("Location: ../../login.php");
        exit();
    }
}

/**
 * Proteksi untuk index.php di root
 */
function proteksi_halaman_root() {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }
}
?>
