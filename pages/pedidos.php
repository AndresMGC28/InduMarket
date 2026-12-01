<?php
$base = '../'; $title = 'Mis compras'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid']; require '../includes/header.php';
$st = $pdo->prepare('SELECT * FROM pedidos WHERE id_comprador=? ORDER BY fecha DESC'); $st->execute([$uid]); $peds = $st->fetchAll();
?>
<div class="sec"><h2>🧾 Mis compras</h2></div>
<?php if (isset($_GET['ok'])) echo '<p class="ok">¡Pago aprobado! Pedido #' . (int)$_GET['ok'] . '. El vendedor ya recibió tu compra.</p>'; ?>
<?php foreach ($peds as $p):
  $d = $pdo->prepare('SELECT * FROM pedido_detalle WHERE id_pedido=?'); $d->execute([$p['id_pedido']]); ?>
  <div class="order"><div class="oh"><b>Pedido #<?= $p['id_pedido'] ?></b><span class="muted"><?= e($p['fecha']) ?> · <?= $p['metodo_pago'] === 'credito' ? 'Crédito' : 'Débito' ?> <?= e($p['marca_tarjeta']) ?> •••• <?= e($p['ultimos4']) ?></span><b><?= money($p['total']) ?></b></div>
  <?php foreach ($d->fetchAll() as $l): ?><p class="ol"><span><?= e($l['nombre_material']) ?> × <?= qty($l['cantidad']) ?></span><span><?= money($l['subtotal']) ?></span></p><?php endforeach; ?></div>
<?php endforeach; if (!$peds) echo '<p class="muted">Aún no has comprado nada.</p>'; ?>
<?php require '../includes/footer.php'; ?>
