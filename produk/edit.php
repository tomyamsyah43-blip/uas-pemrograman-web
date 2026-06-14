<?php
include "../config/auth.php";
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'")
);

if(isset($_POST['update'])){

mysqli_query($conn,
"UPDATE produk SET
kode_produk='$_POST[kode]',
nama_produk='$_POST[nama]',
harga='$_POST[harga]',
stok='$_POST[stok]'
WHERE id_produk='$id'
");

header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Edit Produk</h3>

<form method="POST">

<div class="mb-2">
<label>Kode Produk</label>
<input type="text" name="kode" value="<?= $data['kode_produk'] ?>" class="form-control">
</div>

<div class="mb-2">
<label>Nama Produk</label>
<input type="text" name="nama" value="<?= $data['nama_produk'] ?>" class="form-control">
</div>

<div class="mb-2">
<label>Harga</label>
<input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control">
</div>

<div class="mb-2">
<label>Stok</label>
<input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control">
</div>

<button class="btn btn-primary" name="update">Update</button>

</form>

</div>

</body>
</html>