<?php
require_once __DIR__.'/../inc/functions.php';
requireAdmin();
$pdo = getPDO();
$stmt = $pdo->query('SELECT * FROM avg_by_sector_question');
$rows = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h1>Dashboard</h1>
<p>
<a href="questions.php">Gerenciar Perguntas</a> |
<a href="devices.php">Dispositivos</a> |
<a href="feedbacks.php">Feedbacks Escritos</a> |
<a href="reset.php" style="color:red;font-weight:bold;">⚠ Resetar Sistema</a> |
<a href="logout.php">Sair</a>
</p>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>Setor</th><th>Pergunta</th><th>Média</th><th>Respostas</th></tr>
<?php foreach($rows as $r): ?>
<tr>
  <td><?= htmlspecialchars($r['sector_name']) ?></td>
  <td><?= htmlspecialchars($r['question_text']) ?></td>
  <td><?= htmlspecialchars($r['avg_score']) ?></td>
  <td><?= htmlspecialchars($r['responses']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
