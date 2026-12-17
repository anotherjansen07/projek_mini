<?php
// matakuliah.php -> Daftar Mata Kuliah (READ) dengan tombol Tambah, Edit, dan Hapus
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

$halaman   = 'matakuliah';
$judul     = 'Mata Kuliah';
$datatable = true;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <?php if ($isAdmin): ?>
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h5 class="fw-semibold mb-0">Daftar Mata Kuliah</h5>
    <div class="d-flex gap-2">
        <a href="cetak_laporan_matakuliah.php" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
            Cetak Laporan PDF
        </a>
        <?php if ($isAdmin): ?>
            <a href="tambah_matakuliah.php" class="btn btn-primary btn-sm">[+] Mata Kuliah</a>
        <?php endif; ?>
    </div>
</div>
    <?php endif; ?>

    <div class="card-body">
        <table id="example" class="display">
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <?php if ($isAdmin): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM matakuliah ORDER BY kode_mk");
                while ($row = $res->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= e($row['kode_mk']) ?></td>
                    <td><?= e($row['nama_mk']) ?></td>
                    <td><?= e($row['sks']) ?></td>
                    <?php if ($isAdmin): ?>
                        <td class="text-nowrap">
                            <a href="edit_matakuliah.php?kode_mk=<?= urlencode($row['kode_mk']) ?>" class="btn btn-success btn-sm">EDIT</a>
                            <form method="post" action="hapus_matakuliah.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <input type="hidden" name="kode_mk" value="<?= e($row['kode_mk']) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">DELETE</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>