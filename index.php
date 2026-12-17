<?php
// index.php
declare(strict_types=1);
require_once "helpers.php";
check_role(['mahasiswa', 'admin']); // semua yang sudah login

$nama = htmlspecialchars((string) ($_SESSION['nama'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8');
$role = htmlspecialchars((string) ($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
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
                <span class="fs-5 fw-semibold">Beranda</span>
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
                <nav class="nav flex-column nav-pills gap-1">
                    <a class="nav-link active" href="index.php">Home</a>
                    <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
                    <a class="nav-link" href="dosen.php">Dosen</a>
                    <a class="nav-link" href="matakuliah.php">Mata Kuliah</a>
                    <a class="nav-link" href="jadwal.php">Jadwal</a>
                    <a class="nav-link" href="krs.php">Krs/Khs</a>
                </nav>
            </aside>

            <!-- Konten Utama -->
            <main class="col-md-9 col-lg-10 p-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-2">Selamat Datang, <?= $nama ?></h4>
                        <p class="text-muted mb-0">
                            Anda masuk sebagai <strong><?= $role ?></strong>. Silakan pilih menu di sebelah kiri untuk mulai mengelola data.
                        </p>
                    </div>
                </div>

                <!-- Akses Cepat Menu -->
                <div class="row g-3 mt-2">
                    <div class="col-sm-6 col-xl-3">
                        <a href="mahasiswa.php" class="card border-0 shadow-sm text-decoration-none h-100">
                            <div class="card-body">
                                <h6 class="card-title text-primary mb-1">Mahasiswa</h6>
                                <p class="card-text text-muted small mb-0">Lihat dan kelola data mahasiswa.</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="dosen.php" class="card border-0 shadow-sm text-decoration-none h-100">
                            <div class="card-body">
                                <h6 class="card-title text-primary mb-1">Dosen</h6>
                                <p class="card-text text-muted small mb-0">Lihat dan kelola data dosen.</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="matakuliah.php" class="card border-0 shadow-sm text-decoration-none h-100">
                            <div class="card-body">
                                <h6 class="card-title text-primary mb-1">Mata Kuliah</h6>
                                <p class="card-text text-muted small mb-0">Lihat daftar mata kuliah.</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="jadwal.php" class="card border-0 shadow-sm text-decoration-none h-100">
                            <div class="card-body">
                                <h6 class="card-title text-primary mb-1">Jadwal</h6>
                                <p class="card-text text-muted small mb-0">Lihat jadwal perkuliahan.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </main>

        </div>
    </div>

</body>
</html>