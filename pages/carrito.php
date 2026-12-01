<?php
$base = '../'; $title = 'Carrito'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $a = $_POST['accion'] ?? ''; $id = (int)($_POST['id'] ?? 0);
  if ($a === 'agregar') {
    $s = $pdo->prepare("SELECT cantidad FROM materiales WHERE id_material=? AND estatus='Disponible' AND cantidad>0 AND id_vendedor<>?"); $s->execute([$id, $uid]);
    if (($stock = $s->fetchColumn()) !== false) {
      $q = max(0.01, min((float)($_POST['cantidad'] ?? 1), (float)$stock));
      $pdo->prepare('INSERT INTO carrito (id_usuario,id_material,cantidad) VALUES (?,?,?) ON DUPLICATE KEY UPDATE cantidad=LEAST(cantidad+?,?)')->execute([$uid, $id, $q, $q, $stock]);
    }
  } elseif ($a === 'actualizar') {
    $s = $pdo->prepare('SELECT cantidad FROM materiales WHERE id_material=?'); $s->execute([$id]); $stock = (float)$s->fetchColumn();
    $q = max(0.01, min((float)($_POST['cantidad'] ?? 1), $stock));
    $pdo->prepare('UPDATE carrito SET cantidad=? WHERE id_usuario=? AND id_material=?')->execute([$q, $uid, $id]);
  } elseif ($a === 'eliminar') {
    $pdo->prepare('DELETE FROM carrito WHERE id_usuario=? AND id_material=?')->execute([$uid, $id]);
  }
  header('Location: carrito.php'); exit;
}
require '../includes/header.php';
$items = itemsCarrito($pdo, $uid); $total = 0;
?>
<div class="sec"><h2>🛒 Mi carrito</h2></div>
<?php if (!$items): ?><p class="muted">Tu carrito está vacío. <a href="materiales.php">Explorar materiales</a></p>
<?php else: ?>
<div class="cartwrap">
  <div class="cartlist">
  <?php foreach ($items as $it): $q = min($it['qty'], $it['cantidad']); $sub = $q * $it['precio']; $total += $sub; ?>
    <div class="line">
      <div class="mini"><?= foto($it, $base) ?></div>
      <div class="info"><a href="material.php?id=<?= $it['id_material'] ?>"><b><?= e($it['nombre_material']) ?></b></a><small class="muted"><?= e($it['nombre_empresa']) ?> · <?= money($it['precio']) ?>/<?= e($it['unidad_medida']) ?> · máx. <?= qty($it['cantidad']) ?></small></div>
      <form method="post" class="qtyf"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= $it['id_material'] ?>">
        <input type="number" name="cantidad" step="0.01" min="0.01" max="<?= e($it['cantidad']) ?>" value="<?= e(qty($q)) ?>"><button class="btn sm">OK</button></form>
      <b class="sub"><?= money($sub) ?></b>
      <form method="post"><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="<?= $it['id_material'] ?>"><button class="x" title="Quitar">×</button></form>
    </div>
  <?php endforeach; ?>
  </div>
  <aside class="summary"><h3>Resumen</h3>
    <p><span>Artículos</span><b><?= count($items) ?></b></p>
    <p class="tot"><span>Total</span><b><?= money($total) ?></b></p>
    <a class="btn full" href="checkout.php">Pagar con tarjeta</a>
    <small class="muted">Crédito o débito · el envío se acuerda con el vendedor</small></aside>
</div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
