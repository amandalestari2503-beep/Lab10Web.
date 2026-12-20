<?php
$db = new Database();
$daftar = $db->getAllBarang();
?>
<h2>Daftar Barang</h2>
<a href="/lab10_php_oop/barang/tambah">+ Tambah Barang</a><br><br>

<?php if (empty($daftar)): ?>
    <p>Belum ada barang.</p>
<?php else: ?>
<table>
    <tr>
        <th>ID</th><th>Kategori</th><th>Nama</th><th>Gambar</th>
        <th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php foreach ($daftar as $row): ?>
    <tr>
        <td><?= (int)$row["id_barang"] ?></td>
        <td><?= htmlspecialchars($row["kategori"]) ?></td>
        <td><?= htmlspecialchars($row["nama"]) ?></td>
        <td><?= htmlspecialchars($row["gambar"]) ?></td>
        <td>Rp <?= number_format($row["harga_beli"], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($row["harga_jual"], 0, ',', '.') ?></td>
        <td><?= (int)$row["stok"] ?></td>
        <td>
            <a href="/lab10_php_oop/barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
            <form action="/lab10_php_oop/barang/hapus" method="POST" style="display:inline"
                  onsubmit="return confirm('Yakin hapus?')">
                <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>