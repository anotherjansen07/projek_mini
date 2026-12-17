<?php
// login.php
declare(strict_types=1);
require_once "helpers.php";
init_session();

// Kalau sudah login, arahkan sesuai role
if (($_SESSION['is_logged_in'] ?? false) === true) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? "admin_dashboard.php" : "index.php"));
    exit();
}

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mini Project</title>
    <link rel="icon" type="image/png" href="https://ssat.ukdw.ac.id/assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-3 mb-4 text-center text-md-start">
            <img src="https://ssat.ukdw.ac.id/assets/img/logo.png" alt="Logo UKDW" style="width: 85px; height: auto;">
            <div>
                <h1 class="h4 fw-bold mb-1 text-dark">
                    SISTEM INFORMASI AKADEMIK (SIA) - PROGRAM STUDI SISTEM INFORMASI
                </h1>
                <p class="h6 fw-semibold mb-0 text-secondary">
                    FAKULTAS TEKNOLOGI INFORMASI - UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA
                </p>
            </div>
        </div>
    </div>

    <div class="container d-flex justify-content-center align-items-center">
        <div class="card p-4 shadow-sm" style="width: 100%; max-width: 420px;">

            <?php if ($status === 'failed'): ?>
                <div class="alert alert-danger">Username atau password salah.</div>
            <?php elseif ($status === 'unauthorized'): ?>
                <div class="alert alert-warning">Silakan login terlebih dahulu.</div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label for="userIdentifier" class="form-label">Username / NIM / NIK</label>
                    <input type="text" class="form-control" id="userIdentifier" name="username"
                           placeholder="Masukkan Username / NIM / NIK" required autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1"
                           name="password" required autocomplete="current-password">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Show password</label>
                </div>
                <button type="submit" name="btn_login" class="btn btn-primary">Submit</button>
            </form>
            <p class="mt-3 mb-0"><a href="registrasi.php">Belum punya akun? Daftar di sini</a></p>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById("exampleInputPassword1");
        const showPasswordCheck = document.getElementById("exampleCheck1");
        showPasswordCheck.addEventListener("change", function () {
            passwordInput.type = this.checked ? "text" : "password";
        });
    </script>
</body>
</html>