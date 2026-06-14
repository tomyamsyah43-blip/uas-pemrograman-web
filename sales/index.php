<?php
include "../config/auth.php";
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM sales");
?>