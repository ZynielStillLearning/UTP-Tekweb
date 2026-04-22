<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f7f6; font-family:Segoe UI; }

.navbar {
    background: linear-gradient(90deg,#2e7d32,#66bb6a);
}

.card {
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.card:hover {
    transform:translateY(-10px);
    box-shadow:0 15px 25px rgba(0,0,0,0.2);
}
.card img {
    height:220px;
    object-fit:cover;
}

.form-box {
    max-width:500px;
    margin:auto;
    margin-top:60px;
    padding:30px;
    border-radius:20px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}


.price {
    color:#2e7d32;
    font-weight:bold;
}

.footer {
    background: linear-gradient(90deg,#2e7d32,#66bb6a);
    color:white;
    padding:40px 0;
    margin-top:50px;
}
.footer a { color:white; text-decoration:none; }
.footer a:hover { text-decoration:underline; }
</style>
</head>

<body>
<nav class="navbar navbar-dark mb-3">
<div class="container">
    <a class="navbar-brand">🌱 Toko Tanaman Hias</a>
</div>
</nav>

<div class="container">
<h2>Daftar Tanaman</h2>
<a href="tambah.php" class="btn btn-success mb-3">+ Tambah</a>
<div class="row">

<?php
$data = mysqli_query($conn, "SELECT * FROM produk");
while($d = mysqli_fetch_array($data)){
?>
<div class="col-md-4 mb-4">
<div class="card">
<img src="<?= $d['gambar']; ?>">
<div class="card-body">
<h5><?= $d['nama']; ?></h5>
<p class="price">Rp <?= number_format($d['harga']); ?></p>

<a href="read.php?id=<?= $d['id']; ?>" class="btn btn-success btn-sm">Read</a>
<a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">Hapus</a>

</div>
</div>
</div>
<?php } ?>
</div>
</div>
<footer class="footer">
<div class="container">
    <div class="row text-center text-md-start">

        <div class="col-md-4 mb-3">
            <h5>🍃 Toko Tanaman Hias</h5>
            <p>Tanaman terbaik untuk rumah dan kampus.</p>
        </div>

        <div class="col-md-4 mb-3">
            <h5>Menu</h5>
            <ul class="list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><a href="produk.php">Produk</a></li>
            </ul>
        </div>

        <div class="col-md-4 mb-3">
            <h5>Kontak</h5>
            <p>Email: alfauzitukangkebun@gmail.com</p>
            <p>Telp: 08123456789</p>
        </div>

    </div>
    <hr>
    <div class="text-center">
        <p>© 2026 Toko Tanaman Hias</p>
    </div>
</div>
</footer>

</body>
</html>