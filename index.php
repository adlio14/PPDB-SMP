<?php
require_once 'templates/header.php';

// Simple router
$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
$allowed_pages = ['beranda', 'pendaftaran', 'proses_pendaftaran', 'pengumuman', 'hasil_pengumuman', 'status_pendaftaran', 'jurnal'];

if (in_array($page, $allowed_pages)) {
    $page_path = 'pages/' . $page . '.php';
    if (file_exists($page_path)) {
        require_once $page_path;
    } else {
        echo '<div class="alert alert-danger">Halaman tidak ditemukan.</div>';
    }
} else {
    require_once 'pages/beranda.php';
}

require_once 'templates/footer.php';
?>