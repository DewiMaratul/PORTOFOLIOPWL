<?php
session_start();
include("config.php");

$username = $_POST['txtUsername'];
$password = $_POST['txtPassword'];

$sql = "SELECT usernama FROM user
        WHERE usernama='$username'
        AND userpassword='$password'";

$hasil = mysqli_query($config,$sql) or exit("Error query : <b>".$sql."</b>.");

if(mysqli_num_rows($hasil)>0){
    $data = mysqli_fetch_array($hasil);
    $_SESSION['username'] = $data['usernama'];
    header("Location:welcome.php");
    exit();
} else { ?>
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
            font-weight: bold;
            color: #7b4b3a; 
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
<h1>Mohon maaf</h1>
<p> Username atau password salah. Klik <a href="login.php">disini</a> untuk kembali login. </p> <?php
}
?>