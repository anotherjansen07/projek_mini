<?php
// edit.php -> Edit Data Mahasiswa + Upload Foto Profil (Khusus Admin)
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim      = trim((string) ($_POST['nim'] ?? ''));
    $nama     = trim((string) ($_POST['nama'] ?? ''));
    $kota     = trim((string) ($_POST['kota'] ?? ''));
    $fotoLama = !empty($_POST['foto_lama']) ? (string) $_POST['foto_lama'] : null;

    if ($nim === '' || $nama === '' || $kota === '') {
        flash_set('danger', 'NIM, Nama, dan Kota wajib diisi.');
        header('Location: edit.php?nim=' . urlencode($nim));
        exit;
    }

    $fotoFinal = $fotoLama;
    $fotoBaru  = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $hasilUpload = upload_foto_profil($_FILES['foto'], $nim, 'mhs');
        if (!$hasilUpload['status']) {
            flash_set('danger', 'Gagal Upload Foto: ' . $hasilUpload['error']);
            header('Location: edit.php?nim=' . urlencode($nim));
            exit;
        }
        $fotoBaru  = $hasilUpload['filename'];
        $fotoFinal = $fotoBaru;
    }

    $stmt = $conn->prepare("UPDATE mahasiswa SET nama = ?, kota = ?, foto = ? WHERE nim = ?");
    $stmt->bind_param('ssss', $nama, $kota, $fotoFinal, $nim);

    $galat = null;
    if (eksekusi($stmt, $galat)) {
        if ($fotoBaru !== null) {
            hapus_foto_lama($fotoLama);
        }
        flash_set('success', 'Data mahasiswa berhasil diperbarui.');
        $stmt->close();
        header('Location: mahasiswa.php');
        exit;
    } else {
        if ($fotoBaru !== null) {
            hapus_foto_lama($fotoBaru);
        }
        flash_set('danger', pesan_galat($galat));
        $stmt->close();
        header('Location: edit.php?nim=' . urlencode($nim));
        exit;
    }
}

$nimTarget = trim((string) ($_GET['nim'] ?? ''));
if ($nimTarget === '') {
    flash_set('danger', 'Parameter NIM tidak ditemukan.');
    header('Location: mahasiswa.php');
    exit;
}

$stmt = $conn->prepare("SELECT nim, nama, kota, foto FROM mahasiswa WHERE nim = ?");
$stmt->bind_param('s', $nimTarget);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    flash_set('danger', 'Data mahasiswa tidak ditemukan.');
    header('Location: mahasiswa.php');
    exit;
}

$halaman   = 'mahasiswa';
$judul     = 'Edit Mahasiswa';
$datatable = false;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2 col-lg-6">
    <div class="card-header bg-white">
        <h5 class="fw-semibold mb-0">Edit Data Mahasiswa</h5>
    </div>
    <div class="card-body p-4">
        <form action="edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="foto_lama" value="<?= e($data['foto'] ?? '') ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">NIM</label>
                <input type="text" class="form-control bg-light" name="nim" value="<?= e($data['nim']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama" value="<?= e($data['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kota</label>
                <input type="text" class="form-control" name="kota" value="<?= e($data['kota']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Foto Profil Saat Ini</label>
                <?php if (!empty($data['foto']) && file_exists('uploads/' . basename($data['foto']))): ?>
                    <img src="uploads/<?= e(basename($data['foto'])) ?>" alt="Foto Mahasiswa"
                         class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                <?php else: ?>
                    <p class="text-muted small fst-italic mb-2">Belum ada foto profil.</p>
                <?php endif; ?>
                <input class="form-control" type="file" name="foto" accept="image/jpeg, image/png, image/webp">
                <div class="form-text">Format JPG/PNG/WEBP maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="mahasiswa.php" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>