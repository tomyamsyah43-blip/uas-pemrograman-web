<?php

include "config/auth.php";
include "config/koneksi.php";

$produk =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM produk")
);

$pelanggan =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM pelanggan")
);

$order =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM sales_order")
);

?>
<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container-fluid">

<span class="navbar-brand">

Sales Order System

</span>

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>
<a href="order/index.php" class="btn btn-primary">
Data Order
</a>

<a href="produk/tambah.php" class="btn btn-primary mb-3">+ Tambah Produk</a>

<a href="pelanggan/tambah.php" class="btn btn-primary mb-3">+ Tambah pelanggan</a>

<a href="order/tambah.php" class="btn btn-success">
+ Buat Order
</a>

<a href="laporan/laporan.php" class="btn btn-danger">
Laporan
</a>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-4">

<div class="card bg-primary text-white">

<div class="card-body">

<h3><?= $produk ?></h3>

Total Produk

</div>

</div>

</div>

<div class="col-md-4">

<div class="card bg-success text-white">

<div class="card-body">

<h3><?= $pelanggan ?></h3>

Total Pelanggan

</div>

</div>

</div>

<div class="col-md-4">

<div class="card bg-warning text-white">

<div class="card-body">

<h3><?= $order ?></h3>

Total Order

</div>

</div>

</div>

</div>

</div>

</body>
</html>