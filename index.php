<?php
$base = ''; require 'includes/db.php'; require_once 'includes/ui.php';
$title = 'Compra y venta de materiales industriales';
$desc = 'InduMarket es el marketplace B2B para comprar y vender metales, plásticos, madera, químicos, textiles y electrónicos. Publica excedentes, paga con tarjeta y contacta al vendedor.';
$r = rootUrl('');
$jsonld = ['@context' => 'https://schema.org', '@graph' => [
  ['@type' => 'Organization', 'name' => 'InduMarket', 'url' => $r . '/index.php'],
  ['@type' => 'WebSite', 'name' => 'InduMarket', 'url' => $r . '/index.php', 'potentialAction' => ['@type' => 'SearchAction', 'target' => $r . '/pages/materiales.php?q={search_term_string}', 'query-input' => 'required name=search_term_string']]]];
require 'includes/header.php';
$ult = $pdo->query("SELECT m.*, u.nombre_empresa FROM materiales m JOIN usuarios u ON u.id_usuario=m.id_vendedor WHERE m.estatus='Disponible' ORDER BY m.fecha_publicacion DESC LIMIT 8")->fetchAll();
?>
<section class="hero">
  <div><span class="pill">Mercado B2B</span>
    <h1>Materiales industriales, directo entre empresas.</h1>
    <p>Publica tus excedentes, encuentra materiales al mejor precio y paga con tarjeta de crédito o débito.</p>
    <a class="btn" href="pages/materiales.php">Explorar materiales</a> <a class="btn ghost" href="pages/publicar.php">Vender ahora</a></div>
  <div class="hero-art"><span>🔩</span><span>🪵</span><span>🧪</span><span>♻️</span></div>
</section>
<div class="cats"><?php foreach (CATS as $c => $ic) echo '<a class="cat" href="pages/materiales.php?categoria=' . urlencode($c) . '"><i>' . $ic . '</i>' . e($c) . '</a>'; ?></div>
<div class="sec"><h2>Recién publicados</h2><a href="pages/materiales.php">Ver todos →</a></div>
<div class="grid"><?php foreach ($ult as $m) echo tarjeta($m, $base); if (!$ult) echo '<p class="muted">Aún no hay publicaciones.</p>'; ?></div>
<div class="promos">
  <a class="promo o" href="pages/publicar.php"><small>Vendedores</small><h3>Vende tus excedentes</h3><span>Publicar →</span></a>
  <a class="promo b" href="pages/materiales.php"><small>Compradores</small><h3>Paga con crédito o débito</h3><span>Comprar →</span></a>
  <a class="promo k" href="pages/panel.php"><small>Tu negocio</small><h3>Mira tus ganancias</h3><span>Mi panel →</span></a>
</div>
<div class="features"><div>💳<b>Pago con tarjeta</b><small>Crédito o débito</small></div><div>🔔<b>Alertas de mensajes</b><small>Al instante</small></div><div>⭐<b>Vendedores calificados</b><small>Opiniones reales</small></div><div>📊<b>Panel de ventas</b><small>Ganancias y estadísticas</small></div></div>
<?php require 'includes/footer.php'; ?>
