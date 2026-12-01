<?php
$base = '../'; $title = 'Pago'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid'];
function luhn($n) { $s = 0; $a = false; for ($i = strlen($n) - 1; $i >= 0; $i--) { $d = (int)$n[$i]; if ($a) { $d *= 2; if ($d > 9) $d -= 9; } $s += $d; $a = !$a; } return $s % 10 === 0; }
function marca($n) { if ($n[0] === '4') return 'Visa'; if (preg_match('/^(5[1-5]|2[2-7])/', $n)) return 'Mastercard'; if (preg_match('/^3[47]/', $n)) return 'Amex'; return 'Tarjeta'; }
$items = itemsCarrito($pdo, $uid);
if (!$items) { header('Location: carrito.php'); exit; }
$total = 0; foreach ($items as $it) $total += min($it['qty'], $it['cantidad']) * $it['precio'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tit = trim($_POST['titular'] ?? ''); $num = preg_replace('/\D/', '', $_POST['numero'] ?? ''); $exp = trim($_POST['exp'] ?? ''); $cvv = $_POST['cvv'] ?? '';
  $tipo = in_array($_POST['tipo'] ?? '', ['credito', 'debito']) ? $_POST['tipo'] : '';
  $okExp = preg_match('/^(0[1-9]|1[0-2])\s*\/\s*(\d{2})$/', $exp, $mm) && ((2000 + (int)$mm[2]) * 100 + (int)$mm[1]) >= (int)date('Ym');
  if ($tit === '' || !$tipo) $err = 'Ingresa el titular y elige crédito o débito.';
  elseif (strlen($num) < 13 || strlen($num) > 19 || !luhn($num)) $err = 'El número de tarjeta no es válido.';
  elseif (!$okExp) $err = 'Fecha de vencimiento inválida o vencida (usa MM/AA).';
  elseif (!preg_match('/^\d{3,4}$/', $cvv)) $err = 'CVV inválido.';
  else {
    try {
      $pdo->beginTransaction(); $lineas = []; $tot = 0;
      foreach ($items as $it) {
        $r = $pdo->prepare('SELECT cantidad,precio,estatus,nombre_material,id_vendedor FROM materiales WHERE id_material=? FOR UPDATE'); $r->execute([$it['id_material']]); $f = $r->fetch();
        if (!$f || $f['estatus'] !== 'Disponible' || (float)$f['cantidad'] < (float)$it['qty']) throw new Exception('«' . $it['nombre_material'] . '» ya no tiene suficiente existencia. Actualiza tu carrito.');
        $sub = round($f['precio'] * $it['qty'], 2); $tot += $sub; $lineas[] = [$it['id_material'], $f, (float)$it['qty'], $sub];
      }
      // Pago SIMULADO: solo se guardan marca y últimos 4 dígitos. Nunca el número completo ni el CVV.
      $pdo->prepare('INSERT INTO pedidos (id_comprador,total,metodo_pago,marca_tarjeta,ultimos4,titular) VALUES (?,?,?,?,?,?)')->execute([$uid, $tot, $tipo, marca($num), substr($num, -4), $tit]);
      $pid = $pdo->lastInsertId();
      foreach ($lineas as [$mid, $f, $q, $sub]) {
        $pdo->prepare('INSERT INTO pedido_detalle (id_pedido,id_material,id_vendedor,nombre_material,cantidad,precio_unitario,subtotal) VALUES (?,?,?,?,?,?,?)')->execute([$pid, $mid, $f['id_vendedor'], $f['nombre_material'], $q, $f['precio'], $sub]);
        $nueva = (float)$f['cantidad'] - $q;
        $pdo->prepare('UPDATE materiales SET cantidad=?, estatus=? WHERE id_material=?')->execute([$nueva, $nueva <= 0 ? 'Vendido' : 'Disponible', $mid]);
        $pdo->prepare('INSERT INTO transacciones (id_material,id_comprador) VALUES (?,?)')->execute([$mid, $uid]);
        $pdo->prepare('INSERT INTO mensajes (id_remitente,id_destinatario,id_material,mensaje) VALUES (?,?,?,?)')->execute([$uid, $f['id_vendedor'], $mid, '🛒 Nueva compra: ' . qty($q) . ' de «' . $f['nombre_material'] . '» por ' . money($sub) . '. Coordina la entrega con el comprador.']);
      }
      $pdo->prepare('DELETE FROM carrito WHERE id_usuario=?')->execute([$uid]);
      $pdo->commit(); header('Location: pedidos.php?ok=' . $pid); exit;
    } catch (Exception $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $err = $ex->getMessage(); }
  }
}
require '../includes/header.php';
?>
<div class="sec"><h2>💳 Pago</h2></div>
<div class="cartwrap">
  <form class="form wide" method="post" autocomplete="off">
    <?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
    <div class="paytype">
      <label><input type="radio" name="tipo" value="credito" <?= ($_POST['tipo'] ?? 'credito') === 'credito' ? 'checked' : '' ?>><span>💳 Tarjeta de crédito</span></label>
      <label><input type="radio" name="tipo" value="debito" <?= ($_POST['tipo'] ?? '') === 'debito' ? 'checked' : '' ?>><span>💳 Tarjeta de débito</span></label>
    </div>
    <label>Nombre del titular<input name="titular" required maxlength="100" value="<?= e($_POST['titular'] ?? '') ?>"></label>
    <label>Número de tarjeta<input name="numero" required inputmode="numeric" maxlength="23" placeholder="0000 0000 0000 0000"></label>
    <div class="two"><label>Vencimiento (MM/AA)<input name="exp" required placeholder="08/29" maxlength="7"></label><label>CVV<input name="cvv" required inputmode="numeric" maxlength="4" type="password"></label></div>
    <button class="btn full">Pagar <?= money($total) ?></button>
    <small class="muted">🔒 Pago simulado para el proyecto: solo se guardan la marca y los últimos 4 dígitos. Para cobros reales integra Stripe o Mercado Pago.</small>
  </form>
  <aside class="summary"><h3>Tu pedido</h3>
    <?php foreach ($items as $it): ?><p><span><?= e($it['nombre_material']) ?> × <?= qty(min($it['qty'], $it['cantidad'])) ?></span><b><?= money(min($it['qty'], $it['cantidad']) * $it['precio']) ?></b></p><?php endforeach; ?>
    <p class="tot"><span>Total</span><b><?= money($total) ?></b></p></aside>
</div>
<?php require '../includes/footer.php'; ?>
