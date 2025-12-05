<?php
require_once __DIR__.'/inc/functions.php';
$questions = fetchQuestions();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Avaliação</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
  <h1>Avalie nosso serviço</h1>

  <a href="admin/login.php" class="admin-btn">Acesso Administrativo</a>

  <form method="post" action="submit.php">

    <div class="questions">

<?php foreach($questions as $q): ?>
      <div class="question">
        <label><?= htmlspecialchars($q['text']) ?></label>

        <div class="scale">
  <?php for($i=0;$i<=10;$i++): ?>
            <label class="scale-item s<?= $i ?>">
              <input type="radio" name="score[<?= $q['id'] ?>]" value="<?= $i ?>" <?= $i===5?'checked':'' ?>>
              <?= $i ?>
            </label>
  <?php endfor; ?>
        </div>
      </div>
<?php endforeach; ?>

      <div class="question">
        <label>Feedback (opcional)</label>
        <textarea name="feedback" placeholder="Conte-nos mais..."></textarea>
      </div>

      <button type="submit" class="btn">Enviar Avaliação</button>
    </div>

  </form>

</main>
</body>
</html>
