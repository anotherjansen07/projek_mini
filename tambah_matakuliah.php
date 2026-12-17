<?php
// tambah_matakuliah.php -> Tambah Data Mata Kuliah
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['admin']); // Hanya admin yang dapat mengakses halaman ini

$error   = '';
$kode_mk = '';
$nama_mk = '';
$sks     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_mk = strtoupper(trim((string) ($_POST['kode_mk'] ?? '')));
    $nama_mk = trim((string) ($_POST['nama_mk'] ?? ''));
    $sksRaw  = trim((string) ($_POST['sks'] ?? ''));

    // Validasi input sesuai tipe data kolom di tabel matakuliah
    if ($kode_mk === '' || $nama_mk === '' || $sksRaw === '') {
        $error = 'Kode MK, Nama Mata Kuliah, dan SKS wajib diisi.';
    } elseif (strlen($kode_mk) > 6) {
        $error = 'Kode MK maksimal 6 karakter.';
    } elseif (strlen($nama_mk) > 100) {
        $error = 'Nama Mata Kuliah maksimal 100 karakter.';
    } elseif (!ctype_digit($sksRaw) || (int) $sksRaw < 0 || (int) $sksRaw > 255) {
        // tinyint(3) UNSIGNED menampung angka bulat 0 sampai 255
        $error = 'SKS harus berupa angka bulat antara 0 hingga 255.';
    } else {
        $sksInt = (int) $sksRaw;

        // Cek apakah kode_mk sudah terdaftar (Primary Key)
        $cek = $conn->prepare("SELECT kode_mk FROM matakuliah WHERE kode_mk = ?");
        $cek->bind_param("s", $kode_mk);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'Kode MK sudah terdaftar. Gunakan kode lain.';
        } else {
            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $kode_mk, $nama_mk, $sksInt);

            if ($stmt->execute()) {
                header("Location: matakuliah.php");
                exit;
            } else {
                $error = 'Gagal menyimpan data ke database: ' . $stmt->error;
            }
            $stmt->close();
        }
        $cek->close();
    }

    $sks = $sksRaw;
}

$halaman = 'matakuliah';
$judul   = 'Tambah Mata Kuliah';
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Tambah Mata Kuliah</h5>
        <a href="matakuliah.php" class="btn btn-secondary btn-sm">&laquo; Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="kode_mk" class="form-label fw-semibold">Kode MK <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="kode_mk" name="kode_mk" maxlength="6"
                       value="<?= e($kode_mk) ?>" placeholder="Contoh: IF1012" required>
                <div class="form-text">Maksimal 6 karakter (otomatis huruf kapital).</div>
            </div>

            <div class="mb-3">
                <label for="nama_mk" class="form-label fw-semibold">Nama Mata Kuliah <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_mk" name="nama_mk" maxlength="100"
                       value="<?= e($nama_mk) ?>" placeholder="Masukkan nama mata kuliah" required>
            </div>

            <div class="mb-3">
                <label for="sks" class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="sks" name="sks" min="1" max="255"
                       value="<?= e($sks) ?>" placeholder="Contoh: 3" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="matakuliah.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>
