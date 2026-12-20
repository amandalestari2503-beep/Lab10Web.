<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $db = new Database();
    $db->deleteArtikel($id);
}
header("Location: /lab10_php_oop/artikel/index");
exit;