<?php
$conn = mysqli_connect("localhost", "root", "", "db_perpustakaan_simpel");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
