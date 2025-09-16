<?php
session_start();
if(isset($_SESSION['username'])) { ?>
<?php
}else{ ?>
<h2>Maaf...</h2>
<p>Anda tidak berhak mengakses halaman ini. Silahkan <a href="login.php">Login</a> terlebih dahulu</p>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Roti</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5dc; 
        }
        .navbar {
            background-color: #7b4b3a; 
        }
        .navbar-brand, .navbar-nav .nav-link {
            color: white !important; 
        }
        .sidebar {
            background-color: #fff;
            padding: 15px;
            border-right: 2px solid #7b4b3a; 
            height: 100vh; 
        }
        .sidebar a {
            color: #7b4b3a; 
            display: block;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #e2cfcf; 
        }
        .content {
            padding: 20px;
        }
        h1 {
            color: #7b4b3a; 
        }
        .welcome-image {
            max-width: 850px; 
            margin-right: 0px;     
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <a class="navbar-brand" href="#">Toko Roti</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <h4>Menu</h4>
            <a href="halamanproduk.php">Menu</a>
            <a href="halaman_user.php">User</a>
        </div>
        <div class="col-md-9 content">
        <div class="d-flex align-items-center">
            <h1>Selamat Datang  "<?php echo $_SESSION['username']; ?>"</h1>
    </div>
            <p>Silakan pilih menu di sebelah kiri untuk memulai.</p>
            <img src="uploads/roti.jpg" alt="Gambar Roti" class="welcome-image">
        </div>
    </div>
</div>

</body>
</html>