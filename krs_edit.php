<?php
// krs_edit.php -> Proses Tambah & Edit KRS / KHS
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';

check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_set('danger', 'Permintaan tidak valid.');
    header('Location: krs.php');
    exit;
}

$id         = (int) ($_POST['idkrs'] ?? 0);
$pilihanReg = trim((string) ($_POST['noReg'] ?? ''));
$jadwal     = (int) ($_POST['jadwalID'] ?? 0);
$edit       = (($_POST['mode'] ?? '') === 'edit');
$nilai      = $isAdmin ? (trim((string) ($_POST['nilai'] ?? '')) ?: null) : null;
$nilaiValid = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'];

if ($edit && !$isAdmin) {
    flash_set('danger', 'Hanya admin yang dapat mengedit data KRS / KHS.');
    header('Location: krs.php');
    exit;
}

if ($pilihanReg === '' || $jadwal <= 0 || ($edit && $id <= 0)
    || ($nilai !== null && !in_array($nilai, $nilaiValid, true))) {
    flash_set('danger', 'Data yang dikirim tidak valid.');
    header('Location: krs.php');
    exit;
}

// Buat noReg otomatis di tabel registrasi jika mahasiswa belum punya
$noReg = 0;
if (strpos($pilihanReg, 'NEW:') === 0) {
    $nimBaru = trim(substr($pilihanReg, 4));
    if ($nimBaru === '') {
        flash_set('danger', 'Data mahasiswa tidak valid.');
        header('Location: krs.php');
        exit;
    }

    $cek = $conn->prepare("SELECT noReg FROM registrasi WHERE nim = ? ORDER BY noReg DESC LIMIT 1");
    $cek->bind_param('s', $nimBaru);
    $cek->execute();
    $rowReg = $cek->get_result()->fetch_assoc();
    $cek->close();

    if ($rowReg) {
        $noReg = (int) $rowReg['noReg'];
    } else {
        $stmtReg = $conn->prepare("INSERT INTO registrasi (tanggal, nim) VALUES (CURDATE(), ?)");
        $stmtReg->bind_param('s', $nimBaru);
        $galatReg = null;
        if (!eksekusi($stmtReg, $galatReg)) {
            $stmtReg->close();
            flash_set('danger', pesan_galat($galatReg));
            header('Location: krs.php');
            exit;
        }
        $noReg = (int) $conn->insert_id;
        $stmtReg->close();
    }
} else {
    $noReg = (int) $pilihanReg;
}

if ($noReg <= 0) {
    flash_set('danger', 'Data registrasi mahasiswa tidak valid.');
    header('Location: krs.php');
    exit;
}

if ($edit) {
    $stmt = $conn->prepare("UPDATE krskhs SET noReg = ?, jadwalID = ?, nilai = ? WHERE idkrs = ?");
    $stmt->bind_param('iisi', $noReg, $jadwal, $nilai, $id);
    $pesanSukses = 'Data KRS / KHS berhasil diperbarui.';
} else {
    $stmt = $conn->prepare("INSERT INTO krskhs (noReg, jadwalID, nilai) VALUES (?, ?, ?)");
    $stmt->bind_param('iis', $noReg, $jadwal, $nilai);
    $pesanSukses = 'Data KRS / KHS berhasil ditambahkan.';
}

$galat = null;
if (eksekusi($stmt, $galat)) {
    flash_set('success', $pesanSukses);
} else {
    flash_set('danger', pesan_galat($galat));
}
$stmt->close();

header('Location: krs.php');
exit;