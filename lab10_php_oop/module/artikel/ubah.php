<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$data = $db->getArtikel($id);

if (!$data) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}

$error = "";
$judul = $data["judul"];
$isi   = $data["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi wajib diisi.";
    } elseif ($db->updateArtikel($id, $judul, $isi)) {
        header("Location: /lab10_php_oop/artikel/index");
        exit;
    } else {
        $error = "Data gagal diperbarui.";
    }
}

$form = new Form("", "Perbarui");
$form->addField("judul", "Judul", "text", [], $judul, true);
$form->addField("isi", "Isi", "textarea", [], $isi, true);
?>
<h2>Ubah Artikel</h2>
<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>