<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_perpustakaan";

try {
    $koneksi = mysqli_connect($host, $user, $pass, $db);

    if (!$koneksi) {
        throw new Exception("Koneksi gagal: " . mysqli_connect_error());
    }
} catch (Exception $e) {
    die("<div style='color:red; font-family:sans-serif;'>
            <h3>Waduh! Ada masalah koneksi database.</h3>
            <p>" . $e->getMessage() . "</p>
            <p>Pastikan MySQL di XAMPP sudah menyala dan database <b>$db</b> sudah dibuat.</p>
         </div>");
}
?>
