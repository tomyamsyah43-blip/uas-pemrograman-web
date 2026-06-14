<?php
include "../config/auth.php";
include "../config/koneksi.php";

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Data Produk</h3>

<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Produk</a>
<a href="../dashboard.php" class="btn btn-primary mb-3">kembali</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

<?php $no=1; while($row = mysqli_fetch_assoc($produk)) { ?>

    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['kode_produk'] ?></td>
        <td><?= $row['nama_produk'] ?></td>
        <td>Rp <?= number_format($row['harga']) ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>

<?php } ?>

</table>

</div>

</body>
</html>