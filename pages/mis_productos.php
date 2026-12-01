<?php
$base = '../'; $title = 'Mis productos'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
  $f = $pdo->prepare('SELECT foto_ruta FROM materiales WHERE id_material=? AND id_vendedor=?'); $f->execute([(int)$_POST['eliminar'], $uid]); $fr = $f->fetchColumn();
  $pdo->prepare('DELETE FROM materiales WHERE id_material=? AND id_vendedor=?')->execute([(int)$_POST['eliminar'], $uid]);
  if ($fr && is_file('../' . $fr)) @unlink('../' . $fr);
  header('Location: mis_productos.php'); exit;
}
require '../includes/header.php';
$s = $pdo->prepare('SELECT * FROM materiales WHERE id_vendedor=? ORDER BY fecha_publicacion DESC'); $s->execute([$uid]); $rows = $s->fetchAll();
?>
<div class="sec"><h2>📦 Mis productos</h2><a class="btn sm" href="publicar.php">+ Publicar</a></div>
<table class="tbl"><tr><th></th><th>Producto</th><th>Precio</th><th>Existencia</th><th>Estatus</th><th></th></tr>
<?php foreach ($rows as $m): ?><tr>
  <td class="mini"><?= foto($m, $base) ?></td><td><a href="material.php?id=<?= $m['id_material'] ?>"><b><?= e($m['nombre_material']) ?></b></a><br><small class="muted"><?= e($m['categoria']) ?></small></td>
  <td><?= money($m['precio']) ?>/<?= e($m['unidad_medida']) ?></td><td><?= qty($m['cantidad']) ?></td><td><span class="pill st-<?= e($m['estatus']) ?>"><?= e($m['estatus']) ?></span></td>
  <td class="acc"><a class="btn sm" href="editar.php?id=<?= $m['id_material'] ?>">Editar</a>
  <form method="post" onsubmit="return confirm('¿Eliminar este producto?')"><button class="btn sm danger" name="eliminar" value="<?= $m['id_material'] ?>">Eliminar</button></form></td></tr>
<?php endforeach; ?></table>
<?php if (!$rows) echo '<p class="muted">Aún no publicas productos.</p>'; ?>
<?php require '../includes/footer.php'; ?>
