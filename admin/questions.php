<?php
require_once __DIR__.'/../inc/functions.php';
requireAdmin();
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'create') {
        $text = sanitize($_POST['text']);
        $order_no = (int)$_POST['order_no'];
        $pdo->prepare('INSERT INTO questions (text, order_no) VALUES (?, ?)')->execute([$text, $order_no]);
    } elseif ($act === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM questions WHERE id = ?')->execute([$id]);
    }
    header('Location: questions.php');
    exit;
}
$questions = $pdo->query('SELECT * FROM questions ORDER BY order_no')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Perguntas</title></head><body>
<h1>Gerenciar Perguntas</h1>
<p><a href="dashboard.php">Voltar</a></p>
<form method="post">
  <input type="hidden" name="action" value="create">
  <label>Texto<br><textarea name="text"></textarea></label><br>
  <label>Ordem<br><input name="order_no" type="number" value="0"></label><br>
  <button type="submit">Criar</button>
</form>

<h2>Lista</h2>
<ul>
<?php foreach($questions as $q): ?>
  <li><?= htmlspecialchars($q['order_no'].' - '.$q['text']) ?>
    <form style="display:inline" method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $q['id'] ?>"><button>Remover</button></form>
  </li>
<?php endforeach; ?>
</ul>
</body></html>
