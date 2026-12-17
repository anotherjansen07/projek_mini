<?php
// dosen.php -> Daftar Dosen + Foto Profil + Cetak Laporan PDF
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

$halaman   = 'dosen';
$judul     = 'Dosen';
$datatable = true;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Daftar Dosen</h5>
        <div class="d-flex gap-2">
            <a href="cetak_laporan_dosen.php" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
                Cetak Laporan PDF
            </a>
            <?php if ($isAdmin): ?>
                <a href="tambah_dosen.php" class="btn btn-primary btn-sm">[+] Dosen</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="display">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>NIK</th>
                        <th>Nama Dosen</th>
                        <?php if ($isAdmin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM dosen ORDER BY nik");
                    while ($row = $res->fetch_assoc()) {
                        $foto = $row['foto'] ?? '';
                        $adaFoto = ($foto !== '' && file_exists('uploads/' . basename($foto)));
                    ?>
                    <tr>
                        <td>
                            <?php if ($adaFoto): ?>
                                <img src="uploads/<?= e(basename($foto)) ?>" alt="Foto"
                                     class="rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center fw-bold"
                                     style="width: 45px; height: 45px;">
                                    <?= e(strtoupper(substr((string) ($row['namaDosen'] ?? '?'), 0, 1))) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($row['nik']) ?></td>
                        <td><?= e($row['namaDosen']) ?></td>
                        <?php if ($isAdmin): ?>
                            <td class="text-nowrap">
                                <a href="edit_dosen.php?nik=<?= urlencode($row['nik']) ?>" class="btn btn-success btn-sm">EDIT</a>
                                <form method="post" action="hapus_dosen.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <input type="hidden" name="nik" value="<?= e($row['nik']) ?>">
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
</div>

<?php require_once 'layout_bawah.php'; ?>