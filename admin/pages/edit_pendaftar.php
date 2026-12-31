<?php
// Ensure user is logged in and ID is provided
if (!isset($_SESSION['admin_logged_in']) || !isset($_GET['id'])) {
    echo '<div class="alert alert-danger">Akses ditolak atau ID tidak ditemukan.</div>';
    return; // Stop execution if not valid
}

$id = intval($_GET['id']);

// Fetch existing data for the student
$sql = "SELECT * FROM tbl_siswa WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    echo '<div class="alert alert-danger">Data pendaftar tidak ditemukan.</div>';
    return;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pendaftar'])) {
    // Get data from form
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $jalur = $_POST['jalur'];
    $nilai_raport = !empty($_POST['nilai_raport']) ? $_POST['nilai_raport'] : null;
    $status = $_POST['status'];

    // Update query
    $update_sql = "UPDATE tbl_siswa SET nama = ?, nisn = ?, jalur = ?, nilai_raport = ?, status = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "sssssi", $nama, $nisn, $jalur, $nilai_raport, $status, $id);
    
    if (mysqli_stmt_execute($update_stmt)) {
        echo '<div class="alert alert-success">Data pendaftar berhasil diperbarui. Kembali ke <a href="index.php?page=kelola_pendaftar">daftar pendaftar</a>.</div>';
        // Refresh data after update
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $siswa = mysqli_fetch_assoc($result);
    } else {
        echo '<div class="alert alert-danger">Gagal memperbarui data.</div>';
    }
}
?>

<h2 class="mb-4">Edit Data Pendaftar</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="index.php?page=edit_pendaftar&id=<?= $id ?>">
            <input type="hidden" name="update_pendaftar" value="1">

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="nisn" class="form-label">NISN</label>
                <input type="text" class="form-control" id="nisn" name="nisn" value="<?= htmlspecialchars($siswa['nisn']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="jalur" class="form-label">Jalur Pendaftaran</label>
                <select class="form-select" id="jalur" name="jalur" required>
                    <option value="Prestasi Akademik" <?= ($siswa['jalur'] == 'Prestasi Akademik') ? 'selected' : '' ?>>Prestasi Akademik</option>
                    <option value="Prestasi Non-Akademik" <?= ($siswa['jalur'] == 'Prestasi Non-Akademik') ? 'selected' : '' ?>>Prestasi Non-Akademik</option>
                    <option value="Afirmasi" <?= ($siswa['jalur'] == 'Afirmasi') ? 'selected' : '' ?>>Afirmasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="nilai_raport" class="form-label">Nilai Rata-rata Raport</label>
                <input type="number" step="0.01" class="form-control" id="nilai_raport" name="nilai_raport" value="<?= htmlspecialchars($siswa['nilai_raport']) ?>">
                <div class="form-text">Hanya diisi untuk jalur prestasi.</div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status Pendaftaran</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Pending" <?= ($siswa['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                    <option value="Diterima" <?= ($siswa['status'] == 'Diterima') ? 'selected' : '' ?>>Diterima</option>
                    <option value="Ditolak" <?= ($siswa['status'] == 'Ditolak') ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php?page=kelola_pendaftar" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>