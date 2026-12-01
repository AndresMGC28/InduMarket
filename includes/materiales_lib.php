<?php
const ENUMS = [
  'categoria' => ['Metales', 'Plásticos', 'Madera', 'Químicos', 'Textiles', 'Electrónicos', 'Otros'],
  'estado' => ['Nuevo', 'Usado', 'Sobrante', 'Residuo'],
  'unidad_medida' => ['kg', 'ton', 'm', 'm2', 'm3', 'pieza', 'litro'],
  'estatus' => ['Disponible', 'Reservado', 'Vendido'],
];
/** Inserta (si $act es null) o actualiza un material. Devuelve true o un mensaje de error. */
function guardarMaterial(PDO $pdo, ?array $act, int $uid) {
  $nom = trim($_POST['nombre_material'] ?? '');
  foreach (['categoria', 'estado', 'unidad_medida'] as $k) if (!in_array($_POST[$k] ?? '', ENUMS[$k])) return 'Datos inválidos.';
  $estatus = $act ? ($_POST['estatus'] ?? '') : 'Disponible';
  if (!in_array($estatus, ENUMS['estatus'])) return 'Estatus inválido.';
  if ($nom === '' || (float)($_POST['precio'] ?? -1) < 0 || (float)($_POST['cantidad'] ?? -1) < 0) return 'Revisa nombre, precio y cantidad.';
  $foto = $act['foto_ruta'] ?? null;
  if (!empty($_FILES['foto']['name'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['foto']['size'] > 3000000) return 'Foto inválida (JPG/PNG/WEBP, máximo 3 MB).';
    $n = 'img/uploads/' . bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../' . $n);
    if ($foto && is_file(__DIR__ . '/../' . $foto)) @unlink(__DIR__ . '/../' . $foto);
    $foto = $n;
  }
  $d = [$nom, $_POST['categoria'], $_POST['estado'], (float)$_POST['precio'], (float)$_POST['cantidad'], $_POST['unidad_medida'], trim($_POST['ubicacion'] ?? ''), $foto, trim($_POST['descripcion'] ?? '')];
  if ($act) {
    $pdo->prepare('UPDATE materiales SET nombre_material=?,categoria=?,estado=?,precio=?,cantidad=?,unidad_medida=?,ubicacion=?,foto_ruta=?,descripcion=?,estatus=? WHERE id_material=? AND id_vendedor=?')
      ->execute(array_merge($d, [$estatus, $act['id_material'], $uid]));
  } else {
    $pdo->prepare('INSERT INTO materiales (nombre_material,categoria,estado,precio,cantidad,unidad_medida,ubicacion,foto_ruta,descripcion,id_vendedor) VALUES (?,?,?,?,?,?,?,?,?,?)')
      ->execute(array_merge($d, [$uid]));
  }
  return true;
}
function opts($lista, $sel = '') { $o = ''; foreach ($lista as $v) $o .= '<option' . ($v === $sel ? ' selected' : '') . '>' . e($v) . '</option>'; return $o; }
function formMaterial(array $m, string $err, bool $edit) { ?>
<form class="form wide" method="post" enctype="multipart/form-data">
  <h2><?= $edit ? 'Editar material' : 'Publicar material' ?></h2>
  <?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
  <label>Nombre<input name="nombre_material" required maxlength="255" value="<?= e($m['nombre_material'] ?? '') ?>"></label>
  <div class="two">
    <label>Categoría<select name="categoria"><?= opts(ENUMS['categoria'], $m['categoria'] ?? '') ?></select></label>
    <label>Estado<select name="estado"><?= opts(ENUMS['estado'], $m['estado'] ?? '') ?></select></label>
    <label>Precio por unidad (MXN)<input type="number" step="0.01" min="0" name="precio" required value="<?= e($m['precio'] ?? '') ?>"></label>
    <label>Cantidad disponible<input type="number" step="0.01" min="0" name="cantidad" required value="<?= e($m['cantidad'] ?? '') ?>"></label>
    <label>Unidad<select name="unidad_medida"><?= opts(ENUMS['unidad_medida'], $m['unidad_medida'] ?? '') ?></select></label>
    <label>Ubicación<input name="ubicacion" maxlength="255" value="<?= e($m['ubicacion'] ?? '') ?>"></label>
  </div>
  <?php if ($edit): ?><label>Estatus<select name="estatus"><?= opts(ENUMS['estatus'], $m['estatus'] ?? '') ?></select></label><?php endif; ?>
  <label>Foto <?= $edit ? '(déjala vacía para conservar la actual)' : '' ?><input type="file" name="foto" accept="image/*"></label>
  <label>Descripción<textarea name="descripcion" rows="4"><?= e($m['descripcion'] ?? '') ?></textarea></label>
  <button class="btn"><?= $edit ? 'Guardar cambios' : 'Publicar' ?></button>
</form>
<?php }
