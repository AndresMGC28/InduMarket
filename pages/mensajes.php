<?php
$base = '../'; $title = 'Mensajes'; $robots = 'noindex,nofollow'; require '../includes/db.php'; requireLogin($base); $uid = $_SESSION['uid'];
$con = (int)($_GET['con'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['mensaje'] ?? '') !== '') {
  $dest = (int)($_POST['dest'] ?? 0);
  $ex = $pdo->prepare('SELECT 1 FROM usuarios WHERE id_usuario=? AND id_usuario<>?'); $ex->execute([$dest, $uid]);
  if ($ex->fetch()) {
    $pdo->prepare('INSERT INTO mensajes (id_remitente,id_destinatario,mensaje) VALUES (?,?,?)')->execute([$uid, $dest, trim($_POST['mensaje'])]);
    header('Location: mensajes.php?con=' . $dest . '#fin'); exit;
  }
}
// Una conversación por contacto (se agrupan todos los mensajes del mismo vendedor/comprador)
$cs = $pdo->prepare('SELECT c.*, m.mensaje ultimo, m.fecha ultima, m.id_remitente ult_rem FROM (
    SELECT u.id_usuario, u.nombre_empresa, MAX(m.id_mensaje) ult, SUM(m.id_destinatario=? AND m.leido=0) nuevos
    FROM mensajes m JOIN usuarios u ON u.id_usuario = IF(m.id_remitente=?, m.id_destinatario, m.id_remitente)
    WHERE m.id_remitente=? OR m.id_destinatario=? GROUP BY u.id_usuario, u.nombre_empresa) c
  JOIN mensajes m ON m.id_mensaje=c.ult ORDER BY c.ult DESC');
$cs->execute([$uid, $uid, $uid, $uid]); $convs = $cs->fetchAll();
if (!$con && $convs) { $con = $convs[0]['id_usuario']; foreach ($convs as $c) if ($c['nuevos'] > 0) { $con = $c['id_usuario']; break; } }
$otro = null; $msgs = [];
if ($con) {
  $o = $pdo->prepare('SELECT id_usuario, nombre_empresa FROM usuarios WHERE id_usuario=? AND id_usuario<>?'); $o->execute([$con, $uid]); $otro = $o->fetch();
  if ($otro) {
    $ms = $pdo->prepare('SELECT m.*, mt.nombre_material FROM mensajes m LEFT JOIN materiales mt ON mt.id_material=m.id_material
      WHERE (m.id_remitente=? AND m.id_destinatario=?) OR (m.id_remitente=? AND m.id_destinatario=?) ORDER BY m.fecha, m.id_mensaje');
    $ms->execute([$uid, $con, $con, $uid]); $msgs = $ms->fetchAll();
    $pdo->prepare('UPDATE mensajes SET leido=1 WHERE id_destinatario=? AND id_remitente=? AND leido=0')->execute([$uid, $con]); // se marcan leídos tras cargarlos
  }
}
require '../includes/header.php';
?>
<div class="sec"><h2>✉️ Mensajes</h2></div>
<div class="chat">
  <aside class="convs"><h3>Conversaciones</h3>
  <?php foreach ($convs as $c): $pre = $c['ult_rem'] == $uid ? 'Tú: ' : ''; ?>
    <a class="conv <?= $c['id_usuario'] == $con ? 'on' : '' ?>" href="mensajes.php?con=<?= $c['id_usuario'] ?>">
      <i><?= e(mb_substr($c['nombre_empresa'], 0, 1)) ?></i>
      <div><b><?= e($c['nombre_empresa']) ?></b><small><?= e($pre . mb_strimwidth($c['ultimo'], 0, 38, '…')) ?></small></div>
      <span class="meta"><?= date('d/m H:i', strtotime($c['ultima'])) ?><?php if ($c['nuevos'] > 0 && $c['id_usuario'] != $con) echo '<b class="cnt">' . (int)$c['nuevos'] . '</b>'; ?></span>
    </a>
  <?php endforeach; if (!$convs) echo '<p class="muted" style="padding:.8rem">Aún no tienes conversaciones.</p>'; ?>
  </aside>
  <section class="thread">
  <?php if ($otro): ?>
    <div class="th"><i><?= e(mb_substr($otro['nombre_empresa'], 0, 1)) ?></i><b><?= e($otro['nombre_empresa']) ?></b><a href="vendedor.php?id=<?= $otro['id_usuario'] ?>">Ver perfil →</a></div>
    <div class="bubbles"><?php $sep = false; foreach ($msgs as $m): $mio = $m['id_remitente'] == $uid;
      if (!$mio && !$m['leido'] && !$sep) { $sep = true; echo '<span class="sep">Mensajes nuevos</span>'; } ?>
      <div class="bub <?= $mio ? 'me' : '' ?>">
        <?php if ($m['nombre_material']) echo '<a class="tag" href="material.php?id=' . $m['id_material'] . '">📦 ' . e($m['nombre_material']) . '</a>'; ?>
        <p><?= e($m['mensaje']) ?></p><small><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></small>
      </div><?php endforeach; if (!$msgs) echo '<p class="muted">Escribe el primer mensaje.</p>'; ?>
      <span id="fin"></span>
    </div>
    <form class="reply" method="post"><input type="hidden" name="dest" value="<?= $otro['id_usuario'] ?>"><input name="mensaje" placeholder="Escribe un mensaje..." required autocomplete="off"><button class="btn">Enviar</button></form>
  <?php else: ?><div class="empty">Selecciona una conversación para ver los mensajes.</div><?php endif; ?>
  </section>
</div>
<script>var b = document.querySelector('.bubbles'); if (b) b.scrollTop = b.scrollHeight;</script>
<?php require '../includes/footer.php'; ?>
