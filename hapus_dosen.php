<?php
// hapus_dosen.php -> Hapus Dosen (DELETE). Hanya menerima POST dari tombol DELETE di dosen.php
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'helpers.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunci = trim($_POST['nik'] ?? '');

    if ($kunci !== '') {
        $stmt = $conn->prepare("DELETE FROM DOSEN WHERE nik = ?");
        $stmt->bind_param("s", $kunci);

        if (eksekusi($stmt, $galat)) {
            if ($stmt->affected_rows > 0) {
                flash_set('success', 'Data dosen berhasil dihapus.');
            } else {
                flash_set('warning', 'Data dosen tidak ditemukan.');
            }
        } else {
            flash_set('danger', pesan_galat($galat));
        }
        $stmt->close();
    }
}
header("Location: dosen.php");
exit;
?>