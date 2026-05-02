<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");
include "koneksi.php";

$id = $_GET['id'];
// Query untuk menghapus data
mysqli_query($koneksi, "DELETE FROM nilai_siswa WHERE id='$id'");

// Setelah dihapus, kembali ke halaman utama
header("Location: menu.php");
?>