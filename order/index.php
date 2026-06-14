<?php
include "../config/auth.php";
include "../config/koneksi.php";

$data = mysqli_query($conn,
"SELECT sales_order.*, pelanggan.nama_pelanggan
FROM sales_order
JOIN pelanggan
ON pelanggan.id_pelanggan = sales_order.id_pelanggan
ORDER BY id_order DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Data Sales Order</h3>

<a href="../dashboard.php" class="btn btn-primary mb-3">
kembali
</a>

<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Order</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>No Order</th>
<th>Pelanggan</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['nomor_order'] ?></td>
<td><?= $row['nama_pelanggan'] ?></td>
<td>Rp <?= number_format($row['total_harga']) ?></td>
<td>
<span class="badge bg-info">
<?= $row['status'] ?>
</span>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>