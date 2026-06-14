<?php
include "../config/auth.php";
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pelanggan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Data Pelanggan</h3>

<a href="tambah.php" class="btn btn-primary mb-3">
+ Tambah Pelanggan
</a>

<a href="../dashboard.php" class="btn btn-primary mb-3">
kembali
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama_pelanggan'] ?></td>
<td><?= $row['alamat'] ?></td>
<td><?= $row['telepon'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>