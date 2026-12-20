<?php
$db = new Database();
$daftar = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a><br><br>

<?php if (empty($daftar)): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Judul</th><th>Isi</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $row): ?>
    <tr>
        <td><?= (int)$row["id"] ?></td>
        <td><?= htmlspecialchars($row["judul"]) ?></td>
        <td><?= htmlspecialchars($row["isi"]) ?></td>
        <td>
            <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
            <form action="/lab10_php_oop/artikel/hapus" method="POST" style="display:inline"
                  onsubmit="return confirm('Yakin hapus?')">
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>