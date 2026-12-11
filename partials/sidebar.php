        <aside class="sidebar">
            <h2>Cari buku</h2>
            <form action="index.php" method="get" class="form-cari">
                <?php if (($kategoriTerpilih ?? 0) > 0): ?>
                    <input type="hidden" name="kategori" value="<?= (int) $kategoriTerpilih ?>">
                <?php endif; ?>
                <?php if (($urut ?? "judul") !== "judul"): ?>
                    <input type="hidden" name="urut" value="<?= htmlspecialchars($urut) ?>">
                <?php endif; ?>
                <label for="cari">Judul atau penulis</label>
                <input type="text" id="cari" name="cari"
                       value="<?= htmlspecialchars($kunci ?? "") ?>">
                <button type="submit">Cari</button>
            </form>

            <h2>Kategori</h2>
            <ul class="daftar-kategori">
                <li>
                    <a href="<?= htmlspecialchars(urlKatalog(0, $kunci ?? "", $urut ?? "judul")) ?>"
                       class="<?= ($kategoriTerpilih ?? 0) === 0 ? "aktif" : "" ?>">
                        Semua kategori
                    </a>
                </li>
                <?php foreach ($kategori as $id => $nama): ?>
                <li>
                    <a href="<?= htmlspecialchars(urlKatalog($id, $kunci ?? "", $urut ?? "judul")) ?>"
                       class="<?= ($kategoriTerpilih ?? 0) === $id ? "aktif" : "" ?>">
                        <?= htmlspecialchars($nama) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <h2>Ringkasan</h2>
            <ul class="ringkasan">
                <li><span>Judul terdaftar</span><strong><?= $ringkas["judul"] ?? 0
                    ?></strong></li>
                <li><span>Total stok</span><strong><?= $ringkas["stok"] ?? 0 ?></strong></li>
                <li><span>Kategori</span><strong><?= count($kategori) ?></strong></li>
            </ul>
        </aside>
