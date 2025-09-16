<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include "config.php";

$id_produk = $_GET['produk_id'];

// Ambil data produk dari database
$sql = "SELECT * FROM produk WHERE produk_id = '$id_produk'";
$result = mysqli_query($config, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Produk tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Produk</h3>
    <form action="produk_ubah_action.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_produk" value="<?php echo $data['produk_id']; ?>">
        
        <div class="form-group">
            <label for="nama_produk">Nama Produk:</label>
            <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($data['produk_nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi_produk">Deskripsi Produk:</label>
            <textarea name="deskripsi_produk" class="form-control" required><?php echo htmlspecialchars($data['produk_deskripsi']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="harga_produk">Harga Produk:</label>
            <input type="number" name="harga_produk" class="form-control" value="<?php echo htmlspecialchars($data['produk_harga']); ?>" required>
        </div>

        <div class="form-group">
            <label for="tanggal_upload">Tanggal Upload:</label>
            <input type="date" name="tanggal_upload" class="form-control" value="<?php echo htmlspecialchars($data['produk_tanggal']); ?>" required>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Produk (opsional):</label>
            <input type="file" name="gambar" accept="image/*" class="form-control">
            <img src="<?php echo htmlspecialchars($data['produk_gambar']); ?>" alt="Gambar Produk" width="100" class="mt-2">
        </div>

        <input type="submit" value="Ubah Produk" class="btn btn-primary">
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>