<?php
// cetak_ktm.php -> Cetak Kartu Tanda Mahasiswa Berfoto (PDF)
declare(strict_types=1);
require_once 'koneksi.php';
require_once 'helpers.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

check_role(['admin', 'mahasiswa']);

if (!isset($_GET['nim']) || trim((string) $_GET['nim']) === '') {
    die('Error: Parameter NIM tidak ditemukan!');
}
$nimTarget = trim((string) $_GET['nim']);

$stmt = $conn->prepare("SELECT nim, nama, kota, foto FROM mahasiswa WHERE nim = ?");
$stmt->bind_param('s', $nimTarget);
$stmt->execute();
$mhs = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$mhs) {
    die('Error: Data mahasiswa tidak ditemukan!');
}

// Konversi foto profil lokal menjadi Base64 Data URI agar aman & terbaca oleh Dompdf
$fotoHtml = '<div class="foto-placeholder">NO PHOTO</div>';
if (!empty($mhs['foto'])) {
    $pathFoto = __DIR__ . '/uploads/' . basename((string) $mhs['foto']);
    if (file_exists($pathFoto) && is_file($pathFoto)) {
        $tipeMime  = mime_content_type($pathFoto) ?: 'image/jpeg';
        $dataBiner = file_get_contents($pathFoto);
        if ($dataBiner !== false) {
            $base64   = 'data:' . $tipeMime . ';base64,' . base64_encode($dataBiner);
            $fotoHtml = '<img src="' . $base64 . '" class="foto-mhs" alt="Foto KTM">';
        }
    }
}

$html = '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 15px; }
    body { font-family: Helvetica, Arial, sans-serif; margin: 0; padding: 0; }
    .kartu-ktm {
        width: 340px;
        border: 2px solid #004085;
        border-radius: 10px;
        overflow: hidden;
        background-color: #ffffff;
    }
    .header-ktm {
        background-color: #004085;
        color: #ffffff;
        padding: 10px 14px;
        text-align: center;
    }
    .header-ktm h3 { margin: 0; font-size: 13px; letter-spacing: 0.5px; }
    .header-ktm p { margin: 2px 0 0 0; font-size: 9px; color: #cce5ff; }
    .body-ktm { padding: 14px; }
    .layout-table { width: 100%; border-collapse: collapse; }
    .kolom-foto { vertical-align: top; width: 85px; }
    .foto-mhs {
        width: 75px;
        height: 95px;
        object-fit: cover;
        border: 1px solid #999999;
        border-radius: 4px;
    }
    .foto-placeholder {
        width: 75px;
        height: 95px;
        background-color: #e9ecef;
        border: 1px dashed #adb5bd;
        color: #6c757d;
        font-size: 9px;
        text-align: center;
        line-height: 95px;
        border-radius: 4px;
    }
    .kolom-info { vertical-align: top; padding-left: 10px; }
    .label-field { font-size: 8px; color: #666666; text-transform: uppercase; margin-bottom: 1px; }
    .nilai-field { font-size: 11px; font-weight: bold; color: #111111; margin-bottom: 7px; }
    .footer-ktm {
        background-color: #f1f3f5;
        padding: 6px 14px;
        font-size: 8px;
        color: #495057;
        border-top: 1px solid #dee2e6;
        text-align: right;
    }
</style>
</head>
<body>
    <div class="kartu-ktm">
        <div class="header-ktm">
            <h3>KARTU TANDA MAHASISWA</h3>
            <p>SISTEM INFORMASI AKADEMIK (SIUKDW)</p>
        </div>
        <div class="body-ktm">
            <table class="layout-table">
                <tr>
                    <td class="kolom-foto">' . $fotoHtml . '</td>
                    <td class="kolom-info">
                        <div class="label-field">Nomor Induk Mahasiswa</div>
                        <div class="nilai-field">' . htmlspecialchars((string) $mhs['nim'], ENT_QUOTES, 'UTF-8') . '</div>
                        <div class="label-field">Nama Lengkap</div>
                        <div class="nilai-field">' . htmlspecialchars((string) $mhs['nama'], ENT_QUOTES, 'UTF-8') . '</div>
                        <div class="label-field">Kota Asal</div>
                        <div class="nilai-field">' . htmlspecialchars((string) ($mhs['kota'] ?? '-'), ENT_QUOTES, 'UTF-8') . '</div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="footer-ktm">
            Berlaku selama tercatat sebagai mahasiswa aktif
        </div>
    </div>
</body>
</html>';

$options = new Options();
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper([0, 0, 290, 210]); // Ukuran kartu kustom (pt)
$dompdf->render();
$dompdf->stream('KTM_' . $mhs['nim'] . '.pdf', ['Attachment' => false]);
exit();