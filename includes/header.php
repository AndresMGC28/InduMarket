<?php
require_once __DIR__ . '/db.php'; require_once __DIR__ . '/ui.php';
$base = $base ?? ''; $title = $title ?? 'InduMarket'; $pg = $base . 'pages/';
$desc = $desc ?? 'Marketplace B2B para comprar y vender materiales industriales: metales, plásticos, madera, químicos y más. Paga con tarjeta y contacta directo al vendedor.';
$robots = $robots ?? 'index,follow'; $jsonld = $jsonld ?? null; $ogimg = $ogimg ?? null; $ogtype = $ogtype ?? 'website'; $canon = $canon ?? selfUrl();
$logged = !empty($_SESSION['uid']);
$nl = noLeidos($pdo); $nc = enCarrito($pdo);
$aviso = $nl > ($_SESSION['aviso'] ?? 0); $_SESSION['aviso'] = $nl;
?>
<!DOCTYPE html>
<?php $dsc = e(mb_strimwidth(trim(strip_tags($desc)), 0, 158, '…')); $ttl = e($title) . ' | InduMarket'; ?>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $ttl ?></title>
<meta name="description" content="<?= $dsc ?>">
<meta name="robots" content="<?= e($robots) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta name="theme-color" content="#26577C">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%2326577C'/%3E%3Ctext x='50' y='68' font-size='54' text-anchor='middle' fill='%23E55604' font-family='Arial' font-weight='700'%3EIM%3C/text%3E%3C/svg%3E">
<meta property="og:site_name" content="InduMarket"><meta property="og:locale" content="es_MX"><meta property="og:type" content="<?= e($ogtype) ?>">
<meta property="og:title" content="<?= $ttl ?>"><meta property="og:description" content="<?= $dsc ?>"><meta property="og:url" content="<?= e($canon) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<meta name="twitter:card" content="<?= $ogimg ? 'summary_large_image' : 'summary' ?>">
<?php if ($jsonld): ?><script type="application/ld+json"><?= json_encode($jsonld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script><?php endif; ?>
<link rel="stylesheet" href="<?= $base ?>css/styles.css"></head>
<body data-n="<?= $nl ?>" data-api="<?= $logged ? $pg . 'api_no_leidos.php' : '' ?>">
<div class="topbar"><div class="wrap"><span>🚚 Coordina envíos con el vendedor</span><span>💳 Pago con tarjeta de crédito o débito</span><span>⭐ Vendedores calificados</span></div></div>
<header class="header">
  <div class="wrap top">
    <a class="logo" href="<?= $base ?>index.php">Indu<span>Market</span></a>
    <form class="search" action="<?= $pg ?>materiales.php"><input name="q" placeholder="Buscar materiales, categorías..." value="<?= e($_GET['q'] ?? '') ?>"><button><?= icon('search') ?></button></form>
    <div class="actions">
      <?php if ($logged): ?>
        <a class="act" href="<?= $pg ?>mensajes.php"><?= icon('mail') ?><span>Mensajes</span><b class="bd" id="bd-msg" <?= $nl ? '' : 'hidden' ?>><?= $nl ?></b></a>
        <a class="act" href="<?= $pg ?>carrito.php"><?= icon('cart') ?><span>Carrito</span><?php if ($nc) echo '<b class="bd">' . $nc . '</b>'; ?></a>
        <details class="menu"><summary class="act"><?= icon('user') ?><span><?= e(mb_strimwidth($_SESSION['empresa'], 0, 14, '…')) ?></span></summary>
          <div class="drop">
            <a href="<?= $pg ?>panel.php">📊 Mi panel de ventas</a>
            <a href="<?= $pg ?>mis_productos.php">📦 Mis productos</a>
            <a href="<?= $pg ?>publicar.php">➕ Publicar material</a>
            <a href="<?= $pg ?>pedidos.php">🧾 Mis compras</a>
            <a href="<?= $pg ?>vendedor.php?id=<?= $_SESSION['uid'] ?>">🏭 Mi perfil público</a>
            <a href="<?= $pg ?>perfil.php">⚙️ Editar perfil</a>
            <a href="<?= $pg ?>logout.php">Salir</a>
          </div></details>
      <?php else: ?>
        <a class="act" href="<?= $pg ?>login.php"><?= icon('user') ?><span>Ingresar</span></a>
        <a class="btn" href="<?= $pg ?>registro.php">Registrarse</a>
      <?php endif; ?>
    </div>
  </div>
  <nav class="subnav" aria-label="Categorías"><div class="wrap">
    <a href="<?= $base ?>index.php">Inicio</a><a href="<?= $pg ?>materiales.php">Todos</a>
    <?php foreach (CATS as $c => $ic) echo '<a href="' . $pg . 'materiales.php?categoria=' . urlencode($c) . '">' . $ic . ' ' . e($c) . '</a>'; ?>
  </div></nav>
</header>
<?php if ($logged): ?><div class="toast" id="toast" <?= $aviso ? '' : 'hidden' ?>><a href="<?= $pg ?>mensajes.php">🔔 Tienes <b id="toast-n"><?= $nl ?></b> mensaje(s) sin leer</a><button type="button" id="toast-x" aria-label="Cerrar">×</button></div><?php endif; ?>
<main class="wrap main">
