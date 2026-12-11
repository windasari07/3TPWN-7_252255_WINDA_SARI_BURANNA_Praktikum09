<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// GET: tampilkan halaman konfirmasi (hanya membaca data)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $id = (int) ($_GET["id"] ?? 0);
    $buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

    if ($buku === false) {
        header("Location: index.php?status=tidak-ada");
        exit;
    }

    $judulHalaman = "Hapus Buku";
    require __DIR__ . "/partials/header.php";
    ?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="pesan-error">
                Yakin ingin menghapus &ldquo;<?= htmlspecialchars($buku["judul"]) ?>&rdquo;
                karya <?= htmlspecialchars($buku["penulis"]) ?>?
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <form action="hapus.php" method="post">
                <input type="hidden" name="id" value="<?= (int) $buku["id"] ?>">
                <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                <button type="submit" class="tombol-bahaya">Ya, hapus</button>
                <a href="index.php">Batal</a>
            </form>
        </main>
    <?php
    require __DIR__ . "/partials/footer.php";
    exit;
}

// POST: benar-benar menghapus
if (!tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) === 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

header("Location: index.php?status=hapus");
exit;