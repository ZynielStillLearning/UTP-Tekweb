<?php 
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
} else {
    echo "ID tidak ditemukan!";
    exit;
}

// buat ambil data
$data = mysqli_query($conn,"SELECT * FROM produk WHERE id=$id");
$d = mysqli_fetch_array($data);

// CEK DATA ADA ATAU TIDAK
if(!$d){
    echo "Data tidak ditemukan!";
    exit;
}

// update
if(isset($_POST['submit'])){
    mysqli_query($conn,"UPDATE produk SET
        nama='$_POST[nama]',
        harga='$_POST[harga]',
        deskripsi='$_POST[deskripsi]',
        gambar='$_POST[gambar]'
        WHERE id=$id
    ");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Tanaman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { 
    background:#f5f7f6; 
    font-family:Segoe UI;
}

/* Card Form */
.form-box {
    max-width:500px;
    margin:auto;
    margin-top:60px;
    padding:30px;
    border-radius:20px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* Judul */
h2 {
    color:#2e7d32;
    font-weight:bold;
}

/* Tombol */
.btn-warning {
    border-radius:10px;
}

.form-control {
    border-radius:10px;
}
</style>

</head>

<body>

<div class="form-box">
    <h2>Edit Tanaman Hias</h2>
    <form method="POST">
        <input type="text" name="nama" value="<?= $d['nama']; ?>" class="form-control mb-3" placeholder="Nama Tanaman" required>

        <input type="number" name="harga" value="<?= $d['harga']; ?>" class="form-control mb-3" placeholder="Harga" required>

        <textarea name="deskripsi" class="form-control mb-3" placeholder="Deskripsi" required><?= $d['deskripsi']; ?></textarea>

        <input type="text" name="gambar" value="<?= $d['gambar']; ?>" class="form-control mb-3" placeholder="URL Gambar" required>

        <button type="submit" name="submit" class="btn btn-warning w-100">Update Produk</button>
    </form>
</div>

</body>
</html>