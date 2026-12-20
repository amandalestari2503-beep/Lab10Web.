<?php
$db = new Database();
$error = "";
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi wajib diisi.";
    } elseif ($db->insertArtikel($judul, $isi)) {
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    } else {
        $error = "Data gagal disimpan.";
    }
}

$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], $judul, true);
$form->addField("isi", "Isi", "textarea", [], $isi, true);
?>
<h2>Tambah Artikel</h2>
<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>