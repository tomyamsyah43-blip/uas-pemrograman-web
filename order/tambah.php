<?php
include "../config/auth.php";
include "../config/koneksi.php";

$pelanggan = mysqli_query($conn,"SELECT * FROM pelanggan");
$produk = mysqli_query($conn,"SELECT * FROM produk");

if(isset($_POST['simpan'])){

    $id_pelanggan = $_POST['id_pelanggan'];

    // sementara gunakan id sales = 1
    $id_sales = 1;

    $tanggal = date('Y-m-d');
    $nomor_order = "ORD".date('YmdHis');

    $total = 0;

    foreach($_POST['qty'] as $id_produk => $qty){

        if($qty > 0){

            $harga = $_POST['harga'][$id_produk];
            $subtotal = $harga * $qty;
            $total += $subtotal;
        }
    }

    mysqli_query($conn,"
    INSERT INTO sales_order
    (
        nomor_order,
        id_sales,
        id_pelanggan,
        tanggal_order,
        total_harga,
        status
    )
    VALUES
    (
        '$nomor_order',
        '$id_sales',
        '$id_pelanggan',
        '$tanggal',
        '$total',
        'Pending'
    )
    ");

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Tambah Sales Order</h3>

<form method="POST">

<div class="mb-3">
<label>Pelanggan</label>

<select name="id_pelanggan" class="form-control" required>

<option value="">Pilih Pelanggan</option>

<?php while($p = mysqli_fetch_assoc($pelanggan)){ ?>

<option value="<?= $p['id_pelanggan'] ?>">
<?= $p['nama_pelanggan'] ?>
</option>

<?php } ?>

</select>

</div>

<table class="table table-bordered">

<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
</tr>

<?php while($pr = mysqli_fetch_assoc($produk)){ ?>

<tr>

<td><?= $pr['nama_produk'] ?></td>

<td>
Rp <?= number_format($pr['harga']) ?>
<input type="hidden"
name="harga[<?= $pr['id_produk'] ?>]"
value="<?= $pr['harga'] ?>">
</td>

<td>
<input type="number"
name="qty[<?= $pr['id_produk'] ?>]"
class="form-control"
value="0"
min="0">
</td>

</tr>

<?php } ?>

</table>

<button type="submit"
name="simpan"
class="btn btn-success">
Simpan Order
</button>

<a href="index.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>