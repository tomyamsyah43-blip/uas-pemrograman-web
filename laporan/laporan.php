<?php
include "../config/auth.php";
include "../config/koneksi.php";

$data = mysqli_query($conn,
"SELECT so.*, p.nama_pelanggan, s.nama_sales
FROM sales_order so
LEFT JOIN pelanggan p ON p.id_pelanggan = so.id_pelanggan
LEFT JOIN sales s ON s.id_sales = so.id_sales
ORDER BY so.tanggal_order DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Laporan Penjualan</h3>

<a href="export_pdf.php" class="btn btn-danger mb-3">
Export PDF
</a>

<a href="../dashboard.php" class="btn btn-primary mb-3">
kembali
</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Sales</th>
<th>Pelanggan</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $row['tanggal_order'] ?></td>
<td><?= $row['nama_sales'] ?></td>
<td><?= $row['nama_pelanggan'] ?></td>
<td>Rp <?= number_format($row['total_harga']) ?></td>
<td><?= $row['status'] ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
$dari = $_GET['dari'] ?? null;
$sampai = $_GET['sampai'] ?? null;

if($dari && $sampai){
$data = mysqli_query($conn,
"SELECT * FROM sales_order
WHERE tanggal_order BETWEEN '$dari' AND '$sampai'");
}