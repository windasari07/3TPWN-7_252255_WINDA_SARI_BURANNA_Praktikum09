<?php
// Modifikasi 2: simpan pilihan tampilan (terang/gelap) di cookie selama satu tahun.
require __DIR__ . "/auth.php";

$pilihan = ["terang", "gelap"];          // daftar putih
$tema = $_POST["tema"] ?? "";

if (in_array($tema, $pilihan, true)) {
    setcookie("tema", $tema, time() + 60 * 60 * 24 * 365, "/");
}

header("Location: index.php");
exit;
