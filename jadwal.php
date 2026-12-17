<?php
// jadwal.php -> Daftar Jadwal (READ) dengan tombol Tambah, Edit, dan Hapus
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

$halaman   = 'jadwal';
$judul     = 'Jadwal';
$datatable = true;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <?php if ($isAdmin): ?>
        <div class="card-header bg-white">
            <a href="tambah_jadwal.php" class="btn btn-primary btn-sm">[+] Jadwal</a>
        </div>
    <?php endif; ?>

    <div class="card-body">
        <table id="example" class="display">
            <thead>
                <tr>
                    <th>ID Jadwal</th>
                    <th>Matakuliah</th>
                    <th>Dosen</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Ruang</th>
                    <?php if ($isAdmin): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT j.*, m.nama_mk, d.namaDosen FROM JADWAL j LEFT JOIN MATAKULIAH m ON m.kode_mk = j.kode_mk LEFT JOIN DOSEN d ON d.nik = j.nik ORDER BY j.jadwalID");
                while ($row = $res->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= e($row['jadwalID']) ?></td>
                    <td><?= e(($row['kode_mk'] ?? '') . ' - ' . ($row['nama_mk'] ?? '')) ?></td>
                    <td><?= e($row['namaDosen'] ?? '') ?></td>
                    <td><?= e($row['hari'] ?? '') ?></td>
                    <td><?= e(substr((string) ($row['waktu'] ?? ''), 0, 5)) ?></td>
                    <td><?= e($row['ruang'] ?? '') ?></td>
                    <?php if ($isAdmin): ?>
                        <td class="text-nowrap">
                            <a href="edit_jadwal.php?jadwalID=<?= urlencode($row['jadwalID']) ?>" class="btn btn-success btn-sm">EDIT</a>
                            <form method="post" action="hapus_jadwal.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <input type="hidden" name="jadwalID" value="<?= e($row['jadwalID']) ?>">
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