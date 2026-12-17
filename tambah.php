<?php
// tambah.php -> Tambah Data Mahasiswa + Upload Foto
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['admin']); // Hanya admin yang dapat mengakses halaman ini

$error = '';
$nim   = '';
$nama  = '';
$kota  = 'Yogyakarta'; // Sesuai nilai Default pada struktur tabel

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim  = trim((string) ($_POST['nim'] ?? ''));
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $kota = trim((string) ($_POST['kota'] ?? 'Yogyakarta'));

    if ($kota === '') {
        $kota = 'Yogyakarta';
    }

    // Validasi input dasar sesuai tipe data tabel
    if ($nim === '' || $nama === '') {
        $error = 'NIM dan Nama wajib diisi.';
    } elseif (strlen($nim) > 8) {
        $error = 'NIM maksimal 8 karakter.';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (strlen($kota) > 50) {
        $error = 'Kota maksimal 50 karakter.';
    } else {
        // Cek apakah NIM sudah terdaftar (Primary Key)
        $cek = $conn->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
        $cek->bind_param("s", $nim);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'NIM sudah terdaftar. Gunakan NIM lain.';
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

                        // Buat nama file unik agar tidak saling menimpa
                        $namaFileFoto = $nim . '_' . time() . '.' . $ext;
                        $tujuan = $folderUpload . $namaFileFoto;

                        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                            $error = 'Gagal menyimpan file foto ke folder uploads.';
                        }
                    }
                }
            }

            // Simpan ke database jika tidak ada error
            if ($error === '') {
                $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, kota, foto) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $nim, $nama, $kota, $namaFileFoto);

                if ($stmt->execute()) {
                    header("Location: mahasiswa.php");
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

$halaman = 'mahasiswa';
$judul   = 'Tambah Mahasiswa';
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Tambah Mahasiswa</h5>
        <a href="mahasiswa.php" class="btn btn-secondary btn-sm">&laquo; Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nim" class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nim" name="nim" maxlength="8"
                       value="<?= e($nim) ?>" placeholder="Contoh: 23000123" required>
                <div class="form-text">Maksimal 8 karakter.</div>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                       value="<?= e($nama) ?>" placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="mb-3">
                <label for="kota" class="form-label fw-semibold">Kota <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="kota" name="kota" maxlength="50"
                       value="<?= e($kota) ?>" required>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (maks. 2MB).</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="mahasiswa.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>
