<?php
$base = '../'; $title = 'Perfil del vendedor'; require '../includes/db.php'; require_once '../includes/ui.php';
$id = (int)($_GET['id'] ?? 0); $uid = $_SESSION['uid'] ?? 0; $msg = '';
$s = $pdo->prepare('SELECT * FROM usuarios WHERE id_usuario=?'); $s->execute([$id]); $v = $s->fetch();
if (!$v) { http_response_code(404); die('Vendedor no encontrado.'); }
if ($uid && $uid != $id && $_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['mensaje'] ?? '') !== '') {
  $pdo->prepare('INSERT INTO mensajes (id_remitente,id_destinatario,mensaje) VALUES (?,?,?)')->execute([$uid, $id, trim($_POST['mensaje'])]); header('Location: mensajes.php?con=' . $id . '#fin'); exit;
}
$pr = promedio($pdo, $id);
$ventas = $pdo->prepare('SELECT COUNT(DISTINCT id_pedido) FROM pedido_detalle WHERE id_vendedor=?'); $ventas->execute([$id]); $ventas = (int)$ventas->fetchColumn();
$ps = $pdo->prepare("SELECT m.*, u.nombre_empresa FROM materiales m JOIN usuarios u ON u.id_usuario=m.id_vendedor WHERE m.id_vendedor=? AND m.estatus='Disponible' ORDER BY m.fecha_publicacion DESC"); $ps->execute([$id]); $prods = $ps->fetchAll();
$rv = $pdo->prepare('SELECT c.*, u.nombre_empresa FROM calificaciones c JOIN usuarios u ON u.id_usuario=c.id_comprador WHERE c.id_vendedor=? ORDER BY c.id DESC LIMIT 5'); $rv->execute([$id]); $revs = $rv->fetchAll();
$title = $v['nombre_empresa'] . ' – Vendedor de materiales industriales';
$desc = ($v['descripcion'] ?: 'Perfil de vendedor en InduMarket.') . ' ' . count($prods) . ' productos disponibles.';
$canon = selfUrl(['id' => $id]);
$org = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $v['nombre_empresa'], 'url' => $canon];
if ($v['ciudad']) $org['address'] = ['@type' => 'PostalAddress', 'addressLocality' => $v['ciudad'], 'addressCountry' => 'MX'];
if ($pr['n']) $org['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $pr['p'], 'reviewCount' => (int)$pr['n']];
$jsonld = $org;
require '../includes/header.php';
?>
<section class="profile">
  <i class="avatar"><?= e(mb_substr($v['nombre_empresa'], 0, 1)) ?></i>
  <div><h1><?= e($v['nombre_empresa']) ?></h1>
    <p class="muted">📍 <?= e($v['ciudad'] ?: 'Ubicación no indicada') ?> · Miembro desde <?= e(substr($v['fecha_registro'], 0, 10)) ?></p>
    <p><?= nl2br(e($v['descripcion'] ?: 'Este vendedor aún no agrega una descripción.')) ?></p></div>
  <div class="pstats"><div><b><?= $pr['n'] ? e($pr['p']) : '—' ?></b><small><?= $pr['n'] ? stars($pr['p']) : 'Sin calif.' ?></small></div><div><b><?= count($prods) ?></b><small>Productos</small></div><div><b><?= $ventas ?></b><small>Ventas</small></div></div>
</section>
<?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<div class="sec"><h2>Productos de <?= e($v['nombre_empresa']) ?></h2></div>
<div class="grid"><?php foreach ($prods as $m) echo tarjeta($m, $base); if (!$prods) echo '<p class="muted">Sin productos disponibles.</p>'; ?></div>
<div class="two" style="margin-top:2rem">
  <div><div class="sec"><h2>Opiniones</h2></div>
  <?php foreach ($revs as $r) echo '<div class="msg"><small>' . e($r['nombre_empresa']) . ' · <span class="star">' . stars($r['calificacion']) . '</span></small><p>' . e($r['comentario'] ?: 'Sin comentario.') . '</p></div>'; if (!$revs) echo '<p class="muted">Aún no hay opiniones.</p>'; ?></div>
  <?php if ($uid && $uid != $id): ?><form class="form" method="post"><h3>Enviar mensaje al vendedor</h3><textarea name="mensaje" rows="4" required></textarea><button class="btn">Enviar</button></form><?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>
