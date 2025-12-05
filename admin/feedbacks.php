<?php
require_once __DIR__.'/../inc/functions.php';
requireAdmin();
$pdo = getPDO();

$rows = $pdo->query("
    SELECT e.id, e.score, e.feedback, e.created_at,
           q.text AS question
    FROM evaluations e
    JOIN questions q ON q.id = e.question_id
    WHERE COALESCE(e.feedback, '') <> ''
    ORDER BY e.id DESC
")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset='utf-8'>
<title>Feedbacks</title>
</head>
<body>
<h1>Feedbacks Escritos</h1>
<p><a href='dashboard.php'>Voltar</a></p>

<table border='1' cellpadding='6' cellspacing='0'>
<tr>
  <th>ID</th>
  <th>Pergunta</th>
  <th>Nota</th>
  <th>Feedback</th>
  <th>Data</th>
</tr>

<?php foreach($rows as $r): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= htmlspecialchars($r['question']) ?></td>
  <td><?= $r['score'] ?></td>
  <td><?= nl2br(htmlspecialchars($r['feedback'])) ?></td>
  <td><?= $r['created_at'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
