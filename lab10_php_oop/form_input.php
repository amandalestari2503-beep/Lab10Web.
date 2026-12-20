<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "text", [], "", true);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], "", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], "L");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Jl. ...");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>