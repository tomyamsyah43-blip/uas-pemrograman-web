<?php
include "../config/auth.php";
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'")
);

if(isset($_POST['update'])){

mysqli_query($conn,
"UPDATE pelanggan SET
nama_pelanggan='$_POST[nama]',
alamat='$_POST[alamat]',
telepon='$_POST[telepon]'
WHERE id_pelanggan='$id'");

header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pelanggan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Edit Pelanggan</h3>

<form method="POST">

<div class="mb-2">
<label>Nama</label>
<input type="text" name="nama" value="<?= $data['nama_pelanggan'] ?>" class="form-control">
</div>

<div class="mb-2">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea>
</div>

<div class="mb-2">
<label>Telepon</label>
<input type="text" name="telepon" value="<?= $data['telepon'] ?>" class="form-control">
</div>

<button class="btn btn-primary" name="update">
Update
</button>

</form>

</div>

</body>
</html>