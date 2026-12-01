<?php
$base = '../'; $title = 'Material'; require '../includes/db.php'; require_once '../includes/ui.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT m.*, u.nombre_empresa FROM materiales m JOIN usuarios u ON u.id_usuario=m.id_vendedor WHERE m.id_material=?');
$st->execute([$id]); $m = $st->fetch();
if (!$m) { http_response_code(404); die('Material no encontrado.'); }
$uid = $_SESSION['uid'] ?? 0; $msg = ''; $propio = $uid == $m['id_vendedor'];
if ($uid && !$propio && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['contactar']) && trim($_POST['mensaje'] ?? '') !== '') {
    $pdo->prepare('INSERT INTO transacciones (id_material,id_comprador) VALUES (?,?)')->execute([$id, $uid]);
    $pdo->prepare('INSERT INTO mensajes (id_remitente,id_destinatario,id_material,mensaje) VALUES (?,?,?,?)')->execute([$uid, $m['id_vendedor'], $id, trim($_POST['mensaje'])]);
    $msg = 'Mensaje enviado al vendedor.';
  }
  if (isset($_POST['calificar'])) {
    $t = $pdo->prepare('SELECT 1 FROM transacciones WHERE id_material=? AND id_comprador=?'); $t->execute([$id, $uid]);
    $n = (int)$_POST['calificacion'];
    if ($t->fetch() && $n >= 1 && $n <= 5) {
      $pdo->prepare('INSERT INTO calificaciones (id_vendedor,id_comprador,calificacion,comentario) VALUES (?,?,?,?)')->execute([$m['id_vendedor'], $uid, $n, trim($_POST['comentario'] ?? '')]);
      $msg = 'Gracias por tu calificación.';
    }
  }
}
$pr = promedio($pdo, $m['id_vendedor']); $ya = false;
if ($uid) { $t = $pdo->prepare('SELECT 1 FROM transacciones WHERE id_material=? AND id_comprador=?'); $t->execute([$id, $uid]); $ya = (bool)$t->fetch(); }
$title = $m['nombre_material'] . ' – ' . $m['categoria'] . ' ' . mb_strtolower($m['estado']);
$desc = trim(preg_replace('/\s+/', ' ', ($m['descripcion'] ?: $m['nombre_material']))) . ' · ' . money($m['precio']) . ' por ' . $m['unidad_medida'] . '. Vende ' . $m['nombre_empresa'] . '.';
$canon = selfUrl(['id' => $id]); $ogtype = 'product'; $robots = $m['estatus'] === 'Vendido' ? 'noindex,follow' : 'index,follow';
$ogimg = $m['foto_ruta'] ? rootUrl($base) . '/' . $m['foto_ruta'] : null;
$seller = ['@type' => 'Organization', 'name' => $m['nombre_empresa']];
if ($pr['n']) $seller['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $pr['p'], 'reviewCount' => (int)$pr['n']];
$offer = ['@type' => 'Offer', 'priceCurrency' => 'MXN', 'price' => number_format($m['precio'], 2, '.', ''), 'url' => $canon, 'seller' => $seller,
  'availability' => ($m['estatus'] === 'Disponible' && $m['cantidad'] > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'];
$jsonld = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $m['nombre_material'], 'description' => $desc, 'category' => $m['categoria'], 'url' => $canon, 'offers' => $offer];
if ($m['estado'] === 'Nuevo') $offer['itemCondition'] = 'https://schema.org/NewCondition';
if ($m['estado'] === 'Usado') $offer['itemCondition'] = 'https://schema.org/UsedCondition';
$jsonld['offers'] = $offer;
if ($ogimg) $jsonld['image'] = [$ogimg];
require '../includes/header.php';
?>
<article class="detail">
  <div class="gal"><?= foto($m, $base) ?></div>
  <div>
    <span class="pill"><?= e($m['categoria']) ?></span> <span class="pill k"><?= e($m['estado']) ?></span> <span class="pill b"><?= e($m['estatus']) ?></span>
    <h1><?= e($m['nombre_material']) ?></h1>
    <p class="price big"><?= money($m['precio']) ?> <small>/ <?= e($m['unidad_medida']) ?></small></p>
    <p class="muted">Disponible: <?= qty($m['cantidad']) ?> <?= e($m['unidad_medida']) ?> · 📍 <?= e($m['ubicacion'] ?: 'Sin ubicación') ?></p>
    <p><?= nl2br(e($m['descripcion'])) ?></p>
    <a class="sellerbox" href="vendedor.php?id=<?= $m['id_vendedor'] ?>"><i><?= e(mb_substr($m['nombre_empresa'], 0, 1)) ?></i><div><b><?= e($m['nombre_empresa']) ?></b><small><?= $pr['n'] ? stars($pr['p']) . ' ' . e($pr['p']) . ' (' . $pr['n'] . ')' : 'Sin calificaciones' ?> · Ver perfil →</small></div></a>
    <?php if ($propio): ?><a class="btn" href="editar.php?id=<?= $id ?>">✏️ Editar este producto</a>
    <?php elseif ($m['estatus'] === 'Disponible' && $m['cantidad'] > 0): ?>
      <form method="post" action="carrito.php" class="buy"><input type="hidden" name="accion" value="agregar"><input type="hidden" name="id" value="<?= $id ?>">
        <input type="number" name="cantidad" step="0.01" min="0.01" max="<?= e($m['cantidad']) ?>" value="1"><button class="btn"><?= icon('cart') ?> Agregar al carrito</button></form>
    <?php else: ?><p class="warn">Este material ya no está disponible.</p><?php endif; ?>
  </div>
</article>
<?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<?php if (!$uid): ?><p><a href="login.php">Inicia sesión</a> para comprar o contactar al vendedor.</p>
<?php elseif (!$propio): ?>
<div class="two">
  <form class="form" method="post"><h3>Contactar al vendedor</h3><textarea name="mensaje" rows="3" required placeholder="Escribe tu mensaje..."></textarea><button class="btn" name="contactar" value="1">Enviar mensaje</button></form>
  <?php if ($ya): ?><form class="form" method="post"><h3>Calificar al vendedor</h3>
    <label>Calificación<select name="calificacion"><?php for ($i = 5; $i >= 1; $i--) echo "<option>$i</option>"; ?></select></label>
    <textarea name="comentario" rows="2" placeholder="Comentario (opcional)"></textarea><button class="btn" name="calificar" value="1">Enviar calificación</button></form><?php endif; ?>
</div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
