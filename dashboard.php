<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

$total = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM aspirasi");
$dataTotal = mysqli_fetch_assoc($total);
$aspirasi = mysqli_query($koneksi, "SELECT * FROM aspirasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Fraksi PDIP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">

<!-- SIDEBAR -->
<div class="bg-danger text-white p-3" style="width:260px; min-height:100vh">
    <h4 class="text-center">ADMIN FRAKSI</h4>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="p-4 w-100">
    <h3>Dashboard Admin Fraksi PDI Perjuangan</h3>
    <p>Selamat datang, Admin</p>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Total Aspirasi</h5>
                    <h2><?= $dataTotal['jml']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-danger text-white">Data Aspirasi Masyarakat</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-danger">
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Isi Aspirasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($a = mysqli_fetch_assoc($aspirasi)) { ?>
                    <tr>
                        <td><?= $a['nama']; ?></td>
                        <td><?= $a['kategori']; ?></td>
                        <td><?= $a['isi']; ?></td>
                        <td><span class="badge bg-secondary"><?= $a['status']; ?></span></td>
                        <td>
                            <a href="ubah_status.php?id=<?= $a['id']; ?>&status=Diproses" class="btn btn-warning btn-sm">Proses</a>
                            <a href="ubah_status.php?id=<?= $a['id']; ?>&status=Selesai" class="btn btn-success btn-sm">Selesai</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</body>
</html>

