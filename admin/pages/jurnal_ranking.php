<?php
// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $delete_sql = "DELETE FROM tbl_siswa WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    // Redirect back to the same filtered page to avoid re-submission on refresh
    $filter_param = isset($_GET['filter_jalur']) ? "&filter_jalur=" . urlencode($_GET['filter_jalur']) : '';
    header("Location: index.php?page=jurnal_ranking" . $filter_param);
    exit();
}

// Get filter value
$filter_jalur = isset($_GET['filter_jalur']) ? $_GET['filter_jalur'] : '';
?>

<h2 class="mb-4">Jurnal Ranking Pendaftar</h2>

<!-- Filter Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title">Pilih Jalur Pendaftaran</h5>
        <form method="GET">
            <input type="hidden" name="page" value="jurnal_ranking">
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

    $sql = "SELECT id, no_pendaftaran, nama, nisn, jalur, status, nilai_raport FROM tbl_siswa WHERE jalur = ? ORDER BY nilai_raport DESC";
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
                        <th>No. Pendaftaran</th>
                        <th>Nama</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $rank = 1; ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $rank++ ?></td>
                            <td><?= htmlspecialchars($row['no_pendaftaran']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['nilai_raport']) ?? '-' ?></td>
                            <td>
                                <?php 
                                $status = htmlspecialchars($row['status']);
                                $badge_class = 'bg-warning text-dark';
                                if ($status == 'Diterima') $badge_class = 'bg-success';
                                if ($status == 'Ditolak') $badge_class = 'bg-danger';
                                echo "<span class=\"badge {$badge_class}\">{$status}</span>";
                                ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="pages/detail_siswa.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="pages/edit_pendaftar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>" title="Hapus"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pendaftar untuk jalur ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
    // Re-fetch for modals
    mysqli_stmt_execute($stmt);
    $result_for_modals = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result_for_modals) > 0) {
        mysqli_data_seek($result_for_modals, 0); // Reset pointer
        while($row = mysqli_fetch_assoc($result_for_modals)) {
?>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $row['id'] ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel<?= $row['id'] ?>">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data pendaftar atas nama <strong><?= htmlspecialchars($row['nama']); ?></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="index.php?page=jurnal_ranking&action=hapus&id=<?= $row['id'] ?>&filter_jalur=<?= urlencode($filter_jalur) ?>" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>
<?php
        }
    }
endif; // End check for if(!empty($filter_jalur))
?>
