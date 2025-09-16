<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include "config.php";

// Mengambil data dari form
$username = $_POST["usernama"];
$password = $_POST["password"];
$namalengkap = $_POST["nama_lengkap"];
$email = $_POST["email"];

if (empty($uploadfile)) {
    $sql = "UPDATE user SET
            userpassword = '$password',
            nama_lengkap = '$namalengkap',
            email = '$email'
            WHERE usernama = '$username'";
}
if (mysqli_query($config, $sql)) {
    // Redirect ke halaman daftar pengguna setelah berhasil
    header('Location: halaman_user.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($config);
}
?>