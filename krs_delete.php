<?php
// krs_delete.php -> Proses Hapus KRS / KHS (via POST)
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';

check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_set('danger', 'Permintaan tidak valid.');
    header('Location: krs.php');
    exit;
}

$id = (int) ($_POST['id_krs'] ?? 0);
if ($id <= 0) {
    flash_set('danger', 'ID KRS tidak valid.');
    header('Location: krs.php');
    exit;
}

$stmt = $conn->prepare("DELETE FROM krskhs WHERE id_krs = ?");
$stmt->bind_param('i', $id);

$galat = null;
if (eksekusi($stmt, $galat)) {
    flash_set('success', 'Data KRS / KHS berhasil dihapus.');
} else {
    flash_set('danger', pesan_galat($galat));
}
$stmt->close();

header('Location: krs.php');
exit;