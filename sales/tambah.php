<?php
include "../config/auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    mysqli_query($conn,"
    INSERT INTO sales
    (nama_sales,email,telepon)
    VALUES
    (
        '$_POST[nama]',
        '$_POST[email]',
        '$_POST[telepon]'
    )
    ");

    header("Location:index.php");
}
?>