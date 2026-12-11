<?php
// Modifikasi 3: catat waktu "keluar semua", lalu akhiri sesi di perangkat ini.
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

$id = (int) $_SESSION["id"];

$stmt = mysqli_prepare($koneksi, "UPDATE pengguna SET keluar_semua_pada = NOW() WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

catatLog($koneksi, "keluar-semua", "Semua sesi diakhiri");

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
