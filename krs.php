<?php
// krs.php -> Daftar KRS / KHS
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'fungsi.php';

check_role(['mahasiswa', 'admin']);
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');

$result = $conn->query(
    "SELECT k.idkrs, k.nilai, r.nim, r.tanggal, mh.nama, m.kode_mk, m.nama_mk, m.sks
     FROM krskhs k
     LEFT JOIN registrasi r ON r.noReg = k.noReg
     LEFT JOIN mahasiswa mh ON mh.nim = r.nim
     LEFT JOIN jadwal j     ON j.jadwalID = k.jadwalID
     LEFT JOIN matakuliah m ON m.kode_mk = j.kode_mk
     ORDER BY k.idkrs"
);

$halaman   = 'krs';
$judul     = 'Data KRS / KHS';
$datatable = true;
require_once 'layout_atas.php';
?>

<div class="card border-0 shadow-sm mt-2">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-semibold mb-0">KRS / KHS</h5>
            <small class="text-muted">KRS adalah mata kuliah yang diambil, KHS adalah nilainya.</small>
        </div>
    <div class="d-flex gap-2">
        <a href="cetak_laporan_krs.php" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
            Cetak Laporan PDF
        </a>
        <a href="krs_form.php" class="btn btn-primary btn-sm">[+] KRS</a>
    </div>
</div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mahasiswa</th>
                        <th>Tgl Registrasi</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai</th>
                        <?php if ($isAdmin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($row['idkrs']) ?></td>
                        <td><?= e(($row['nama'] ?? '') . ' (' . ($row['nim'] ?? '') . ')') ?></td>
                        <td><?= e($row['tanggal'] ?? '') ?></td>
                        <td><?= e(($row['nama_mk'] ?? '') . ' (' . ($row['kode_mk'] ?? '') . ')') ?></td>
                        <td><?= e($row['sks'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($row['nilai'])): ?>
                                <span class="badge bg-primary"><?= e($row['nilai']) ?></span>
                            <?php else: ?>
                                <em class="text-muted">belum ada</em>
                            <?php endif; ?>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="text-nowrap">
                                <a href="krs_form.php?id=<?= (int) $row['idkrs'] ?>" class="btn btn-success btn-sm">EDIT</a>
                                <form method="post" action="krs_delete.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data KRS #<?= (int) $row['idkrs'] ?> ini?');">
                                    <input type="hidden" name="idkrs" value="<?= (int) $row['idkrs'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">DELETE</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'layout_bawah.php'; ?>