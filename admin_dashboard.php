<?php
// admin_dashboard.php
declare(strict_types=1);
require_once "helpers.php";
check_role(['admin']);   // hanya admin
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="icon" type="image/png" href="https://ssat.ukdw.ac.id/assets/img/logo.png">
</head>
<body>
    <h1>HELLO ADMIN</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?></p>

    <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.dataTables.min.css">
  </head>
  <body>

    <div class="container-fluid">
        <div>
            <div class="col-md-12 bg-primary py-4"></div>
        </div>

        <div class="row">
            <div class="col-md-2 min-vh-100 border">
                <div class="d-flex align-items-start mt-4">
                    <div class="nav flex-column nav-pills me-3">
                        <a class="nav-link active" href="admin_dashboard.php">Home</a>
                        <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
                        <a class="nav-link" href="dosen.php">Dosen</a>
                        <a class="nav-link" href="matakuliah.php">Mata Kuliah</a>
                        <a class="nav-link" href="jadwal.php">Jadwal</a>
                        <a class="nav-link disabled" href="#">Krs/Khs</a>
                    </div>
                </div>
            </div>
    </div>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>