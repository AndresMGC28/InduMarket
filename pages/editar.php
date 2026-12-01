<?php
$base = '../'; $title = 'Editar material'; $robots = 'noindex,nofollow'; require '../includes/db.php'; require '../includes/materiales_lib.php'; requireLogin($base); $err = ''; $msg = '';
$s = $pdo->prepare('SELECT * FROM materiales WHERE id_material=? AND id_vendedor=?'); $s->execute([(int)($_GET['id'] ?? 0), $_SESSION['uid']]); $m = $s->fetch();
if (!$m) { http_response_code(403); die('No puedes editar este producto.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $r = guardarMaterial($pdo, $m, $_SESSION['uid']);
  if ($r === true) { $msg = 'Cambios guardados.'; $s->execute([$m['id_material'], $_SESSION['uid']]); $m = $s->fetch(); } else { $err = $r; $m = array_merge($m, $_POST); }
}
require '../includes/header.php';
if ($msg) echo '<p class="ok">' . e($msg) . ' <a href="mis_productos.php">Volver a mis productos</a></p>';
formMaterial($m, $err, true); require '../includes/footer.php';
