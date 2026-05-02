<?php
// Cek keamanan, pastikan hanya yang sudah login yang bisa lihat
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
// koneksi.php sudah di-include di loginsubmit.php, jadi tidak perlu dipanggil lagi di sini.
?>
<?php
// Cek apakah session sudah berjalan. Jika belum, jalankan session.
// Ini mencegah error "Notice: session_start(): Ignoring..." yang kamu alami sebelumnya.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek keamanan, jika belum login kembalikan ke form login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Panggil koneksi database di sini (gunakan include_once agar tidak bentrok jika dipanggil 2 kali)
include_once "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Nilai Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Data Nilai Siswa</h2>
            <div>
                <span class="me-3">Login sebagai: <b><?= $_SESSION['username']; ?></b></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>

        <a href="tambah.php" class="btn btn-primary mb-3">+ Input Data Baru</a>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Ambil data dari database (Pastikan tabel nilai_siswa sudah ada di phpMyAdmin)
                        $query = mysqli_query($koneksi, "SELECT * FROM nilai_siswa ORDER BY id DESC");
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nis']; ?></td>
                            <td><?= $row['nama_siswa']; ?></td>
                            <td><?= $row['mata_pelajaran']; ?></td>
                            <td><?= $row['nilai']; ?></td>
                            <td>
                                <!-- Tombol Edit & Hapus -->
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>