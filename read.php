<?php 
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
} else {
    echo "ID tidak ditemukan!";
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM produk WHERE id=$id");
$d = mysqli_fetch_array($data);

if(!$d){
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Read Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f5f7f6; font-family:Segoe UI; }

.detail-box {
    max-width:600px;
    margin:auto;
    margin-top:50px;
    text-align:center;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.detail-box img {
    width:100%;
    border-radius:15px;
}

.price {
    color:#2e7d32;
    font-weight:bold;
    font-size:22px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark mb-3" style="background:linear-gradient(90deg,#2e7d32,#66bb6a);">
<div class="container">
    <a class="navbar-brand">🌿 Toko Tanaman Hias</a>
    <div>
        <a href="index.php" class="btn btn-light btn-sm">Home</a>
        <a href="produk.php" class="btn btn-light btn-sm">Produk</a>
    </div>
</div>
</nav>

<div class="detail-box">
    <h2><?= $d['nama']; ?></h2>
    <img src="<?= $d['gambar']; ?>">
    <p><?= $d['deskripsi']; ?></p>
    <p class="price">Rp <?= number_format($d['harga']); ?></p>
</div>

<footer style="background:linear-gradient(90deg,#2e7d32,#66bb6a);color:white;padding:30px;margin-top:50px;text-align:center;">
    <p>© 2026 Toko Tanaman Hias</p>
</footer>

</body>
</html>