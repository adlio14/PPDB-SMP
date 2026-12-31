<?php
// This page is intended to show the status right after registration.
// It primarily displays session messages.
?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card shadow-sm">
            <div class="card-header"><h3>Status Pendaftaran Anda</h3></div>
            <div class="card-body">
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['msg_type'] ?? 'info' ?>" role="alert">
                        <?php 
                            echo $_SESSION['message']; 
                            unset($_SESSION['message']);
                            unset($_SESSION['msg_type']);
                        ?>
                    </div>
                    <hr>
                    <p>Gunakan nomor pendaftaran Anda untuk mengecek status kelulusan di halaman pengumuman.</p>
                    <a href="index.php?page=pengumuman" class="btn btn-primary">Cek Pengumuman Sekarang</a>
                    <a href="index.php?page=beranda" class="btn btn-secondary">Kembali ke Beranda</a>
                <?php else: ?>
                    <div class="alert alert-warning" role="alert">
                        Tidak ada status pendaftaran baru untuk ditampilkan. Silakan lakukan pendaftaran atau cek status Anda di halaman pengumuman.
                    </div>
                    <a href="index.php?page=pendaftaran" class="btn btn-success">Daftar Sekarang</a>
                    <a href="index.php?page=pengumuman" class="btn btn-primary">Cek Pengumuman</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
