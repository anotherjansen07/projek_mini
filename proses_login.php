<?php
// proses_login.php
declare(strict_types=1);
require_once "koneksi.php";
require_once "helpers.php";
init_session();

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['btn_login'])) {
    header("Location: login.php");
    exit();
}

$usernameInput = clean_input($_POST['username'] ?? '');
$passwordInput = $_POST['password'] ?? '';

if ($usernameInput === '' || $passwordInput === '') {
    header("Location: login.php?status=failed");
    exit();
}

// 1. Cari pengguna (prepared statement -> aman dari SQL Injection)
$sql = "SELECT id_pengguna, username, nama_lengkap, password_hash, role FROM pengguna WHERE username = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $usernameInput);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // 2. Cocokkan password dengan hash
    if (password_verify($passwordInput, $user['password_hash'])) {
        regenerate_user_session($user);
        $stmt->close();
        $koneksi->close();

        // 3. Arahkan sesuai role
        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    }
}

$stmt->close();
$koneksi->close();
header("Location: login.php?status=failed");
exit();
