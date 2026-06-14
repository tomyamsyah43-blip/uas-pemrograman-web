<?php
include "../config/auth.php";
include "../config/koneksi.php";

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,
"UPDATE sales_order SET status='$status'
WHERE id_order='$id'");

header("Location: index.php");
?>