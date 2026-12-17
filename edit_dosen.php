<?php
// edit_dosen.php -> Edit Data Dosen + Upload Foto Profil (Khusus Admin)
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';
check_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik       = trim((string) ($_POST['nik'] ?? ''));
    $namaDosen = trim((string) ($_POST['namaDosen'] ?? ''));
    $fotoLama  = !empty($_POST['foto_lama']) ? (string) $_POST['foto_lama'] : null;

    if ($nik === '' || $namaDosen === '') {
        flash_set('danger', 'NIK dan Nama Dosen wajib diisi.');
        header('Location: edit_dosen.php?nik=' . urlencode($nik));
        exit;
    }

    $fotoFinal = $fotoLama;
    $fotoBaru  = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $hasilUpload = upload_foto_profil($_FILES['foto'], $nik, 'dsn');
        if (!$hasilUpload['status']) {
            flash_set('danger', 'Gagal Upload Foto: ' . $hasilUpload['error']);
            header('Location: edit_dosen.php?nik=' . urlencode($nik));
            exit;
        }
        $fotoBaru  = $hasilUpload['filename'];
        $fotoFinal = $fotoBaru;
    }

    $stmt = $conn->prepare("UPDATE dosen SET namaDosen = ?, foto = ? WHERE nik = ?");
    $stmt->bind_param('sss', $namaDosen, $fotoFinal, $nik);

    $galat = null;
    if (eksekusi($stmt, $galat)) {
        if ($fotoBaru !== null) {
            hapus_foto_lama($fotoLama);
        }
        flash_set('success', 'Data dosen berhasil diperbarui.');
        $stmt->close();
        header('Location: dosen.php');
        exit;
    } else {
        if ($fotoBaru !== null) {
            hapus_foto_lama($fotoBaru);
        }
        flash_set('danger', pesan_galat($galat));
        $stmt->close();
        header('Location: edit_dosen.php?nik=' . urlencode($nik));
        exit;
    }
}

$nikTarget = trim((string) ($_GET['nik'] ?? ''));
if ($nikTarget === '') {
    flash_set('danger', 'Parameter NIK tidak ditemukan.');
    header('Location: dosen.php');
    exit;
}

$stmt = $conn->prepare("SELECT nik, namaDosen, foto FROM dosen WHERE nik = ?");
$stmt->bind_param('s', $nikTarget);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    flash_set('danger', 'Data dosen tidak ditemukan.');
    header('Location: dosen.php');
    exit;
}

$halaman   = 'dosen';
$judul     = 'Edit Dosen';
$datatable = false;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2 col-lg-6">
    <div class="card-header bg-white">
        <h5 class="fw-semibold mb-0">Edit Data Dosen</h5>
    </div>
    <div class="card-body p-4">
        <form action="edit_dosen.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="foto_lama" value="<?= e($data['foto'] ?? '') ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">NIK</label>
                <input type="text" class="form-control bg-light" name="nik" value="<?= e($data['nik']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Dosen</label>
                <input type="text" class="form-control" name="namaDosen" value="<?= e($data['namaDosen']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Foto Profil Saat Ini</label>
                <?php if (!empty($data['foto']) && file_exists('uploads/' . basename($data['foto']))): ?>
                    <img src="uploads/<?= e(basename($data['foto'])) ?>" alt="Foto Dosen"
                         class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                <?php else: ?>
                    <p class="text-muted small fst-italic mb-2">Belum ada foto profil.</p>
                <?php endif; ?>
                <input class="form-control" type="file" name="foto" accept="image/jpeg, image/png, image/webp">
                <div class="form-text">Format JPG/PNG/WEBP maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="dosen.php" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>