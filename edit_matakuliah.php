<?php
// edit_matakuliah.php -> Form ubah Matakuliah (UPDATE)
require_once 'koneksi.php';
require_once 'fungsi.php';
require_once 'helpers.php';
check_role(['admin']);

$halaman = 'matakuliah';
$judul   = 'Edit Matakuliah';
$error   = '';

// Kunci data yang diubah (dari link ?kode_mk=... atau input tersembunyi saat submit)
$target = $_GET['kode_mk'] ?? $_POST['kode_mk_lama'] ?? '';
if ($target === '') {
    header("Location: matakuliah.php");
    exit;
}

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM MATAKULIAH WHERE kode_mk = ?");
$stmt->bind_param("s", $target);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    flash_set('danger', 'Data mata kuliah tidak ditemukan.');
    header("Location: matakuliah.php");
    exit;
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nama_mk' => '', 'sks' => ''];
    foreach ($data as $f => $v) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if (in_array('', $data, true)) {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!ctype_digit($data['sks']) || (int)$data['sks'] < 1 || (int)$data['sks'] > 6) {
        $error = 'SKS harus berupa angka 1 sampai 6.';
    } else {
        $stmt = $conn->prepare("UPDATE MATAKULIAH SET nama_mk = ?, sks = ? WHERE kode_mk = ?");
        $params = array_merge(array_values($data), [$target]);
        $stmt->bind_param("sis", ...$params);

        if (eksekusi($stmt, $galat)) {
            $stmt->close();
            flash_set('success', 'Data mata kuliah berhasil diperbarui.');
            header("Location: matakuliah.php");
            exit;
        }
        $error = pesan_galat($galat);
        $stmt->close();
    }
    $row = array_merge($row, $data); // tampilkan kembali isian terakhir
}
require 'layout_atas.php';
?>
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Matakuliah</h5>
                        <a href="matakuliah.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="post" class="col-md-6 px-0">
                            <input type="hidden" name="kode_mk_lama" value="<?= e($target) ?>">

                            <div class="mb-3">
                                <label class="form-label">Kode MK</label>
                                <input type="text" class="form-control" value="<?= e($row['kode_mk']) ?>" readonly>
                                <div class="form-text">Kode MK adalah kunci data dan tidak dapat diubah.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Matakuliah</label>
                                <input type="text" name="nama_mk" class="form-control" value="<?= e($row['nama_mk']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">SKS</label>
                                <input type="number" name="sks" class="form-control" value="<?= e($row['sks']) ?>" min="1" max="6" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="matakuliah.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
<?php require 'layout_bawah.php'; ?>