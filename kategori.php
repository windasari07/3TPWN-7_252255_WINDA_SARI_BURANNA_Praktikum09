<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Daftar Kategori";
$pesan = "";
$daftar = [];

try {
    $daftar = ambilKategoriJumlah($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Daftar kategori gagal dimuat: " . $e->getMessage());
    $pesan = "Daftar kategori gagal dimuat. Coba lagi beberapa saat.";
}

$totalBuku = array_sum(array_column($daftar, "jumlah"));
$totalStok = array_sum(array_column($daftar, "stok"));

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">
                <?= count($daftar) ?> kategori, jumlah buku dihitung dengan GROUP BY.
            </p>

            <?php if ($pesan !== ""): ?>
                <p class="pesan-error"><?= htmlspecialchars($pesan) ?></p>
            <?php elseif (count($daftar) === 0): ?>
                <p class="ringkas">Belum ada kategori.</p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Jumlah buku per kategori</caption>
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jumlah judul</th>
                            <th scope="col">Total stok</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($daftar as $i => $k): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="judul-buku">
                                <a href="index.php?kategori=<?= (int) $k["id"] ?>">
                                    <?= htmlspecialchars($k["nama"]) ?>
                                </a>
                            </td>
                            <td><?= (int) $k["jumlah"] ?></td>
                            <td><?= (int) $k["stok"] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="2">Total</th>
                            <td><?= $totalBuku ?></td>
                            <td><?= $totalStok ?></td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
