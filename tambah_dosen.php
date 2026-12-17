<?php
// tambah_dosen.php -> Tambah Data Dosen + Upload Foto
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['admin']); // Hanya admin yang dapat mengakses halaman ini

$error     = '';
$nik       = '';
$namaDosen = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik       = trim((string) ($_POST['nik'] ?? ''));
    $namaDosen = trim((string) ($_POST['namaDosen'] ?? ''));

    // Validasi input sesuai tipe data kolom di tabel dosen
    if ($nik === '' || $namaDosen === '') {
        $error = 'NIK dan Nama Dosen wajib diisi.';
    } elseif (strlen($nik) > 7) {
        $error = 'NIK maksimal 7 karakter.';
    } elseif (strlen($namaDosen) > 100) {
        $error = 'Nama Dosen maksimal 100 karakter.';
    } else {
        // Cek apakah NIK sudah terdaftar (Primary Key)
        $cek = $conn->prepare("SELECT nik FROM dosen WHERE nik = ?");
        $cek->bind_param("s", $nik);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'NIK sudah terdaftar. Gunakan NIK lain.';
        } else {
            $namaFileFoto = null; // Default NULL sesuai struktur tabel

            // Proses upload foto jika ada file yang dipilih
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Terjadi kesalahan saat mengunggah foto.';
                } else {
                    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
                    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                    $ukuranMax = 2 * 1024 * 1024; // Maksimal 2MB

                    if (!in_array($ext, $ekstensiValid, true)) {
                        $error = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
                    } elseif ($_FILES['foto']['size'] > $ukuranMax) {
                        $error = 'Ukuran foto maksimal 2MB.';
                    } else {
                        $folderUpload = __DIR__ . '/uploads/';
                        if (!is_dir($folderUpload)) {
                            mkdir($folderUpload, 0755, true);
                        }

                        // Buat nama file unik agar tidak menimpa file mahasiswa atau dosen lain
                        $namaFileFoto = 'dosen_' . $nik . '_' . time() . '.' . $ext;
                        $tujuan = $folderUpload . $namaFileFoto;

                        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                            $error = 'Gagal menyimpan file foto ke folder uploads.';
                        }
                    }
                }
            }

            // Simpan ke database jika tidak ada error
            if ($error === '') {
                $stmt = $conn->prepare("INSERT INTO dosen (nik, namaDosen, foto) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nik, $namaDosen, $namaFileFoto);

                if ($stmt->execute()) {
                    header("Location: dosen.php");
                    exit;
                } else {
                    // Hapus file jika query database gagal
                    if ($namaFileFoto !== null && file_exists(__DIR__ . '/uploads/' . $namaFileFoto)) {
                        unlink(__DIR__ . '/uploads/' . $namaFileFoto);
                    }
                    $error = 'Gagal menyimpan data ke database: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
        $cek->close();
    }
}

$halaman = 'dosen';
$judul   = 'Tambah Dosen';
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Tambah Dosen</h5>
        <a href="dosen.php" class="btn btn-secondary btn-sm">&laquo; Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nik" class="form-label fw-semibold">NIK <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nik" name="nik" maxlength="7"
                       value="<?= e($nik) ?>" placeholder="Contoh: 1903021" required>
                <div class="form-text">Maksimal 7 karakter.</div>
            </div>

            <div class="mb-3">
                <label for="namaDosen" class="form-label fw-semibold">Nama Dosen <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="namaDosen" name="namaDosen" maxlength="100"
                       value="<?= e($namaDosen) ?>" placeholder="Masukkan nama lengkap beserta gelar" required>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (maks. 2MB).</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="dosen.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>
