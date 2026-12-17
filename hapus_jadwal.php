<?php
// hapus_jadwal.php -> Hapus Jadwal (DELETE). Hanya menerima POST dari tombol DELETE di jadwal.php
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'helpers.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunci = trim($_POST['jadwalID'] ?? '');

    if ($kunci !== '') {
        $stmt = $conn->prepare("DELETE FROM JADWAL WHERE jadwalID = ?");
        $stmt->bind_param("s", $kunci);

        if (eksekusi($stmt, $galat)) {
            if ($stmt->affected_rows > 0) {
                flash_set('success', 'Data jadwal berhasil dihapus.');
            } else {
                flash_set('warning', 'Data jadwal tidak ditemukan.');
            }
        } else {
            flash_set('danger', pesan_galat($galat));
        }
        $stmt->close();
    }
}
header("Location: jadwal.php");
exit;
?>