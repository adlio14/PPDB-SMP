<?php 
include_once 'config.php'; 

// Get filter value
$filter_jalur = isset($_GET['filter_jalur']) ? $_GET['filter_jalur'] : '';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Jurnal Ranking Pendaftaran</h2>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4 fade-in-on-scroll">
        <div class="card-body">
            <h5 class="card-title">Pilih Jalur Pendaftaran</h5>
            <p class="card-text">Silakan pilih jalur pendaftaran untuk melihat peringkat sementara.</p>
            <form method="GET">
                <input type="hidden" name="page" value="jurnal">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label for="filter_jalur" class="form-label">Jalur Pendaftaran</label>
                        <select name="filter_jalur" id="filter_jalur" class="form-select">
                            <option value="">-- Pilih Jalur --</option>
                            <option value="Prestasi Akademik" <?= ($filter_jalur == 'Prestasi Akademik') ? 'selected' : '' ?>>Prestasi Akademik</option>
                            <option value="Prestasi Non-Akademik" <?= ($filter_jalur == 'Prestasi Non-Akademik') ? 'selected' : '' ?>>Prestasi Non-Akademik</option>
                            <option value="Afirmasi" <?= ($filter_jalur == 'Afirmasi') ? 'selected' : '' ?>>Afirmasi</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Tampilkan Ranking</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<?php
// Only display results if a filter is selected
if (!empty($filter_jalur)):

    $sql = "SELECT nama, nisn, nilai_raport FROM tbl_siswa WHERE jalur = ? ORDER BY nilai_raport DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $filter_jalur);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
?>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5>Hasil Ranking untuk: <strong><?= htmlspecialchars($filter_jalur) ?></strong></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama</th>
                            <th>NISN (Disamarkan)</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $rank = 1; ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $rank++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= substr(htmlspecialchars($row['nisn']), 0, 4) . '******' ?></td>
                                <td><?= htmlspecialchars($row['nilai_raport']) ?? '-' ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data pendaftar untuk jalur ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php 
endif; // End check for if(!empty($filter_jalur))
?>
</div>