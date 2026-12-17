<?php
// hapus_matakuliah.php -> Hapus Matakuliah (DELETE). Hanya menerima POST dari tombol DELETE di matakuliah.php
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'helpers.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunci = trim($_POST['kode_mk'] ?? '');

    if ($kunci !== '') {
        $stmt = $conn->prepare("DELETE FROM MATAKULIAH WHERE kode_mk = ?");
        $stmt->bind_param("s", $kunci);

        if (eksekusi($stmt, $galat)) {
            if ($stmt->affected_rows > 0) {
                flash_set('success', 'Data mata kuliah berhasil dihapus.');
            } else {
                flash_set('warning', 'Data mata kuliah tidak ditemukan.');
            }
        } else {
            flash_set('danger', pesan_galat($galat));
        }
        $stmt->close();
    }
}
header("Location: matakuliah.php");
exit;
?>