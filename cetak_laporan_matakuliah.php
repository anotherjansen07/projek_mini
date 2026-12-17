<?php
// cetak_laporan_matakuliah.php
declare(strict_types=1);
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

check_role(['admin', 'mahasiswa']);

$result = $conn->query("SELECT kode_mk, nama_mk, sks FROM matakuliah ORDER BY kode_mk ASC");
$pencetak = htmlspecialchars((string) ($_SESSION['nama'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8')
          . ' (' . strtoupper(htmlspecialchars((string) ($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8')) . ')';
$tglCetak = format_tanggal_indo(date('Y-m-d H:i:s'));

$html = '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #222222; }
    .kop-surat { text-align: center; border-bottom: 2px solid #004085; padding-bottom: 10px; margin-bottom: 20px; }
    .kop-surat h2 { margin: 0; color: #004085; font-size: 16px; text-transform: uppercase; }
    .kop-surat p { margin: 4px 0 0 0; font-size: 10px; color: #555555; }
    .meta-info { margin-bottom: 12px; font-size: 10px; }
    table.data-tabel { width: 100%; border-collapse: collapse; }
    table.data-tabel th { background-color: #004085; color: #ffffff; font-weight: bold; text-align: left; padding: 7px; border: 1px solid #004085; }
    table.data-tabel td { padding: 6px 7px; border: 1px solid #cccccc; vertical-align: top; }
    table.data-tabel tr:nth-child(even) { background-color: #f8f9fa; }
    .footer-ttd { margin-top: 30px; text-align: right; font-size: 10px; }
</style>
</head>
<body>
    <div class="kop-surat">
        <h2>Laporan Rekapitulasi Data Mata Kuliah</h2>
        <p>Sistem Informasi Akademik Terpadu (SIUKDW) - Fakultas Teknologi Informasi</p>
    </div>
    <div class="meta-info">
        <strong>Dicetak oleh:</strong> ' . $pencetak . '<br>
        <strong>Tanggal Cetak:</strong> ' . $tglCetak . '
    </div>
    <table class="data-tabel">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 22%;">Kode MK</th>
                <th style="width: 55%;">Nama Mata Kuliah</th>
                <th style="width: 15%;">SKS</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>' . $no++ . '</td>
        <td>' . htmlspecialchars((string) $row['kode_mk'], ENT_QUOTES, 'UTF-8') . '</td>
        <td>' . htmlspecialchars((string) $row['nama_mk'], ENT_QUOTES, 'UTF-8') . '</td>
        <td>' . htmlspecialchars((string) $row['sks'], ENT_QUOTES, 'UTF-8') . '</td>
    </tr>';
}

$html .= '</tbody>
    </table>
    <div class="footer-ttd">
        <p>Yogyakarta, ' . $tglCetak . '</p>
        <br><br><br>
        <p><strong>Bagian Administrasi Akademik</strong></p>
    </div>
</body>
</html>';

$conn->close();

$options = new Options();
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Laporan_MataKuliah_SIUKDW.pdf', ['Attachment' => false]);
exit();