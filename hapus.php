<?php
// hapus.php -> Hapus Mahasiswa lewat link: hapus.php?nim=...
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['admin']);

$nim = $_GET['nim'] ?? '';

if (!empty($nim)) {
    $stmt = $conn->prepare("DELETE FROM MAHASISWA WHERE nim = ?");
    $stmt->bind_param("s", $nim);

    try {
        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION['flash'] = ['success', 'Data Mahasiswa berhasil dihapus.'];
            header("Location: mahasiswa.php");
            exit;
        }
        $pesan = 'Data ini gagal dihapus!';
    } catch (mysqli_sql_exception $e) {
        // Biasanya karena data masih dipakai di tabel lain (foreign key)
        $pesan = 'Data ini gagal dihapus karena masih dipakai di tabel lain.';
    }

    $_SESSION['flash'] = ['danger', $pesan];
    header("Location: mahasiswa.php");
    exit;
} else {
    header("Location: mahasiswa.php");
    exit;
}
?>
