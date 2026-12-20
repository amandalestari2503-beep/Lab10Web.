<?php
$db = new Database();
$error = "";
$kategori = "Elektronik";
$nama = "";
$gambar = "";
$harga_beli = "";
$harga_jual = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategori   = trim($_POST["kategori"] ?? "");
    $nama       = trim($_POST["nama"] ?? "");
    $gambar     = trim($_POST["gambar"] ?? "");
    $harga_beli = trim($_POST["harga_beli"] ?? "");
    $harga_jual = trim($_POST["harga_jual"] ?? "");
    $stok       = trim($_POST["stok"] ?? "");

    $opsi = ["options" => ["min_range" => 0]];

    if ($kategori === "" || $nama === "") {
        $error = "Kategori dan nama wajib diisi.";
    } elseif (mb_strlen($nama) > 30) {
        $error = "Nama maksimal 30 karakter.";
    } elseif (filter_var($harga_beli, FILTER_VALIDATE_INT, $opsi) === false
           || filter_var($harga_jual, FILTER_VALIDATE_INT, $opsi) === false
           || filter_var($stok, FILTER_VALIDATE_INT, $opsi) === false) {
        $error = "Harga beli, harga jual, dan stok harus berupa angka bulat (0 atau lebih).";
    } elseif ($db->insertBarang($kategori, $nama, $gambar, (int)$harga_beli, (int)$harga_jual, (int)$stok)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        $error = "Data gagal disimpan.";
    }
}

$form = new Form("", "Simpan");
$form->addField("kategori", "Kategori", "select", [
    "Elektronik" => "Elektronik", "Fashion" => "Fashion",
    "Makanan" => "Makanan", "Lainnya" => "Lainnya"
], $kategori, true);
$form->addField("nama", "Nama Barang", "text", [], $nama, true);
$form->addField("gambar", "Nama File Gambar", "text", [], $gambar);
$form->addField("harga_beli", "Harga Beli", "text", [], $harga_beli, true);
$form->addField("harga_jual", "Harga Jual", "text", [], $harga_jual, true);
$form->addField("stok", "Stok", "text", [], $stok, true);
?>
<h2>Tambah Barang</h2>
<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>