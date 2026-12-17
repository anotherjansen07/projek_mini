<?php
// tambah_jadwal.php -> Tambah Data Jadwal Kuliah
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['admin']); // Hanya admin yang dapat mengakses halaman ini

$error       = '';
$hari        = '';
$jam_mulai   = '';
$jam_selesai = '';
$kode_mk     = '';
$grup        = 'A'; // Sesuai nilai Default pada struktur tabel
$nik         = '';
$ruang       = '';

// Ambil daftar mata kuliah dan dosen untuk pilihan dropdown
$listMk    = $conn->query("SELECT kode_mk, nama_mk FROM matakuliah ORDER BY kode_mk");
$listDosen = $conn->query("SELECT nik, namaDosen FROM dosen ORDER BY namaDosen");

$daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari        = trim((string) ($_POST['hari'] ?? ''));
    $jam_mulai   = trim((string) ($_POST['jam_mulai'] ?? ''));
    $jam_selesai = trim((string) ($_POST['jam_selesai'] ?? ''));
    $kode_mk     = trim((string) ($_POST['kode_mk'] ?? ''));
    $grup        = strtoupper(trim((string) ($_POST['grup'] ?? 'A')));
    $nik         = trim((string) ($_POST['nik'] ?? ''));
    $ruang       = trim((string) ($_POST['ruang'] ?? ''));

    if ($grup === '') {
        $grup = 'A';
    }

    // Validasi input dasar
    if ($kode_mk === '' || $nik === '' || $hari === '' || $jam_mulai === '' || $jam_selesai === '' || $ruang === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!in_array($hari, $daftarHari, true)) {
        $error = 'Pilihan hari tidak valid.';
    } elseif ($jam_selesai <= $jam_mulai) {
        $error = 'Jam selesai harus lebih akhir daripada jam mulai.';
    } elseif (strlen($grup) > 1) {
        $error = 'Grup maksimal 1 karakter (contoh: A, B, C).';
    } elseif (strlen($ruang) > 50) {
        $error = 'Ruang maksimal 50 karakter.';
    } else {
        // Format kolom waktu char(11), contoh: "07:30-10:00" (tepat 11 karakter)
        $jmShort = substr($jam_mulai, 0, 5);
        $jsShort = substr($jam_selesai, 0, 5);
        $waktu   = $jmShort . '-' . $jsShort;

        // Pastikan format time HH:MM:SS untuk kolom jam_mulai & jam_selesai
        $jmDb = strlen($jam_mulai) === 5 ? $jam_mulai . ':00' : $jam_mulai;
        $jsDb = strlen($jam_selesai) === 5 ? $jam_selesai . ':00' : $jam_selesai;

        // Simpan ke database (jadwalID otomatis karena AUTO_INCREMENT)
        $stmt = $conn->prepare(
            "INSERT INTO jadwal (hari, waktu, jam_mulai, jam_selesai, kode_mk, grup, nik, ruang)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssssss", $hari, $waktu, $jmDb, $jsDb, $kode_mk, $grup, $nik, $ruang);

        if ($stmt->execute()) {
            header("Location: jadwal.php");
            exit;
        } else {
            $error = 'Gagal menyimpan jadwal ke database: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$halaman = 'jadwal';
$judul   = 'Tambah Jadwal';
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Tambah Jadwal</h5>
        <a href="jadwal.php" class="btn btn-secondary btn-sm">&laquo; Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="kode_mk" class="form-label fw-semibold">Mata Kuliah <span class="text-danger">*</span></label>
                    <select class="form-select" id="kode_mk" name="kode_mk" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php if ($listMk): ?>
                            <?php while ($mk = $listMk->fetch_assoc()): ?>
                                <option value="<?= e($mk['kode_mk']) ?>" <?= $kode_mk === $mk['kode_mk'] ? 'selected' : '' ?>>
                                    <?= e($mk['kode_mk'] . ' - ' . $mk['nama_mk']) ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="grup" class="form-label fw-semibold">Grup <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="grup" name="grup" maxlength="1"
                           value="<?= e($grup) ?>" placeholder="A" required>
                    <div class="form-text">1 karakter (contoh: A, B).</div>
                </div>
            </div>

            <div class="mb-3">
                <label for="nik" class="form-label fw-semibold">Dosen Pengampu <span class="text-danger">*</span></label>
                <select class="form-select" id="nik" name="nik" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php if ($listDosen): ?>
                        <?php while ($dsn = $listDosen->fetch_assoc()): ?>
                            <option value="<?= e($dsn['nik']) ?>" <?= $nik === $dsn['nik'] ? 'selected' : '' ?>>
                                <?= e($dsn['nik'] . ' - ' . $dsn['namaDosen']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="hari" class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                    <select class="form-select" id="hari" name="hari" required>
                        <option value="">-- Pilih Hari --</option>
                        <?php foreach ($daftarHari as $h): ?>
                            <option value="<?= e($h) ?>" <?= $hari === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="jam_mulai" name="jam_mulai"
                           value="<?= e($jam_mulai) ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="jam_selesai" name="jam_selesai"
                           value="<?= e($jam_selesai) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="ruang" class="form-label fw-semibold">Ruang <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="ruang" name="ruang" maxlength="50"
                       value="<?= e($ruang) ?>" placeholder="Contoh: Lab Komputer 1 / R.302" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="jadwal.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>