<?php
$base = '../'; $title = 'Editar perfil'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid']; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['nombre_empresa'] ?? '') !== '') {
  $pdo->prepare('UPDATE usuarios SET nombre_empresa=?, ciudad=?, descripcion=? WHERE id_usuario=?')->execute([trim($_POST['nombre_empresa']), trim($_POST['ciudad'] ?? ''), trim($_POST['descripcion'] ?? ''), $uid]);
  $_SESSION['empresa'] = trim($_POST['nombre_empresa']); $msg = 'Perfil actualizado.';
}
$s = $pdo->prepare('SELECT * FROM usuarios WHERE id_usuario=?'); $s->execute([$uid]); $u = $s->fetch();
require '../includes/header.php';
?>
<form class="form" method="post"><h2>Mi perfil</h2><?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<label>Empresa<input name="nombre_empresa" required maxlength="150" value="<?= e($u['nombre_empresa']) ?>"></label>
<label>Ciudad<input name="ciudad" maxlength="100" value="<?= e($u['ciudad']) ?>"></label>
<label>Descripción de tu empresa<textarea name="descripcion" rows="4"><?= e($u['descripcion']) ?></textarea></label>
<button class="btn">Guardar</button> <a href="vendedor.php?id=<?= $uid ?>">Ver mi perfil público</a></form>
<?php require '../includes/footer.php'; ?>
