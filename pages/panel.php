<?php
$base = '../'; $title = 'Panel de ventas'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid'];
$q = function ($sql) use ($pdo, $uid) { $s = $pdo->prepare($sql); $s->execute([$uid]); return $s; };
$tot = $q('SELECT COALESCE(SUM(subtotal),0) g, COUNT(DISTINCT id_pedido) v FROM pedido_detalle WHERE id_vendedor=?')->fetch();
$mes = (float)$q("SELECT COALESCE(SUM(d.subtotal),0) FROM pedido_detalle d JOIN pedidos p ON p.id_pedido=d.id_pedido WHERE d.id_vendedor=? AND DATE_FORMAT(p.fecha,'%Y-%m')=DATE_FORMAT(NOW(),'%Y-%m')")->fetchColumn();
$pr = $q("SELECT COUNT(*) total, COALESCE(SUM(estatus='Disponible'),0) disp, COALESCE(SUM(estatus='Reservado'),0) res, COALESCE(SUM(estatus='Vendido'),0) vend, COALESCE(SUM(IF(estatus='Disponible',precio*cantidad,0)),0) valor FROM materiales WHERE id_vendedor=?")->fetch();
$rows = $q("SELECT DATE_FORMAT(p.fecha,'%Y-%m') m, SUM(d.subtotal) t FROM pedido_detalle d JOIN pedidos p ON p.id_pedido=d.id_pedido WHERE d.id_vendedor=? AND p.fecha>=DATE_SUB(DATE_FORMAT(NOW(),'%Y-%m-01'),INTERVAL 5 MONTH) GROUP BY m")->fetchAll(PDO::FETCH_KEY_PAIR);
$nombres = ['01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic'];
$meses = []; for ($i = 5; $i >= 0; $i--) { $k = date('Y-m', strtotime("-$i month", strtotime(date('Y-m-01')))); $meses[$k] = (float)($rows[$k] ?? 0); }
$max = max($meses) ?: 1;
$top = $q('SELECT nombre_material, SUM(cantidad) u, SUM(subtotal) t FROM pedido_detalle WHERE id_vendedor=? GROUP BY nombre_material ORDER BY t DESC LIMIT 5')->fetchAll();
$rec = $q('SELECT d.*, p.fecha, u.nombre_empresa comprador FROM pedido_detalle d JOIN pedidos p ON p.id_pedido=d.id_pedido JOIN usuarios u ON u.id_usuario=p.id_comprador WHERE d.id_vendedor=? ORDER BY p.fecha DESC LIMIT 8')->fetchAll();
$cal = promedio($pdo, $uid);
require '../includes/header.php';
?>
<div class="sec"><h2>📊 Panel de ventas</h2><span><a class="btn sm" href="mis_productos.php">Mis productos</a> <a class="btn sm ghost" href="publicar.php">+ Publicar</a></span></div>
<div class="stats">
  <div class="stat o"><small>Ganancias totales</small><b><?= money($tot['g']) ?></b></div>
  <div class="stat b"><small>Ganancias este mes</small><b><?= money($mes) ?></b></div>
  <div class="stat"><small>Ventas (pedidos)</small><b><?= (int)$tot['v'] ?></b></div>
  <div class="stat"><small>Calificación</small><b><?= $cal['n'] ? e($cal['p']) . ' ★' : '—' ?></b></div>
  <div class="stat"><small>Productos disponibles</small><b><?= (int)$pr['disp'] ?></b></div>
  <div class="stat"><small>Reservados / Vendidos</small><b><?= (int)$pr['res'] ?> / <?= (int)$pr['vend'] ?></b></div>
  <div class="stat"><small>Valor del inventario</small><b><?= money($pr['valor']) ?></b></div>
  <div class="stat"><small>Productos publicados</small><b><?= (int)$pr['total'] ?></b></div>
</div>
<div class="two">
  <div class="panelbox"><h3>Ganancias por mes</h3><div class="bars">
    <?php foreach ($meses as $k => $v): ?><div class="bar"><span class="val"><?= $v ? money($v) : '' ?></span><i style="height:<?= max(3, round($v / $max * 100)) ?>%"></i><small><?= $nombres[substr($k, 5)] ?></small></div><?php endforeach; ?>
  </div></div>
  <div class="panelbox"><h3>Productos más vendidos</h3>
    <?php foreach ($top as $t): ?><p class="ol"><span><?= e($t['nombre_material']) ?> <small class="muted">(<?= qty($t['u']) ?> vendidos)</small></span><b><?= money($t['t']) ?></b></p><?php endforeach; if (!$top) echo '<p class="muted">Aún no tienes ventas.</p>'; ?></div>
</div>
<div class="panelbox"><h3>Ventas recientes</h3>
  <?php foreach ($rec as $r): ?><p class="ol"><span><?= e($r['nombre_material']) ?> × <?= qty($r['cantidad']) ?> <small class="muted">· <?= e($r['comprador']) ?> · <?= e($r['fecha']) ?></small></span><b><?= money($r['subtotal']) ?></b></p><?php endforeach; if (!$rec) echo '<p class="muted">Sin ventas registradas.</p>'; ?></div>
<?php require '../includes/footer.php'; ?>
