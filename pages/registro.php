<?php
$base = '../'; $title = 'Registro'; $robots = 'noindex,nofollow'; require '../includes/db.php'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = trim($_POST['nombre_empresa'] ?? ''); $c = trim($_POST['correo'] ?? ''); $p = $_POST['password'] ?? '';
  $rol = in_array($_POST['rol'] ?? '', ['comprador', 'vendedor']) ? $_POST['rol'] : 'comprador';
  if ($n === '' || !filter_var($c, FILTER_VALIDATE_EMAIL) || strlen($p) < 6) $err = 'Revisa los datos (contraseña mínimo 6 caracteres).';
  else {
    $q = $pdo->prepare('SELECT 1 FROM usuarios WHERE correo=?'); $q->execute([$c]);
    if ($q->fetch()) $err = 'Ese correo ya está registrado.';
    else {
      $pdo->prepare('INSERT INTO usuarios (nombre_empresa,correo,password,rol) VALUES (?,?,?,?)')->execute([$n, $c, password_hash($p, PASSWORD_DEFAULT), $rol]);
      header('Location: login.php'); exit;
    }
  }
}
require '../includes/header.php';
?>
<form class="form" method="post"><h2>Crear cuenta</h2>
<?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
<label>Empresa<input name="nombre_empresa" required maxlength="150"></label>
<label>Correo<input type="email" name="correo" required maxlength="100"></label>
<label>Contraseña<input type="password" name="password" required></label>
<label>Quiero<select name="rol"><option value="comprador">Comprar</option><option value="vendedor">Vender</option></select></label>
<button class="btn">Registrarme</button></form>
<?php require '../includes/footer.php'; ?>
