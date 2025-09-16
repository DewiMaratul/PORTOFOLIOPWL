<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Toko Roti</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5dc; 
        }
        h2 {
            color: #7b4b3a; 
        }
        .btn-brown {
            background-color: #7b4b3a; 
            color: white; 
        }
        .btn-brown:hover {
            background-color: #5a3a2b; 
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2>Tambah Produk</h2>
    <form method="POST" action="produk_tambah_action.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
        </div>
        <div class="form-group">
            <label for="deskripsi_produk">Deskripsi Produk</label>
            <textarea class="form-control" id="deskripsi_produk" name="deskripsi_produk" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label for="harga_produk">Harga (Rp)</label>
            <input type="number" class="form-control" id="harga_produk" name="harga_produk" required>
        </div>
        <div class="form-group">
            <label for="gambar">Gambar Produk</label>
            <input type="file" class="form-control-file" id="gambar" name="gambar" accept="image/*" required>
        </div>
        <div class="form-group">
            <label for="tanggal_upload">Tanggal Upload</label>
            <input type="date" class="form-control" id="tanggal_upload" name="tanggal_upload" required>
        </div>
        <div class="form-group">
            <label for="usernama">Nama User / Admin</label>
            <input type="text" class="form-control" id="usernama" name="usernama" value="<?php echo $_SESSION['username']; ?>" readonly>
        </div>
        <button type="submit" class="btn btn-brown">Simpan</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
    </form>
</div>

</body>
</html>
