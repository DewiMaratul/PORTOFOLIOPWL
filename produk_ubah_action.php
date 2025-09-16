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
$id_produk = $_POST["id_produk"];
$namaproduk = $_POST["nama_produk"];
$deskripsiproduk = $_POST["deskripsi_produk"];
$hargaproduk = $_POST["harga_produk"];
$tglproduk = $_POST["tanggal_upload"];
$usernama = $_SESSION['username']; 

// Nama file temporary yang akan disimpan di server
$lokasifile = $_FILES['gambar']['tmp_name'];
$uploadfile = null;

// Jika ada file gambar yang diupload
if (!empty($lokasifile)) {
    // Membaca nama file yang akan diupload
    $namafile = $_FILES['gambar']['name'];
    // Folder penyimp anan berkas/file
    $uploaddir = "uploads/";
    // Menggabungkan nama folder dan nama file
    $uploadfile = $uploaddir . basename($namafile);

    // Jika file berhasil diupload
    if (!move_uploaded_file($lokasifile, $uploadfile)) {
        echo "File gagal disimpan.";
        exit();
    }
}

// Jika tidak ada file baru, gunakan gambar yang lama
if (empty($uploadfile)) {
    $sql = "UPDATE produk SET 
            produk_nama = '$namaproduk', 
            produk_deskripsi = '$deskripsiproduk', 
            produk_harga = '$hargaproduk', 
            produk_tanggal = '$tglproduk' 
            WHERE produk_id = '$id_produk'";
} else {
    $sql = "UPDATE produk SET 
            produk_nama = '$namaproduk', 
            produk_deskripsi = '$deskripsiproduk', 
            produk_harga = '$hargaproduk', 
            produk_tanggal = '$tglproduk', 
            produk_gambar = '$uploadfile' 
            WHERE produk_id = '$id_produk'";
}

// Eksekusi query
if (mysqli_query($config, $sql)) {
    // Redirect ke halaman produk setelah berhasil
    header('Location: halamanproduk.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($config);
}
?>