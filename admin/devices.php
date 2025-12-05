<?php
require_once __DIR__.'/../inc/functions.php';
requireAdmin();
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $pdo->prepare('INSERT INTO devices (name) VALUES (?)')->execute([$name]);
    header('Location: devices.php'); exit;
}
$devices = $pdo->query('SELECT * FROM devices')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dispositivos</title></head><body>
<h1>Dispositivos</h1><p><a href="dashboard.php">Voltar</a></p>
<form method="post"><label>Nome<br><input name="name"></label><button type="submit">Criar</button></form>
<ul><?php foreach($devices as $d): ?><li><?= htmlspecialchars($d['name']) ?></li><?php endforeach; ?></ul>
</body></html>
