<?php
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $db->insertUser("Budi", "budi@mail.com");
    echo "<pre>"; print_r($db->getAllUsers()); echo "</pre>";
} catch (Throwable $e) {
    echo $e->getMessage();
}