<?php
require_once __DIR__.'/../inc/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? AND password = ?');
    $stmt->execute([$u, $p]); 
    $a = $stmt->fetch();
    if ($a) {
        $_SESSION['admin_user'] = $a['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Credenciais inválidas';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login Admin</title></head><body>
<h2>Login Administrador</h2>
<?php if(!empty($error)) echo '<p style="color:red">'.$error.'</p>'; ?>
<form method="post">
  <label>Usuário<br><input name="username"></label><br>
  <label>Senha<br><input name="password" type="password"></label><br>
  <button type="submit">Entrar</button>
</form>
</body></html>
