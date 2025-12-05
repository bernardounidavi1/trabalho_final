<?php
require_once __DIR__.'/../inc/functions.php';
requireAdmin();
$pdo = getPDO();

if(isset($_POST['confirm'])){
    $pdo->exec("DELETE FROM evaluations");
    $pdo->exec("DELETE FROM devices");
    $pdo->exec("DELETE FROM sectors");
    $pdo->exec("DELETE FROM questions");
    $pdo->exec("INSERT INTO sectors (name) VALUES ('Recepção'), ('Vendas'), ('Caixa'), ('Estacionamento')");
    $pdo->exec("INSERT INTO devices (name) VALUES ('Tablet 1 - Recepção'), ('Tablet 2 - Vendas')");
    $pdo->exec("INSERT INTO questions (text, order_no) VALUES
        ('Como você avalia o atendimento recebido?', 1),
        ('Como você avalia a limpeza do ambiente?', 2),
        ('Como você avalia o tempo de espera?', 3)");
    header("Location: dashboard.php");
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Resetar Sistema</title></head><body>
<h1>⚠ Resetar Sistema</h1>
<p style="color:red;font-weight:bold;">Isso apagará TODAS as avaliações, dispositivos, setores e perguntas.</p>
<p>O sistema será restaurado ao estado original.</p>
<form method="post">
<button name="confirm" value="1" style="padding:10px 20px;background:red;color:#fff;font-weight:bold;border:none;border-radius:6px;">
APAGAR TUDO
</button>
</form>
<p><a href="dashboard.php">Cancelar</a></p>
</body></html>
