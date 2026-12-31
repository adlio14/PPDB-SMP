<h3>Formulir Pendaftaran Online</h3>
<p>Silakan isi data berikut dengan benar. Pola pendaftaran yang sudah dikirim tidak dapat diubah.</p>
<hr>

<?php if (isset($_SESSION['message'])): ?>
<div class="alert alert-<?= $_SESSION['msg_type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
    <?= $_SESSION['message']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['message'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<form action="index.php?page=proses_pendaftaran" method="POST" enctype="multipart/form-data" class="needs-validation fade-in-on-scroll" novalidate>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
        </div>
        <div class="col-md-6 mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="nisn" name="nisn" required pattern="[0-9]{10}">
            <div class="invalid-feedback">NISN wajib diisi dan harus 10 digit angka.</div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
            <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
        </div>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
        <div class="invalid-feedback">Alamat wajib diisi.</div>
    </div>

    <hr>

    <h4>Pilihan Jalur Pendaftaran</h4>
    <div class="mb-3">
        <label for="jalur" class="form-label">Pilih Jalur</label>
        <select class="form-select" id="jalur" name="jalur" required>
            <option value="" selected disabled>-- Pilih Jalur --</option>
            <option value="Prestasi Akademik">Prestasi Akademik</option>
            <option value="Prestasi Non-Akademik">Prestasi Non-Akademik</option>
            <option value="Afirmasi">Afirmasi (KIP)</option>
        </select>
        <div class="invalid-feedback">Silakan pilih jalur pendaftaran.</div>
    </div>

    <div id="dokumen-akademik" class="dokumen-upload mb-3" style="display: none;">
        <label for="nilai_raport_akademik" class="form-label">Nilai Rata-rata Rapor (Semester 1-5)</label>
        <input type="number" step="0.01" class="form-control required-input" id="nilai_raport_akademik" name="nilai_raport">
        <div class="invalid-feedback">Nilai rata-rata rapor wajib diisi.</div>
        <label for="file_raport" class="form-label mt-2">Upload Scan Rapor (PDF)</label>
        <input type="file" class="form-control" id="file_raport" name="file_raport" accept=".pdf">
    </div>

    <div id="dokumen-non-akademik" class="dokumen-upload mb-3" style="display: none;">
        <label for="nilai_raport_non_akademik" class="form-label">Nilai Rata-rata Rapor (Semester 1-5)</label>
        <input type="number" step="0.01" class="form-control required-input" id="nilai_raport_non_akademik" name="nilai_raport">
        <div class="invalid-feedback">Nilai rata-rata rapor wajib diisi.</div>
        <label for="prestasi" class="form-label">Deskripsi Prestasi</label>
        <input type="text" class="form-control required-input" id="prestasi" name="prestasi">
        <div class="invalid-feedback">Deskripsi prestasi wajib diisi.</div>
        <label for="file_prestasi" class="form-label mt-2">Upload Sertifikat/Piagam (PDF/JPG/PNG)</label>
        <input type="file" class="form-control" id="file_prestasi" name="file_prestasi" accept=".pdf,.jpg,.jpeg,.png">
    </div>

    <div id="dokumen-afirmasi" class="dokumen-upload mb-3" style="display: none;">
        <label for="nilai_raport_afirmasi" class="form-label">Nilai Rata-rata Rapor (Semester 1-5)</label>
        <input type="number" step="0.01" class="form-control required-input" id="nilai_raport_afirmasi" name="nilai_raport">
        <div class="invalid-feedback">Nilai rata-rata rapor wajib diisi.</div>
        <label for="file_kip" class="form-label">Upload Scan Kartu Indonesia Pintar (KIP) (PDF/JPG/PNG)</label>
        <input type="file" class="form-control required-input" id="file_kip" name="file_kip" accept=".pdf,.jpg,.jpeg,.png">
        <div class="invalid-feedback">Scan KIP wajib diupload.</div>
    </div>

    <hr>

    <h4>Upload Foto</h4>
    <div class="mb-3">
        <label for="foto" class="form-label">Pas Foto (3x4, JPG/PNG)</label>
        <input type="file" class="form-control" id="foto" name="foto" required accept=".jpg,.jpeg,.png">
        <div class="invalid-feedback">Foto wajib diupload.</div>
    </div>

    <button class="btn btn-primary btn-lg" type="submit">Kirim Pendaftaran</button>
</form>