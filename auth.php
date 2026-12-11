<?php
// auth.php - penjaga halaman dan pemeriksa peran
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

function butuhPeran(string $peran): void
{
    if (($_SESSION["peran"] ?? "") !== $peran) {
        http_response_code(403);
        exit("Halaman ini hanya untuk " . htmlspecialchars($peran) . ".");
    }
}
?>
