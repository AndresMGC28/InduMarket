<?php
$base = '../'; require '../includes/db.php'; require_once '../includes/ui.php';
$q = trim($_GET['q'] ?? ''); $cat = $_GET['categoria'] ?? ''; $ord = $_GET['orden'] ?? '';
if ($cat !== '' && !isset(CATS[$cat])) $cat = '';
$sql = "SELECT m.*, u.nombre_empresa FROM materiales m JOIN usuarios u ON u.id_usuario=m.id_vendedor WHERE m.estatus='Disponible'"; $par = [];
if ($q !== '') { $sql .= ' AND (m.nombre_material LIKE ? OR m.descripcion LIKE ?)'; $par[] = "%$q%"; $par[] = "%$q%"; }
if ($cat !== '') { $sql .= ' AND m.categoria = ?'; $par[] = $cat; }
$sql .= ['precio_asc' => ' ORDER BY m.precio ASC', 'precio_desc' => ' ORDER BY m.precio DESC'][$ord] ?? ' ORDER BY m.fecha_publicacion DESC';
$st = $pdo->prepare($sql); $st->execute($par); $rows = $st->fetchAll();
// SEO
$title = $cat ? "$cat industrial en venta" : ($q !== '' ? "Resultados para «$q»" : 'Materiales industriales en venta');
$desc = $cat ? "Compra y vende " . mb_strtolower($cat) . " industrial: " . count($rows) . " publicaciones disponibles. Contacta al vendedor y paga con tarjeta de crédito o débito."
  : 'Explora materiales industriales nuevos, usados y sobrantes: metales, plásticos, madera, químicos, textiles y electrónicos. Compra directo a otras empresas.';
$robots = ($q !== '' || $ord !== '') ? 'noindex,follow' : 'index,follow';
$canon = selfUrl($cat ? ['categoria' => $cat] : []);
require '../includes/header.php';
?>
<div class="sec"><h1><?= $cat ? e($cat) . ' industrial' : 'Todos los materiales' ?> <small class="muted">(<?= count($rows) ?>)</small></h1></div>
<form class="filters" method="get" role="search">
  <input name="q" placeholder="Buscar..." value="<?= e($q) ?>" aria-label="Buscar materiales">
  <select name="categoria" aria-label="Categoría"><option value="">Todas las categorías</option><?php foreach (CATS as $c => $i) echo '<option' . ($c === $cat ? ' selected' : '') . '>' . e($c) . '</option>'; ?></select>
  <select name="orden" aria-label="Ordenar"><option value="">Más recientes</option><option value="precio_asc" <?= $ord === 'precio_asc' ? 'selected' : '' ?>>Precio: menor a mayor</option><option value="precio_desc" <?= $ord === 'precio_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option></select>
  <button class="btn">Filtrar</button>
</form>
<div class="grid"><?php foreach ($rows as $m) echo tarjeta($m, $base); if (!$rows) echo '<p class="muted">Sin resultados.</p>'; ?></div>
<?php require '../includes/footer.php'; ?>
