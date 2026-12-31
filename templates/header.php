<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - SMP Negeri 2 Banjarnegara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/style.css" rel="stylesheet">
    <style>
    .typewriter-effect {
        animation: fadeInBottom 1.5s 0.5s ease-out forwards;
        opacity: 0;
    }

    @keyframes fadeInBottom {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .fade-in-on-scroll.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= $base_url ?>">
                <img src="<?= $base_url ?>assets/img/espheo.jpg" alt="Logo SMPN 2 Banjarnegara" width="30" height="30" class="d-inline-block align-top me-2">
                SMP Negeri 2 Banjarnegara
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=pendaftaran">Daftar Sekarang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=pengumuman">Cek Pengumuman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=jurnal">Jurnal Ranking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light" href="admin/">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">