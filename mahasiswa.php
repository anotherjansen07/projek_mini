<?php
// mahasiswa.php -> Daftar Mahasiswa + Foto Profil + KTM PDF
require_once 'koneksi.php';
require_once 'helpers.php';
check_role(['mahasiswa', 'admin']);
$isAdmin = (strtolower(trim((string) ($_SESSION['role'] ?? ''))) === 'admin');

$halaman   = 'mahasiswa';
$judul     = 'Mahasiswa';
$datatable = true;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-semibold mb-0">Daftar Mahasiswa</h5>
        <?php if ($isAdmin): ?>
            <a href="tambah.php" class="btn btn-primary btn-sm">[+] Mahasiswa</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="display">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Kartu</th>
                        <?php if ($isAdmin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM mahasiswa ORDER BY nim");
                    while ($row = $res->fetch_assoc()) {
                        $foto    = (string) ($row['foto'] ?? '');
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
                                    <?= e(strtoupper(substr((string) ($row['nama'] ?? '?'), 0, 1))) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($row['nim']) ?></td>
                        <td><?= e($row['nama']) ?></td>
                        <td><?= e($row['kota']) ?></td>
                        <td class="text-nowrap">
                            <a href="cetak_ktm.php?nim=<?= urlencode($row['nim']) ?>" target="_blank"
                               class="btn btn-info btn-sm text-dark fw-semibold">KTM PDF</a>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="text-nowrap">
                                <a href="edit.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-success btn-sm">EDIT</a>
                                <a href="hapus.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?');">DELETE</a>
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