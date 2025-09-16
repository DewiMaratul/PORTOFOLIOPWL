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
$username = $_POST["username"];
$password = $_POST["password"]; 
$namalengkap = $_POST["nama_lengkap"];
$email = $_POST["email"];

// Query untuk menambahkan pengguna baru
$sql = "INSERT INTO user (usernama, userpassword, nama_lengkap, email) VALUES ('$username', '$password', '$namalengkap', '$email' )";

// Eksekusi query
if (mysqli_query($config, $sql)) {
    // Redirect ke halaman daftar pengguna setelah berhasil
    header('Location: halaman_user.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($config);
}
?>