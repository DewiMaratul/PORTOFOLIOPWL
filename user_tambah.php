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
    <title>Tambah Pengguna</title>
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
    <h3>Tambah Pengguna</h3>
    <form action="user_tambah_action.php" method="post">
        <div class="form-group">
            <label for="username">Nama Pengguna:</label>
            <input type="text" name="username" class="form-control" required>
        </div>

         <div class="form-group">
            <label for="username">Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <input type="submit" value="Tambah Pengguna" class="btn btn-primary">
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5. 2/js/bootstrap.min.js"></script>
</body>
</html>