<?php include 'koneksi.php';

if(isset($_POST['submit'])){
    mysqli_query($conn, "INSERT INTO produk (nama, harga, deskripsi, gambar) VALUES(
    '$_POST[nama]',
    '$_POST[harga]',
    '$_POST[deskripsi]',
    '$_POST[gambar]'
)");
    header("location:produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f5f7f6; }
.form-box {
    max-width:500px;
    margin:auto;
    margin-top:50px;
    padding:30px;
    border-radius:20px;
    background:white;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="form-box">
<h2>Tambah Tanaman</h2>

<form method="POST">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama">
<input type="number" name="harga" class="form-control mb-2" placeholder="Harga">
<textarea name="deskripsi" class="form-control mb-2"></textarea>
<input type="text" name="gambar" class="form-control mb-2" placeholder="URL Gambar">

<button name="submit" class="btn btn-success w-100">Simpan</button>
</form>
</div>

</body>
</html>