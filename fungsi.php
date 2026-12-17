<?php
// fungsi.php -> Fungsi bantu yang dipakai semua halaman CRUD
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Amankan teks sebelum ditampilkan di HTML
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Simpan pesan sekali tampil (dipakai setelah redirect)
function flash_set($tipe, $pesan) {
    $_SESSION['flash'] = [$tipe, $pesan];
}

// Tampilkan pesan lalu hapus dari session
function flash_tampil() {
    if (!empty($_SESSION['flash'])) {
        list($tipe, $pesan) = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($tipe) . ' alert-dismissible fade show mt-4 mb-0" role="alert">'
           . e($pesan)
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Jalankan statement; kembalikan true/false dan isi pesan galat (PHP 8.1+ melempar exception)
function eksekusi($stmt, &$galat = null) {
    try {
        $ok = $stmt->execute();
        if (!$ok) {
            $galat = $stmt->error;
        }
        return $ok;
    } catch (mysqli_sql_exception $ex) {
        $galat = $ex->getMessage();
        return false;
    }
}

// Ubah pesan galat MySQL menjadi pesan yang mudah dipahami
function pesan_galat($galat) {
    if (stripos($galat, 'Duplicate') !== false) {
        return 'Data dengan kunci tersebut sudah ada.';
    }
    if (stripos($galat, 'foreign key') !== false) {
        return 'Data ini masih dipakai di tabel lain, sehingga tidak dapat diubah atau dihapus.';
    }
    return 'Terjadi kesalahan database: ' . $galat;
}
?>