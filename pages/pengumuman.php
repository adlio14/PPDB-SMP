<h3>Cek Pengumuman Hasil Seleksi</h3>
<p>Masukkan nomor pendaftaran Anda untuk melihat hasil seleksi.</p>

<div class="row fade-in-on-scroll">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="index.php?page=hasil_pengumuman" method="POST">
                    <div class="mb-3">
                        <label for="no_pendaftaran" class="form-label">Nomor Pendaftaran</label>
                        <input type="text" class="form-control" id="no_pendaftaran" name="no_pendaftaran" placeholder="Contoh: PPDB25-XXXXXX" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Cek Hasil</button>
                </form>
            </div>
        </div>
    </div>
</div>