<?php
function icon($n) {
  $p = ['cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>'];
  return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $p[$n] . '</svg>';
}
function foto($m, $base) {
  return !empty($m['foto_ruta']) ? '<img src="' . $base . e($m['foto_ruta']) . '" alt="' . e($m['nombre_material'] ?? '') . '" loading="lazy">' : '<div class="ph">' . (CATS[$m['categoria']] ?? '📦') . '</div>';
}
function tarjeta($m, $base) {
  $pg = $base . 'pages/'; $id = $m['id_material'];
  return '<div class="card"><a class="thumb" href="' . $pg . 'material.php?id=' . $id . '">' . foto($m, $base) . '<span class="badge">' . e($m['estado']) . '</span></a>
  <div class="body"><a href="' . $pg . 'material.php?id=' . $id . '"><h3>' . e($m['nombre_material']) . '</h3></a>
  <a class="seller" href="' . $pg . 'vendedor.php?id=' . $m['id_vendedor'] . '">' . e($m['nombre_empresa']) . '</a>
  <small class="muted">' . e($m['categoria']) . ' · ' . qty($m['cantidad']) . ' ' . e($m['unidad_medida']) . ' disp.</small>
  <div class="row"><div><strong class="price">' . money($m['precio']) . '</strong><small>/' . e($m['unidad_medida']) . '</small></div>
  <form method="post" action="' . $pg . 'carrito.php"><input type="hidden" name="accion" value="agregar"><input type="hidden" name="id" value="' . $id . '">
  <button class="round" title="Agregar al carrito">' . icon('cart') . '</button></form></div></div></div>';
}

function rootUrl($base) {
  $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
  if ($base === '../') $dir = rtrim(str_replace('\\', '/', dirname($dir)), '/');
  return ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $dir;
}
function selfUrl(array $q = []) {
  $u = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?');
  return $u . ($q ? '?' . http_build_query($q) : '');
}
