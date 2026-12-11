<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Ubah Buku";
$errors = [];
$kategori = ambilKategori($koneksi);

// id datang dari URL saat form dibuka (GET), dan dari input hidden saat disimpan (POST).
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Nilai awal form = data lama dari database.
$isian = [
    "judul" => $buku["judul"],
    "penulis" => $buku["penulis"],
    "kategori_id" => (int) $buku["kategori_id"],
    "tahun" => (int) $buku["tahun"],
    "stok" => (int) $buku["stok"],
];

if (isset($_POST["simpan"])) {
    if (!tokenSah()) {
        header("Location: index.php?status=token");
        exit;
    }

    // Timpa dengan kiriman POST agar isian yang salah tetap tampil.
    $isian = [
        "judul" => trim($_POST["judul"] ?? ""),
        "penulis" => trim($_POST["penulis"] ?? ""),
        "kategori_id" => (int) ($_POST["kategori_id"] ?? 0),
        "tahun" => (int) ($_POST["tahun"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0),
    ];

    if ($isian["judul"] === "") {
        $errors[] = "Judul wajib diisi.";
    }
    if ($isian["penulis"] === "") {
        $errors[] = "Penulis wajib diisi.";
    }
    if (!isset($kategori[$isian["kategori_id"]])) {
        $errors[] = "Kategori belum dipilih dengan benar.";
    }
    if ($isian["tahun"] < 1900 || $isian["tahun"] > 2026) {
        $errors[] = "Tahun harus berada antara 1900 dan 2026.";
    }
    if ($isian["stok"] < 0) {
        $errors[] = "Stok tidak boleh bernilai negatif.";
    }
       $dipinjam = hitungPinjaman($koneksi, $id);

    if ($isian["stok"] < $dipinjam) {
        $errors[] = "Stok tidak boleh kurang dari jumlah buku yang sedang dipinjam ({$dipinjam}).";
    }
    if ($errors === []) {
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE buku
                SET judul = ?, penulis = ?, kategori_id = ?, tahun = ?, stok = ?
              WHERE id = ?"
        );
        mysqli_stmt_bind_param(
            $stmt, "ssiiii",
            $isian["judul"], $isian["penulis"], $isian["kategori_id"],
            $isian["tahun"], $isian["stok"], $id
        );
        mysqli_stmt_execute($stmt);

        // POST-Redirect-GET
        header("Location: index.php?status=ubah");
        exit;
    }
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">Ubah isian, lalu simpan. Nomor baris tidak dapat diubah.</p>

            <?php if ($errors !== []): ?>
                <ul class="pesan-error">
                    <?php foreach ($errors as $g): ?>
                        <li><?= htmlspecialchars($g) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form action="ubah.php" method="post" class="form-vertikal">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <input type="hidden" name="token" value="<?= tokenCsrf() ?>">

                <p><label for="judul">Judul</label>
                   <input type="text" id="judul" name="judul"
                          value="<?= htmlspecialchars($isian["judul"]) ?>" required></p>

                <p><label for="penulis">Penulis</label>
                   <input type="text" id="penulis" name="penulis"
                          value="<?= htmlspecialchars($isian["penulis"]) ?>"
                          required></p>

                <p><label for="kategori_id">Kategori</label>
                   <select id="kategori_id" name="kategori_id" required>
                    <?php foreach ($kategori as $kategoriId => $nama): ?>
                       <option value="<?= $kategoriId ?>"
                           <?= $isian["kategori_id"] === $kategoriId ? "selected" : "" ?>>
                           <?= htmlspecialchars($nama) ?>
                       </option>
                    <?php endforeach; ?>
                   </select></p>

                <p><label for="tahun">Tahun</label>
                   <input type="number" id="tahun" name="tahun" min="1900" max="2026"
                          value="<?= $isian["tahun"] ?>" required></p>

                <p><label for="stok">Stok</label>
                   <input type="number" id="stok" name="stok" min="0"
                          value="<?= $isian["stok"] ?>" required></p>
    

                <button type="submit" name="simpan">Simpan perubahan</button>
            </form>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
