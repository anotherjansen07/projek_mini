<?php
// edit_jadwal.php -> Form ubah Jadwal (UPDATE)
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'helpers.php';
check_role(['admin']);

$halaman = 'jadwal';
$daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
// Pilihan untuk dropdown
$daftar_mk    = $conn->query("SELECT kode_mk, nama_mk FROM MATAKULIAH ORDER BY nama_mk")->fetch_all(MYSQLI_ASSOC);
$daftar_dosen = $conn->query("SELECT nik, namaDosen FROM DOSEN ORDER BY namaDosen")->fetch_all(MYSQLI_ASSOC);
$judul = 'Edit Jadwal';
$error = '';

$target = $_GET['jadwalID'] ?? $_POST['jadwalID_lama'] ?? '';
if ($target === '') {
    header("Location: jadwal.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM JADWAL WHERE jadwalID = ?");
$stmt->bind_param("s", $target);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    flash_set('danger', 'Data jadwal tidak ditemukan.');
    header("Location: jadwal.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['kode_mk' => '', 'nik' => '', 'hari' => '', 'jam_mulai' => '', 'jam_selesai' => '', 'ruang' => ''];
    foreach ($data as $f => $v) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if (in_array('', $data, true)) {
        $error = 'Semua kolom wajib diisi!';
    } elseif (!in_array($data['hari'], $daftar_hari, true)) {
        $error = 'Hari tidak valid.';
    } elseif ($data['jam_selesai'] <= $data['jam_mulai']) {
        $error = 'Jam selesai harus lebih besar dari jam mulai.';
    } else {
        $stmt = $conn->prepare("UPDATE JADWAL SET kode_mk = ?, nik = ?, hari = ?, jam_mulai = ?, jam_selesai = ?, ruang = ? WHERE jadwalID = ?");
        $params = array_merge(array_values($data), [$target]);
        $stmt->bind_param("sssssss", ...$params);

        if (eksekusi($stmt, $galat)) {
            $stmt->close();
            flash_set('success', 'Data jadwal berhasil diperbarui.');
            header("Location: jadwal.php");
            exit;
        }
        $error = pesan_galat($galat);
        $stmt->close();
    }
    $row = array_merge($row, $data);
}
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Jadwal</h5>
                        <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="post" class="col-md-6 px-0">
                            <input type="hidden" name="jadwalID_lama" value="<?= e($target) ?>">

                            <div class="mb-3">
                                <label class="form-label">ID Jadwal</label>
                                <input type="text" class="form-control" value="<?= e($row['jadwalID']) ?>" readonly>
                                <div class="form-text">ID Jadwal adalah kunci data dan tidak dapat diubah.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Matakuliah</label>
                                <select name="kode_mk" class="form-select" required>
                                    <option value="">-- Pilih Matakuliah --</option>
                                    <?php foreach ($daftar_mk as $m): ?>
                                        <option value="<?= e($m['kode_mk']) ?>" <?= (string)$row['kode_mk'] === (string)$m['kode_mk'] ? 'selected' : '' ?>><?= e($m['kode_mk'] . ' - ' . $m['nama_mk']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dosen</label>
                                <select name="nik" class="form-select" required>
                                    <option value="">-- Pilih Dosen --</option>
                                    <?php foreach ($daftar_dosen as $d): ?>
                                        <option value="<?= e($d['nik']) ?>" <?= (string)$row['nik'] === (string)$d['nik'] ? 'selected' : '' ?>><?= e($d['namaDosen']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hari</label>
                                <select name="hari" class="form-select" required>
                                    <option value="">-- Pilih Hari --</option>
                                    <?php foreach ($daftar_hari as $h): ?>
                                        <option value="<?= e($h) ?>" <?= (string)$row['hari'] === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" value="<?= e(substr($row['waktu'], 0, 5)) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" value="<?= e(substr($row['waktu'], 0, 5)) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ruang</label>
                                <input type="text" name="ruang" class="form-control" value="<?= e($row['ruang']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="jadwal.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
<?php require 'layout_bawah.php'; ?>