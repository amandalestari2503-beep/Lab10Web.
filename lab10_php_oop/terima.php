<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <ul>
    <?php foreach ($_POST as $key => $value): ?>
        <?php if ($key === "pass") continue; ?>
        <li><b><?= e($key) ?></b>:
            <?= is_array($value) ? e(implode(", ", $value)) : e($value) ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Tidak ada data dikirim.</p>
<?php endif; ?>
<a href="form_input.php">Kembali</a>
</body>
</html>