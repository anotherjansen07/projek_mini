<?php
$host = "sql201.infinityfree.com";
$user = "if0_43580112";
$pass = "jansen130907";
$db = "if0_43580112_db_729";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");

$conn = $koneksi;
?>