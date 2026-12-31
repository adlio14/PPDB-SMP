<?php
if (!isset($_GET['id'])) {
    echo '<div class="alert alert-danger">ID Pendaftar tidak ditemukan.</div>';
    return;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM tbl_siswa WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-danger">Data pendaftar tidak ditemukan.</div>';
    return;
}

$siswa = mysqli_fetch_assoc($result);
?>

<h2 class="mb-4">Detail Pendaftar</h2>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4><?= htmlspecialchars($siswa['nama']) ?></h4>
        <a href="index.php?page=kelola_pendaftar" class="btn btn-secondary">&laquo; Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <img src="../<?= htmlspecialchars($siswa['foto']) ?>" class="img-fluid rounded" alt="Foto Pendaftar">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th>No. Pendaftaran</th>
                        <td><?= htmlspecialchars($siswa['no_pendaftaran']) ?></td>
                    </tr>
                    <tr>
                        <th>NISN</th>
                        <td><?= htmlspecialchars($siswa['nisn']) ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td><?= htmlspecialchars($siswa['tanggal_lahir']) ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td><?= htmlspecialchars($siswa['alamat']) ?></td>
                    </tr>
                    <tr>
                        <th>Jalur Pendaftaran</th>
                        <td><?= htmlspecialchars($siswa['jalur']) ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php 
                            $status = htmlspecialchars($siswa['status']);
                            $badge_class = 'bg-warning text-dark';
                            if ($status == 'Diterima') $badge_class = 'bg-success';
                            if ($status == 'Ditolak') $badge_class = 'bg-danger';
                            echo "<span class=\"badge {$badge_class}\">{$status}</span>";
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <hr>
        <h4>Dokumen Terkait</h4>
        <table class="table table-striped">
            <?php if ($siswa['jalur'] == 'Prestasi Akademik'): ?>
            <tr>
                <th>Nilai Rata-rata Rapor</th>
                <td><?= htmlspecialchars($siswa['nilai_raport']) ?></td>
            </tr>
            <tr>
                <th>File Rapor</th>
                <td><a href="../<?= htmlspecialchars($siswa['file_raport']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat File</a></td>
            </tr>
            <?php elseif ($siswa['jalur'] == 'Prestasi Non-Akademik'): ?>
            <tr>
                <th>Deskripsi Prestasi</th>
                <td><?= htmlspecialchars($siswa['prestasi']) ?></td>
            </tr>
            <tr>
                <th>File Sertifikat/Piagam</th>
                <td><a href="../<?= htmlspecialchars($siswa['file_prestasi']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat File</a></td>
            </tr>
            <?php elseif ($siswa['jalur'] == 'Afirmasi'): ?>
            <tr>
                <th>File KIP</th>
                <td><a href="../<?= htmlspecialchars($siswa['file_kip']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat File</a></td>
            </tr>
            <?php else: ?>
            <tr>
                <td colspan="2" class="text-center">Tidak ada dokumen khusus untuk jalur ini.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>
