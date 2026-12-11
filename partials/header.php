<?php
// Tema dibaca dari cookie untuk SEMUA halaman, hanya dari daftar putih.
$tema = $_COOKIE["tema"] ?? "terang";
if (!in_array($tema, ["terang", "gelap"], true)) {
    $tema = "terang";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman ?? "Beranda") ?> &middot; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tema-<?= $tema ?? "terang" ?>">
           <header class="navbar">
            <a class="brand" href="index.php"><?= NAMA_APLIKASI ?></a>
            <nav class="menu">
                <a href="index.php">Katalog</a>
                <?php if ($_SESSION["peran"] === "admin"): ?>
                    <a href="kategori.php">Kategori</a>
                    <a href="tambah.php">Tambah Buku</a>
                    <a href="aktivitas.php">Aktivitas</a>
                <?php endif; ?>
                <span class="akun">
                    <?= htmlspecialchars($_SESSION["nama"]) ?>
                    <span class="lencana"><?= htmlspecialchars($_SESSION["peran"]) ?></span>
                    <a href="logout.php">Keluar</a>
                    <form action="keluar-semua.php" method="post" class="form-hapus">
                        <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                        <button type="submit" class="tautan-bahaya">Keluar semua</button>
                    </form>
                </span>
            </nav>
        </header>

    <div class="tata-letak">
