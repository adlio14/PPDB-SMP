<?php
// Config is already loaded by index.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize all POST data
    $nama = sanitize_input($_POST['nama']);
    $nisn = sanitize_input($_POST['nisn']);
    $tanggal_lahir = sanitize_input($_POST['tanggal_lahir']);
    $alamat = sanitize_input($_POST['alamat']);
    $jalur = sanitize_input($_POST['jalur']);

    // Initialize variables for optional fields
    $nilai_raport = NULL;
    $prestasi = NULL;
    $file_raport_path = NULL;
    $file_prestasi_path = NULL;
    $file_kip_path = NULL;

    // Generate registration number
    $no_pendaftaran = generate_no_pendaftaran();

    // File upload directory
    $upload_dir = "uploads/";

    // Function to handle file uploads
    function upload_file($file_input_name, $upload_dir, $prefix) {
        if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            $file_tmp_path = $_FILES[$file_input_name]['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION));
            $new_file_name = $prefix . '_' . uniqid() . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                return 'uploads/' . $new_file_name; // Return relative path for DB
            }
        }
        return null;
    }

    // Upload mandatory photo
    $foto_path = upload_file('foto', $upload_dir, 'foto_' . $nisn);
    if ($foto_path === null) {
        $_SESSION['message'] = "Error: Gagal mengupload foto. Pastikan file tidak rusak.";
        $_SESSION['msg_type'] = "danger";
        header("Location: index.php?page=pendaftaran");
        exit();
    }

    // Handle conditional fields and uploads
    $nilai_raport = !empty($_POST['nilai_raport']) ? floatval($_POST['nilai_raport']) : NULL;

    if ($jalur == 'Prestasi Akademik') {
        $file_raport_path = upload_file('file_raport', $upload_dir, 'rapor_' . $nisn);
    } elseif ($jalur == 'Prestasi Non-Akademik') {
        $prestasi = !empty($_POST['prestasi']) ? sanitize_input($_POST['prestasi']) : NULL;
        $file_prestasi_path = upload_file('file_prestasi', $upload_dir, 'prestasi_' . $nisn);
    } elseif ($jalur == 'Afirmasi') {
        $file_kip_path = upload_file('file_kip', $upload_dir, 'kip_' . $nisn);
    }

    // Insert data into the database
    $sql = "INSERT INTO tbl_siswa (no_pendaftaran, nama, nisn, alamat, tanggal_lahir, jalur, nilai_raport, file_raport, prestasi, file_prestasi, file_kip, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssssssdsssss", 
            $no_pendaftaran, 
            $nama, 
            $nisn, 
            $alamat, 
            $tanggal_lahir, 
            $jalur, 
            $nilai_raport, 
            $file_raport_path, 
            $prestasi, 
            $file_prestasi_path, 
            $file_kip_path, 
            $foto_path
        );

        try {
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['message'] = "Pendaftaran berhasil! Nomor pendaftaran Anda adalah <strong>" . $no_pendaftaran . "</strong>. Harap simpan nomor ini untuk mengecek status pengumuman.";
                $_SESSION['msg_type'] = "success";
                header("Location: index.php?page=status_pendaftaran");
            } else {
                // This part might not be reached if exceptions are thrown, but kept as a fallback.
                $_SESSION['message'] = "Error: Gagal menyimpan data. Silakan coba lagi.";
                $_SESSION['msg_type'] = "danger";
                header("Location: index.php?page=pendaftaran");
            }
        } catch (mysqli_sql_exception $e) {
            // Check for duplicate entry error (code 1062)
            if ($e->getCode() == 1062) {
                $_SESSION['message'] = "Error: Gagal menyimpan data. NISN yang Anda masukkan sudah terdaftar.";
            } else {
                $_SESSION['message'] = "Error: Terjadi kesalahan pada database. (" . $e->getMessage() . ")";
            }
            $_SESSION['msg_type'] = "danger";
            header("Location: index.php?page=pendaftaran");
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['message'] = "Error: Terjadi kesalahan pada server. Silakan coba lagi nanti.";
        $_SESSION['msg_type'] = "danger";
        header("Location: index.php?page=pendaftaran");
    }

    mysqli_close($conn);
    exit();

} else {
    header("Location: index.php?page=pendaftaran");
    exit();
}
?>