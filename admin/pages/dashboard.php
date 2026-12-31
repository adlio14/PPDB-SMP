<?php
// Fetch statistics
$total_pendaftar_sql = "SELECT COUNT(id) as total FROM tbl_siswa";
$total_pendaftar_result = mysqli_query($conn, $total_pendaftar_sql);
$total_pendaftar = mysqli_fetch_assoc($total_pendaftar_result)['total'];

$diterima_sql = "SELECT COUNT(id) as total FROM tbl_siswa WHERE status = 'Diterima'";
$diterima_result = mysqli_query($conn, $diterima_sql);
$diterima = mysqli_fetch_assoc($diterima_result)['total'];

$ditolak_sql = "SELECT COUNT(id) as total FROM tbl_siswa WHERE status = 'Ditolak'";
$ditolak_result = mysqli_query($conn, $ditolak_sql);
$ditolak = mysqli_fetch_assoc($ditolak_result)['total'];

$pending_sql = "SELECT COUNT(id) as total FROM tbl_siswa WHERE status = 'Pending'";
$pending_result = mysqli_query($conn, $pending_sql);
$pending = mysqli_fetch_assoc($pending_result)['total'];
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people-fill"></i> Total Pendaftar</h5>
                <p class="card-text fs-2"><?= $total_pendaftar ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-check-circle-fill"></i> Diterima</h5>
                <p class="card-text fs-2"><?= $diterima ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-danger shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-x-circle-fill"></i> Ditolak</h5>
                <p class="card-text fs-2"><?= $ditolak ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-dark bg-warning shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-hourglass-split"></i> Pending</h5>
                <p class="card-text fs-2"><?= $pending ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title">Selamat Datang, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</h4>
        <p class="card-text">Anda dapat mengelola data pendaftar, mengubah status seleksi, dan melihat peringkat pendaftar melalui menu navigasi di atas.</p>
        <a href="index.php?page=kelola_pendaftar" class="btn btn-primary">Kelola Pendaftar &raquo;</a>
    </div>
</div>
