<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");
include "koneksi.php";

// Menangkap ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM nilai_siswa WHERE id='$id'");
$data = mysqli_fetch_array($query);

// Proses update data
if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $mapel = $_POST['mata_pelajaran'];
    $nilai = $_POST['nilai'];

    mysqli_query($koneksi, "UPDATE nilai_siswa SET nis='$nis', nama_siswa='$nama', mata_pelajaran='$mapel', nilai='$nilai' WHERE id='$id'");
   echo "<script>alert('Data berhasil diubah!'); window.location='menu.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow w-50 mx-auto">
            <div class="card-header bg-warning">
                <h4>Edit Data Nilai Siswa</h4>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label>NIS</label>
                        <input type="text" name="nis" class="form-control" value="<?= $data['nis']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" value="<?= $data['nama_siswa']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" class="form-control" value="<?= $data['mata_pelajaran']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nilai</label>
                        <input type="number" name="nilai" class="form-control" value="<?= $data['nilai']; ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-warning">Update Data</button>
                    <a href="menu.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>