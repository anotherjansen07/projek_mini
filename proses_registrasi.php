<?php
// proses_registrasi.php
declare(strict_types=1);
require_once "koneksi.php";
require_once "helpers.php";

// Kode rahasia untuk mendaftar sebagai admin. GANTI sesuai keinginan Anda.
const KODE_ADMIN = "ADMIN";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['btn_registrasi'])) {
    header("Location: registrasi.php");
    exit();
}

$username    = clean_input($_POST['username'] ?? '');
$namaLengkap = clean_input($_POST['nama_lengkap'] ?? '');
$password    = $_POST['password'] ?? '';
$role        = $_POST['role'] ?? 'mahasiswa';
$kodeAdmin   = $_POST['kode_admin'] ?? '';

if ($username === '' || $namaLengkap === '' || $password === '') {
    header("Location: registrasi.php?status=empty");
    exit();
}

if (!in_array($role, ['admin', 'mahasiswa'], true)) {
    $role = 'mahasiswa';
}

// Jika memilih admin, kode admin harus benar
if ($role === 'admin' && !hash_equals(KODE_ADMIN, $kodeAdmin)) {
    header("Location: registrasi.php?status=kode_salah");
    exit();
}

// Cek username sudah dipakai atau belum
$stmtCheck = $koneksi->prepare("SELECT id_pengguna FROM pengguna WHERE username = ?");
$stmtCheck->bind_param("s", $username);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows > 0) {
    $stmtCheck->close();
    $koneksi->close();
    header("Location: registrasi.php?status=exists");
    exit();
}
$stmtCheck->close();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmtInsert = $koneksi->prepare(
    "INSERT INTO pengguna (username, nama_lengkap, password_hash, role) VALUES (?, ?, ?, ?)"
);
$stmtInsert->bind_param("ssss", $username, $namaLengkap, $passwordHash, $role);

$ok = $stmtInsert->execute();
$stmtInsert->close();
$koneksi->close();

header("Location: registrasi.php?status=" . ($ok ? "success" : "error"));
exit();
