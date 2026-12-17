<?php
// helpers.php
declare(strict_types=1);

/** Memulai sesi secara aman jika belum berjalan */
function init_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

/** Mencegah Session Fixation: ganti ID sesi saat login */
function regenerate_user_session(array $userData): void {
    init_session();
    session_regenerate_id(true);

    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id']      = $userData['id_pengguna'];
    $_SESSION['username']     = $userData['username'];
    $_SESSION['nama']         = $userData['nama_lengkap'];
    $_SESSION['role']         = $userData['role'];
    $_SESSION['last_login']   = time();
}

/**
 * Hanya merapikan input (hapus spasi di awal/akhir).
 * Escape HTML dilakukan SAAT MENAMPILKAN (htmlspecialchars), bukan saat menyimpan.
 */
function clean_input(string $data): string {
    return trim($data);
}

/** Memastikan pengguna sudah login */
function check_auth(): void {
    init_session();
    if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
        header("Location: login.php?status=unauthorized");
        exit();
    }
}

/** Middleware RBAC: hanya role tertentu yang boleh masuk */
function check_role(array $allowedRoles): void {
    check_auth();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo "<h1 style='color:red; text-align:center; margin-top:50px;'>403 Akses Ditolak!</h1>";
        echo "<p style='text-align:center;'>Anda tidak memiliki izin untuk mengakses halaman ini.</p>";
        echo "<p style='text-align:center;'><a href='index.php'>Kembali ke Beranda</a></p>";
        exit();
    }
}

function format_tanggal_indo(?string $datetime): string {
    if (empty($datetime)) {
        return '-';
    }
    return date('d-m-Y H:i', strtotime($datetime));
}

function upload_foto_profil(array $fileInput, string $kode, string $prefix = 'mhs', string $targetDir = 'uploads/'): array {
    if (!isset($fileInput['error']) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return ['status' => true, 'filename' => null, 'error' => ''];
    }

    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat mengunggah berkas.'];
    }

    // Validasi ukuran maksimal 2 MB
    $maxSize = 2 * 1024 * 1024;
    if ($fileInput['size'] > $maxSize) {
        return ['status' => false, 'filename' => null, 'error' => 'Ukuran foto maksimal 2 MB!'];
    }

    // Validasi tipe MIME asli menggunakan Fileinfo (magic bytes)
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileInput['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!array_key_exists($mimeType, $allowedMimes)) {
        return ['status' => false, 'filename' => null, 'error' => 'Format berkas tidak valid! Hanya JPG, PNG, atau WEBP.'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $kodeAman    = preg_replace('/[^a-zA-Z0-9_-]/', '', $kode);
    $ext         = $allowedMimes[$mimeType];
    $newFileName = $prefix . '_' . $kodeAman . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $destination = rtrim($targetDir, '/\\') . '/' . $newFileName;

    if (move_uploaded_file($fileInput['tmp_name'], $destination)) {
        return ['status' => true, 'filename' => $newFileName, 'error' => ''];
    }

    return ['status' => false, 'filename' => null, 'error' => 'Gagal menyimpan berkas ke folder uploads/.'];
}

function hapus_foto_lama(?string $fileName, string $targetDir = 'uploads/'): void {
    if (!empty($fileName)) {
        $filePath = rtrim($targetDir, '/\\') . '/' . basename($fileName);
        if (file_exists($filePath) && is_file($filePath)) {
            unlink($filePath);
        }
    }
}