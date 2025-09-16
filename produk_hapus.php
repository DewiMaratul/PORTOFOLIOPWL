<?php
include "config.php";
$produk = $_GET['produk_id'];

$sql = "DELETE FROM produk WHERE produk_id='$produk'";
mysqli_query($config, $sql);
echo"<script> alert ('data berhasil dihapus')</script>";
header("location:halamanproduk.php");
?>