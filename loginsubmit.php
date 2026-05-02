<?php
// memulai session
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['pass'];

// query untuk mendapatkan record dari username
$query = "SELECT * FROM user WHERE username = '$username'";
$hasil = mysqli_query($koneksi, $query);
$data  = mysqli_fetch_array($hasil);

// cek kesesuaian password
if ($password == $data['password'])
{
    echo "<h1>Login Sukses </h1>";
    // menyimpan username dan level ke dalam session
    $_SESSION['hakakses'] = $data['hakakses'];
    $_SESSION['username'] = $data['username'];
    
    // tampilkan menu
    include "menu.php";
}
else echo "<h1>Login gagal</h1>";
?>