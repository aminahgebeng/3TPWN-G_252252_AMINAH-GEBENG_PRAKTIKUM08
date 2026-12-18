<aside class="sidebar">
    <h2>Cari buku</h2>
    <form action="index.php" method="get" class="form-cari">
        <?php if ($kategoriTerpilih > 0): ?>
            <input type="hidden" name="kategori" value="<?= (int) $kategoriTerpilih ?>">
        <?php endif; ?>
        <label for="cari">Judul atau penulis</label>
        <input type="text" id="cari" name="cari" value="<?= htmlspecialchars($kunci) ?>">
        <button type="submit">Cari</button>
    </form>

    <h2>Kategori</h2>
    <ul class="daftar-kategori">
        <li>
            <a href="index.php" class="<?= $kategoriTerpilih === 0 ? "aktif" : "" ?>">
                Semua kategori
            </a>
        </li>
        <?php foreach ($kategori as $id => $nama): ?>
            <li>
                <a href="index.php?kategori=<?= (int) $id ?>"
                   class="<?= $kategoriTerpilih === $id ? "aktif" : "" ?>">
                    <?= htmlspecialchars($nama) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Ringkasan</h2>
    <ul class="ringkasan">
        <li><span>Judul terdaftar</span><strong><?= (int) $ringkas["judul"] ?></strong></li>
        <li><span>Total stok</span><strong><?= (int) $ringkas["stok"] ?></strong></li>
        <li><span>Kategori</span><strong><?= count($kategori) ?></strong></li>
    </ul>
</aside>


<footer class="footer">
    <p><?= NAMA_APLIKASI ?> &mdash; Praktikum 08, Pemrograman Web Native</p>
    <p>Tanggal server: <?= date("d-m-Y") ?></p>
</footer>
</body>
</html>