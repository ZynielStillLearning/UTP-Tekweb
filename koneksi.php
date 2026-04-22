<?php
$conn = mysqli_connect("localhost", "root", "", "toko_tanaman_hias");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>