<?php
session_start(); // Memulai session

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include "config.php";

// Ambil ID pengguna dari URL
$nama_user = $_GET['usernama'];

// Ambil data pengguna dari database
$sql = "SELECT * FROM user WHERE usernama = '$nama_user'"; 
$result = mysqli_query($config, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Pengguna tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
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

<div class="container mt-5">
    <h3>Edit Pengguna</h3>
    <form action="user_edit_action.php" method="post">
        <input type="hidden" name="usernama" value="<?php echo $data['usernama']; ?>">
        
        <div class="form-group">
            <label for="username">Nama Pengguna:</label>
            <input type="text" name="usernama" class="form-control" value="<?php echo htmlspecialchars($data['usernama']); ?>" required>
        </div>

         <div class="form-group">
            <label for="username">Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
        </div>

        <div class="form-group">
            <label for="username">Password:</label>
            <input type="text" name="password" class="form-control" value="<?php echo htmlspecialchars($data['userpassword']); ?>" required>
        </div>


        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" required>
        </div>

        <input type="submit" value="Ubah Pengguna" class="btn btn-primary">
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>