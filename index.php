<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$status = $_GET["status"] ?? "";

// Teks pesan hanya diambil dari daftar putih, bukan dari URL.
$teksStatus = [
    "tambah"    => ["Buku baru berhasil disimpan.", "pesan-sukses"],
    "ubah"      => ["Perubahan berhasil disimpan.", "pesan-sukses"],
    "hapus"     => ["Buku berhasil dihapus.", "pesan-sukses"],
    "tidak-ada" => ["Buku tidak ditemukan.", "pesan-error"],
    "token"     => ["Token formulir tidak sah.", "pesan-error"],
];

$pesan = "";
$kelasPesan = "";

if (isset($teksStatus[$status])) {
    [$pesan, $kelasPesan] = $teksStatus[$status];
}

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
    $kelasPesan = "pesan-error";
}

$tema = $_COOKIE["tema"] ?? "terang";
if (!in_array($tema, ["terang", "gelap"], true)) {
    $tema = "terang";
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <form action="tema.php" method="post" class="pilih-tema">
                <button type="submit" name="tema" value="terang">Terang</button>
                <button type="submit" name="tema" value="gelap">Gelap</button>
            </form>
            <p class="ringkas">
                Menampilkan <?= count($buku) ?> dari <?= $ringkas["judul"] ?> judul
                <?php if ($kunci !== ""): ?>
                    untuk kata kunci &ldquo;<?= htmlspecialchars($kunci) ?>&rdquo;
                <?php endif; ?>
            </p>

            <?php if ($pesan !== ""): ?>
                <p class="<?= $kelasPesan ?>"><?= $pesan ?></p>
            <?php endif; ?>

            <?php if ($buku === []): ?>
                <p class="ringkas">Tidak ada buku yang cocok. Coba kata kunci lain.</p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
                    <thead>
                        <tr>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Diubah</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($buku as $b): ?>
                        <tr>
                            <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                            <td><?= htmlspecialchars($b["penulis"]) ?></td>
                            <td><?= htmlspecialchars($b["kategori"]) ?></td>
                            <td><?= $b["tahun"] ?></td>
                            <td><?= $b["stok"] ?> &middot; <?= labelStok((int) $b["stok"]) ?></td>
                            <td><?= date("d-m-Y H:i", strtotime($b["diubah_pada"])) ?></td>
                             <td class="aksi">
                                <?php if ($_SESSION["peran"] === "admin"): ?>
                                    <a href="ubah.php?id=<?= (int) $b["id"] ?>">Ubah</a>
                                    <form action="hapus.php" method="post" class="form-hapus">
                                        <input type="hidden" name="id" value="<?= (int) $b["id"] ?>">
                                        <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                                        <button type="submit" class="tautan-bahaya">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <span class="ringkas">&mdash;</span>
                                <?php endif; ?>

                            </td>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
