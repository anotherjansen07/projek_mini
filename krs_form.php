<?php
// krs_form.php -> Form Tambah / Edit KRS / KHS
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';

check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

$id   = (int) ($_GET['id'] ?? 0);
$edit = ($id > 0);
$d    = ['idkrs' => '', 'noReg' => '', 'jadwalID' => '', 'nilai' => ''];

if ($edit && !$isAdmin) {
    flash_set('danger', 'Hanya admin yang dapat mengedit data KRS / KHS.');
    header('Location: krs.php');
    exit;
}

if ($edit) {
    $stmt = $conn->prepare("SELECT idkrs, noReg, jadwalID, nilai FROM krskhs WHERE idkrs = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $hasil = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$hasil) {
        flash_set('danger', 'Data KRS tidak ditemukan.');
        header('Location: krs.php');
        exit;
    }
    $d = $hasil;
}

// Ambil semua mahasiswa + noReg jika sudah pernah registrasi
$reg = $conn->query(
    "SELECT mh.nim, mh.nama, r.noReg, r.tanggal
     FROM mahasiswa mh
     LEFT JOIN registrasi r ON r.nim = mh.nim
     ORDER BY mh.nim, r.noReg"
)->fetch_all(MYSQLI_ASSOC);

$jdw = $conn->query(
    "SELECT j.jadwalID, j.hari, j.waktu, m.nama_mk
     FROM jadwal j
     LEFT JOIN matakuliah m ON m.kode_mk = j.kode_mk
     ORDER BY m.nama_mk, j.jadwalID"
)->fetch_all(MYSQLI_ASSOC);

$halaman   = 'krs';
$judul     = ($edit ? 'Edit' : 'Tambah') . ' KRS / KHS';
$datatable = false;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2 col-lg-7">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><?= e($judul) ?></h5>
        <form action="krs_edit.php" method="POST">
            <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">
            <input type="hidden" name="idkrs" value="<?= e($d['idkrs'] ?? '') ?>">

            <div class="mb-3">
                <label class="form-label">Registrasi (Mahasiswa)</label>
                <select class="form-select" name="noReg" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($reg as $r): ?>
                        <?php
                        $punyaReg = !empty($r['noReg']);
                        $val      = $punyaReg ? (string) (int) $r['noReg'] : 'NEW:' . $r['nim'];
                        $label    = $punyaReg
                            ? '#' . $r['noReg'] . ' - ' . $r['nim'] . ' - ' . ($r['nama'] ?? '') . ' (' . ($r['tanggal'] ?? '') . ')'
                            : $r['nim'] . ' - ' . ($r['nama'] ?? '') . ' (belum registrasi)';
                        $selected = ($punyaReg && (string) $r['noReg'] === (string) ($d['noReg'] ?? '')) ? 'selected' : '';
                        ?>
                        <option value="<?= e($val) ?>" <?= $selected ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jadwal (Mata Kuliah)</label>
                <select class="form-select" name="jadwalID" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($jdw as $j): ?>
                        <option value="<?= (int) $j['jadwalID'] ?>" <?= (string) $j['jadwalID'] === (string) ($d['jadwalID'] ?? '') ? 'selected' : '' ?>>
                            <?= e('#' . $j['jadwalID'] . ' - ' . ($j['nama_mk'] ?? '') . ' | ' . ($j['hari'] ?? '') . ' ' . substr((string) ($j['waktu'] ?? ''), 0, 5)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($isAdmin): ?>
                <div class="mb-4">
                    <label class="form-label">Nilai (KHS)</label>
                    <select class="form-select" name="nilai">
                        <option value="">-- Belum ada nilai --</option>
                        <?php foreach (['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'] as $n): ?>
                            <option value="<?= e($n) ?>" <?= $n === trim((string) ($d['nilai'] ?? '')) ? 'selected' : '' ?>><?= e($n) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <a href="krs.php" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>