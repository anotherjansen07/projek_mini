<?php
// registrasi.php
declare(strict_types=1);
require_once "helpers.php";
init_session();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Pengguna Baru</title>
    <script>
        // Tampilkan kolom kode admin hanya jika role "Admin" dipilih
        function toggleKode() {
            var role = document.getElementById('role').value;
            document.getElementById('kode_wrap').style.display = (role === 'admin') ? 'block' : 'none';
        }
    </script>
</head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<body onload="toggleKode()">
    <h2>Form Pendaftaran Pengguna Baru</h2>
    <p>Silakan isi formulir di bawah ini untuk mendaftar akun</p>

    <?php $status = $_GET['status'] ?? ''; ?>
    <?php if ($status === 'empty'): ?>
        <p><strong>Peringatan:</strong> Semua kolom wajib diisi!</p><hr>
    <?php elseif ($status === 'exists'): ?>
        <p><strong>Gagal:</strong> Username sudah digunakan, silakan pilih username lain!</p><hr>
    <?php elseif ($status === 'kode_salah'): ?>
        <p><strong>Gagal:</strong> Kode Admin salah! Anda tidak bisa mendaftar sebagai Admin.</p><hr>
    <?php elseif ($status === 'error'): ?>
        <p><strong>Gagal:</strong> Terjadi kesalahan pada server, coba lagi.</p><hr>
    <?php elseif ($status === 'success'): ?>
        <p><strong>Berhasil:</strong> Akun berhasil dibuat! <a href="login.php">Klik di sini untuk Login</a></p><hr>
    <?php endif; ?>

    <form action="proses_registrasi.php" method="POST">
        <div class="mb-3">
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label for="nama_lengkap">Nama Lengkap:</label><br>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
        </div>

        <div class="mb-3">
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="mb-3">
            <label for="role">Peran (Role):</label><br>
            <select id="role" name="role" onchange="toggleKode()" required>
                <option value="mahasiswa" selected>Mahasiswa</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class ="mb-3" id="kode_wrap" style="display:none;">
            <label for="kode_admin">Kode Admin:</label><br>
            <input type="password" id="kode_admin" name="kode_admin" placeholder="Wajib jika memilih Admin" autocomplete="off">
        </div>
        <p><button type="submit" name="btn_registrasi">Daftar Akun</button></p>
    </form>
    <p><a href="login.php">Sudah punya akun? Login di sini</a></p>
</body>
</html>
