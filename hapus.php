<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    mysqli_query($conn,"DELETE FROM produk WHERE id=$id");
    header("location:produk.php");
} else {
    echo "ID tidak ditemukan!";
}
?>