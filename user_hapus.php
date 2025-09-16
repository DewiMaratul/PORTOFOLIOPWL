<?php
include "config.php";
$user = $_GET['usernama'];

$sql = "DELETE FROM user WHERE usernama='$user'";
mysqli_query($config, $sql);
echo"<script> alert ('data berhasil dihapus')</script>";
header("location:halaman_user.php");
?>