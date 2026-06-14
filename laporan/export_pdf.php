<?php

require '../vendor/autoload.php';
include "../config/koneksi.php";

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$data = mysqli_query($conn,
"SELECT so.*, p.nama_pelanggan, s.nama_sales
FROM sales_order so
LEFT JOIN pelanggan p ON p.id_pelanggan = so.id_pelanggan
LEFT JOIN sales s ON s.id_sales = so.id_sales");

$html = "
<h2 style='text-align:center;'>Laporan Penjualan</h2>
<table border='1' width='100%' cellpadding='5'>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Sales</th>
<th>Pelanggan</th>
<th>Total</th>
</tr>";

$no = 1;

while($row = mysqli_fetch_assoc($data)){
$html .= "
<tr>
<td>".$no++."</td>
<td>".$row['tanggal_order']."</td>
<td>".$row['nama_sales']."</td>
<td>".$row['nama_pelanggan']."</td>
<td>Rp ".number_format($row['total_harga'])."</td>
</tr>";
}

$html .= "</table>";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("laporan_penjualan.pdf");

?>