<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['no_pendaftaran'])) {
    $no_pendaftaran = sanitize_input($_POST['no_pendaftaran']);

    $sql = "SELECT nama, no_pendaftaran, jalur, status FROM tbl_siswa WHERE no_pendaftaran = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $no_pendaftaran);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card shadow-sm">
            <div class="card-header"><h4>Hasil Pengumuman Seleksi</h4></div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php
                        $siswa = mysqli_fetch_assoc($result);
                        $status = $siswa['status'];
                        $alert_class = 'alert-info';
                        $status_text = 'Status Anda saat ini: ';

                        if ($status == 'Diterima') {
                            $alert_class = 'alert-success';
                            $status_text = 'Selamat! Anda dinyatakan ';
                        } elseif ($status == 'Ditolak') {
                            $alert_class = 'alert-danger';
                            $status_text = 'Mohon maaf, Anda dinyatakan ';
                        }
                    ?>
                    <p><strong>Nama:</strong> <?= htmlspecialchars($siswa['nama']) ?></p>
                    <p><strong>No. Pendaftaran:</strong> <?= htmlspecialchars($siswa['no_pendaftaran']) ?></p>
                    <p><strong>Jalur Pendaftaran:</strong> <?= htmlspecialchars($siswa['jalur']) ?></p>
                    <hr>
                    <div class="alert <?= $alert_class ?>" role="alert">
                        <h4 class="alert-heading"><?= $status_text . htmlspecialchars($status) ?></h4>
                        <?php if ($status == 'Diterima'): ?>
                            <p>Silakan lakukan daftar ulang pada tanggal 16 - 18 Juni 2025 dengan membawa dokumen asli.</p>
                        <?php elseif ($status == 'Ditolak'): ?>
                            <p>Jangan berkecil hati, tetap semangat dan terus berusaha.</p>
                        <?php else: ?>
                            <p>Proses seleksi masih berlangsung. Silakan cek kembali nanti.</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning" role="alert">
                        <strong>Data tidak ditemukan.</strong> Pastikan nomor pendaftaran yang Anda masukkan sudah benar.
                    </div>
                <?php endif; ?>
                <a href="index.php?page=pengumuman" class="btn btn-secondary mt-3">&laquo; Cek Lagi</a>
            </div>
        </div>
    </div>
</div>
<?php
    mysqli_stmt_close($stmt);
} else {
    // Redirect if accessed directly without POST method
    header("Location: index.php?page=pengumuman");
    exit();
}
?>