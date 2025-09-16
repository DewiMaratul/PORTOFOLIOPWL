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
$namaproduk = $_POST["nama_produk"];
$deskripsiproduk = $_POST["deskripsi_produk"];
$hargaproduk = $_POST["harga_produk"];
$tglproduk = $_POST["tanggal_upload"]; 
$usernama = $_POST["usernama"];

// Nama file temporary yang akan disimpan di server
$lokasifile = $_FILES['gambar']['tmp_name'];
// Membaca nama file yang akan diupload
$namafile = $_FILES['gambar']['name'];
// Folder penyimpanan berkas/file
$uploaddir = "uploads/";
// Menggabungkan nama folder dan nama file
$uploadfile = $uploaddir . basename($namafile);

// Jika file berhasil diupload
if (move_uploaded_file($lokasifile, $uploadfile)) {
    // Masukkan informasi file ke dalam database
    $sql = "INSERT INTO produk(produk_nama, produk_deskripsi, produk_harga, produk_tanggal, produk_gambar, usernama) 
            VALUES ('$namaproduk', '$deskripsiproduk', '$hargaproduk', '$tglproduk', '$uploadfile', '$usernama')";
    
    if (mysqli_query($config, $sql)) {
        // Redirect ke halaman produk setelah berhasil
        header('Location: halamanproduk.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($config);
    }
} else {
    echo "File gagal disimpan.";
}
?>