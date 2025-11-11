<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$database = "db_restaurant";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    echo "<script>alert('Koneksi ke database gagal, silakan coba lagi nanti.');</script>";
    exit;
}
?>
