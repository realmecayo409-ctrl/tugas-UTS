<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $mapel = $_POST['mata_pelajaran'];
    $nilai = $_POST['nilai'];

    $query = mysqli_query($koneksi, "INSERT INTO nilai_siswa (nis, nama_siswa, mata_pelajaran, nilai) VALUES ('$nis', '$nama', '$mapel', '$nilai')");
    
    if ($query) {
        // Jika sukses input, kembali minta login ulang (karena alurnya pakai include menu.php)
        // Atau untuk amannya karena file terpisah, kita arahkan ke halaman perantara yang menampilkan menu
        echo "<script>alert('Data berhasil disimpan!'); window.location='menu.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm w-50 mx-auto">
            <div class="card-header bg-primary text-white">
                <h4>Input Data Nilai Siswa</h4>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3"><label>NIS</label><input type="text" name="nis" class="form-control" required></div>
                    <div class="mb-3"><label>Nama Siswa</label><input type="text" name="nama_siswa" class="form-control" required></div>
                    <div class="mb-3"><label>Mata Pelajaran</label><input type="text" name="mata_pelajaran" class="form-control" required></div>
                    <div class="mb-3"><label>Nilai</label><input type="number" name="nilai" class="form-control" required></div>
                    <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                    <!-- Tombol batal akan mengarahkan kembali ke login (menghindari error include) -->
                    <a href="menu.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>