<?php
require_once 'koneksi.php';

// layout_atas.php -> Bagian atas halaman (head, bar biru, sidebar)
require_once __DIR__ . '/fungsi.php';
$halaman = $halaman ?? '';
$judul   = $judul ?? 'Sistem Akademik';
$nama    = htmlspecialchars((string) ($_SESSION['nama'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8');
$role    = htmlspecialchars((string) ($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?></title>
    <link rel="icon" type="image/png" href="https://ssat.ukdw.ac.id/assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.dataTables.min.css">
  </head>
  <body class="bg-light d-flex flex-column min-vh-100">

    <!-- Header / Navbar Biru -->
    <header class="bg-primary text-white py-3 px-4 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="index.php" class="d-flex align-items-center text-white text-decoration-none gap-2">
                <img src="https://ssat.ukdw.ac.id/assets/img/logo.png" alt="Logo" width="32" height="32" class="rounded bg-white p-1">
                <span class="fs-5 fw-semibold">Sistem Akademik</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="small">
                    Welcome, <strong><?= $nama ?></strong>
                    <span class="badge bg-light text-primary ms-1"><?= $role ?></span>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </header>

    <!-- Wrapper Sidebar & Konten Utama -->
    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row flex-grow-1">

            <!-- Sidebar Kiri -->
            <aside class="col-md-3 col-lg-2 bg-white border-end py-4 px-3">
                <?php include __DIR__ . '/sidebar.php'; ?>
            </aside>

            <!-- Konten Utama (3 div dibuka, ditutup di layout_bawah.php) -->
            <div class="col-md-9 col-lg-10 p-4">
                <?php flash_tampil(); ?>