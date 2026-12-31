<?php
session_start();
include '../../config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $nisn = $_POST['nisn'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $jalur_pendaftaran = $_POST['jalur_pendaftaran'];
    $total_nilai = $_POST['total_nilai'];
    $status_pendaftaran = $_POST['status_pendaftaran'];

    $sql = "UPDATE pendaftar SET 
            nama_lengkap = ?,
            nisn = ?,
            jenis_kelamin = ?,
            tempat_lahir = ?,
            tanggal_lahir = ?,
            agama = ?,
            alamat = ?,
            no_hp = ?,
            email = ?,
            asal_sekolah = ?,
            jalur_pendaftaran = ?,
            total_nilai = ?,
            status_pendaftaran = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssssdssi", 
        $nama_lengkap, 
        $nisn, 
        $jenis_kelamin, 
        $tempat_lahir, 
        $tanggal_lahir, 
        $agama, 
        $alamat, 
        $no_hp, 
        $email, 
        $asal_sekolah, 
        $jalur_pendaftaran, 
        $total_nilai, 
        $status_pendaftaran, 
        $id
    );

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data pendaftar berhasil diperbarui.";
    } else {
        $_SESSION['error_message'] = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: kelola_pendaftar.php');
    exit();
} else {
    header('Location: kelola_pendaftar.php');
    exit();
}
?>