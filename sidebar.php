<?php
// sidebar.php -> Menu samping yang dipakai semua halaman.
// Setiap halaman mengisi $halaman supaya menu yang aktif ikut menyala.
$halaman = $halaman ?? '';
?>
<div class="nav flex-column nav-pills me-3">
    <a class="nav-link" href="index.php">Home</a>
    <a class="nav-link <?= $halaman === 'mahasiswa'  ? 'active' : '' ?>" href="mahasiswa.php">Mahasiswa</a>
    <a class="nav-link <?= $halaman === 'dosen'      ? 'active' : '' ?>" href="dosen.php">Dosen</a>
    <a class="nav-link <?= $halaman === 'matakuliah' ? 'active' : '' ?>" href="matakuliah.php">Mata Kuliah</a>
    <a class="nav-link <?= $halaman === 'jadwal'     ? 'active' : '' ?>" href="jadwal.php">Jadwal</a>
    <a class="nav-link <?= $halaman === 'krs'     ? 'active' : '' ?>" href="krs.php">Krs/Khs</a>
</div>