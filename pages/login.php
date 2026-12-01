<?php
$base = '../'; $title = 'Ingresar'; $robots = 'noindex,nofollow'; require '../includes/db.php'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $q = $pdo->prepare('SELECT * FROM usuarios WHERE correo=?'); $q->execute([trim($_POST['correo'] ?? '')]);
  $u = $q->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
    session_regenerate_id(true);
    $_SESSION['uid'] = $u['id_usuario']; $_SESSION['empresa'] = $u['nombre_empresa']; $_SESSION['rol'] = $u['rol'];
    header('Location: materiales.php'); exit;
  }
  $err = 'Correo o contraseña incorrectos.';
}
require '../includes/header.php';
?>
<form class="form" method="post"><h2>Bienvenido de nuevo</h2>
<?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
<label>Correo<input type="email" name="correo" required></label>
<label>Contraseña<input type="password" name="password" required></label>
<button class="btn">Ingresar</button></form>
<?php require '../includes/footer.php'; ?>
