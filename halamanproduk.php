<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include "config.php"; 

$sql = "SELECT produk_id, produk_nama, produk_deskripsi, produk_harga, produk_tanggal, produk_gambar FROM produk ORDER BY produk_id";
$hasil = mysqli_query($config, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Toko Roti</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5dc; 
        }
        h3 {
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
    <p align="left">Anda Login Sebagai "<?php echo $_SESSION['username']; ?>" | Klik <a href="logout.php">disini</a> untuk logout.</p>
    <h3>Data Produk Roti</h3>
    <p><a href="produk_tambah.php" class="btn btn-brown">[+ Tambah Produk]</a></p>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Roti</th>
                <th>Deskripsi</th>
                <th>Harga (Rp)</th>
                <th>Tanggal Upload</th>
                <th>Gambar</th>
                <th>Kelola</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($hasil) {
            $no = 1;
            while ($data = mysqli_fetch_array($hasil)) {
                ?>
                <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo htmlspecialchars($data['produk_nama']); ?></td>
                    <td><?php echo htmlspecialchars($data['produk_deskripsi']); ?></td>
                    <td><?php echo number_format($data['produk_harga'], 0, ',', '.'); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($data['produk_tanggal'])); ?></td>
                    <td><img src="<?php echo htmlspecialchars($data['produk_gambar']); ?>" width="100" alt="Gambar Produk"></td>
                    <td align="center">
                        <a href="produk_ubah.php?produk_id=<?php echo $data['produk_id']; ?>">Edit</a> |
                        <a href="produk_hapus.php?produk_id=<?php echo $data['produk_id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">Hapus</a>
                    </td>
                </tr>
                <?php
                $no++;
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>Tidak ada data produk.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>