<?php
include "../config/auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];

mysqli_query($conn,
"INSERT INTO pelanggan
(nama_pelanggan,alamat,telepon)
VALUES
('$nama','$alamat','$telepon')");

header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Pelanggan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Tambah Pelanggan</h3>

<form method="POST">

<div class="mb-2">
<label>Nama Pelanggan</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-2">
<label>Alamat</label>
<textarea name="alamat" class="form-control" required></textarea>
</div>

<div class="mb-2">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control" required>
</div>

<button class="btn btn-success" name="simpan">
Simpan
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>