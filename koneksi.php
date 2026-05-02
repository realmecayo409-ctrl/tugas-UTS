<?php
$hostname="localhost";
$username="root";
$password="";
$database="akademik";

$koneksi=mysqli_connect($hostname, $username, $password, $database) or die ("koneksi ke MYSQL gagal");

if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}
?>