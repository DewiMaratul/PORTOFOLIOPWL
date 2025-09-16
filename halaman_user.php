<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include "config.php"; 

$sql = "SELECT usernama, userpassword, nama_lengkap, email FROM `user` ORDER BY usernama"; 
$hasil = mysqli_query($config, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - Toko Roti</title>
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
            color: white; }
        .btn-brown:hover { 
            background-color: #5a3a2b; 
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <p align="left">Anda Login Sebagai "<?php echo $_SESSION['username']; ?>" | Klik <a href="logout.php">disini</a> untuk logout.</p>
    <h3>Data Pengguna Toko Roti</h3>
    <p><a href="user_tambah.php" class="btn btn-brown">[+ Tambah Pengguna]</a></p>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Password</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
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
                    <td><?php echo $data['usernama']; ?></td>
                    <td><?php echo $data['userpassword']; ?></td>
                    <td><?php echo $data['nama_lengkap']; ?></td>
                    <td><?php echo $data['email']; ?></td>
                    <td align="center">
                        <a href="user_edit.php?usernama=<?php echo $data['usernama']; ?>">Edit</a> |
                        <a href="user_hapus.php?usernama=<?php echo $data['usernama']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">Hapus</a>
                    </td>
                </tr>
                <?php
                $no++;
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>Tidak ada data pengguna.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
