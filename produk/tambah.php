<?php
include "../config/auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn,
"INSERT INTO produk
(kode_produk,nama_produk,harga,stok)
VALUES
('$kode','$nama','$harga','$stok')");

header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Tambah Produk</h3>

<form method="POST">

<div class="mb-2">
<label>Kode Produk</label>
<input type="text" name="kode" class="form-control" required>
</div>

<div class="mb-2">
<label>Nama Produk</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-2">
<label>Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>

<div class="mb-2">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>

<button class="btn btn-success" name="simpan">
Simpan
</button>

<a href="../dashboard.php" class="btn btn-primary ">
kembali

</a>
</a>

</form>

</div>

</body>
</html>