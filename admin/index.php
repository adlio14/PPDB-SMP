<?php
require_once 'templates/header.php';

// Simple router for admin pages
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = ['dashboard', 'kelola_pendaftar', 'jurnal_ranking', 'detail_siswa', 'edit_pendaftar'];

if (in_array($page, $allowed_pages)) {
    $page_path = 'pages/' . $page . '.php';
    if (file_exists($page_path)) {
        require_once $page_path;
    } else {
        echo '<div class="alert alert-danger">Halaman tidak ditemukan.</div>';
    }
} else {
    require_once 'pages/dashboard.php';
}

require_once 'templates/footer.php';
?>