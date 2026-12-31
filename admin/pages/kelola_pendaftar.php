<?php
// Handle status updates
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    $new_status = '';

    if ($action == 'terima') {
        $new_status = 'Diterima';
    } elseif ($action == 'tolak') {
        $new_status = 'Ditolak';
    } elseif ($action == 'pending') {
        $new_status = 'Pending';
    }

    if (!empty($new_status)) {
        $update_sql = "UPDATE tbl_siswa SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $id);
        mysqli_stmt_execute($stmt);
        // Redirect to avoid re-submission on refresh
        header("Location: index.php?page=kelola_pendaftar");
        exit();
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Optional: First, delete associated files from uploads folder
    // ... (code to fetch file paths and unlink them)
    $delete_sql = "DELETE FROM tbl_siswa WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?page=kelola_pendaftar");
    exit();
}

// Fetch student data with filtering
$filter_jalur = isset($_GET['filter_jalur']) ? $_GET['filter_jalur'] : '';
$sql = "SELECT id, no_pendaftaran, nama, jalur, status, nilai_raport FROM tbl_siswa";
if (!empty($filter_jalur)) {
    $sql .= " WHERE jalur = ?";
}
$sql .= " ORDER BY tanggal_daftar DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($filter_jalur)) {
    mysqli_stmt_bind_param($stmt, "s", $filter_jalur);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<h2 class="mb-4">Kelola Pendaftar</h2>

<!-- Filter Form -->
<form method="GET" class="mb-3">
    <input type="hidden" name="page" value="kelola_pendaftar">
    <div class="row">
        <div class="col-md-4">
            <select name="filter_jalur" class="form-select">
                <option value="">-- Semua Jalur --</option>
                <option value="Prestasi Akademik" <?= ($filter_jalur == 'Prestasi Akademik') ? 'selected' : '' ?>>Prestasi Akademik</option>
                <option value="Prestasi Non-Akademik" <?= ($filter_jalur == 'Prestasi Non-Akademik') ? 'selected' : '' ?>>Prestasi Non-Akademik</option>
                <option value="Afirmasi" <?= ($filter_jalur == 'Afirmasi') ? 'selected' : '' ?>>Afirmasi</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama</th>
                        <th>Jalur</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['no_pendaftaran']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jalur']) ?></td>
                            <td><?= htmlspecialchars($row['nilai_raport']) ?></td>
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
                                    <a href="index.php?page=kelola_pendaftar&action=terima&id=<?= $row['id'] ?>" class="btn btn-sm btn-success" title="Terima"><i class="bi bi-check-lg"></i></a>
                                    <a href="index.php?page=kelola_pendaftar&action=tolak&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" title="Tolak"><i class="bi bi-x-lg"></i></a>
                                    <a href="index.php?page=kelola_pendaftar&action=pending&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Set Pending"><i class="bi bi-arrow-counterclockwise"></i></a>
                                    <a href="index.php?page=detail_siswa&id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                    <a href="index.php?page=edit_pendaftar&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else:
                    ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pendaftar.</td>
                        </tr>
                    <?php endif;
                    ?>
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
<!-- Delete Confirmation Modal (Bootstrap 5) -->
<div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel<?php echo $row['id']; ?>">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data pendaftar atas nama <strong><?php echo htmlspecialchars($row['nama']); ?></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="index.php?page=kelola_pendaftar&action=hapus&id=<?php echo $row['id']; ?>" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>
<?php
    }
}
?>