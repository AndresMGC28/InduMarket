<?php
if (session_status() === PHP_SESSION_NONE) session_start();
try {
  $pdo = new PDO('mysql:host=localhost;dbname=indumarket;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $ex) { die('Error de conexión a la base de datos.'); }

const CATS = ['Metales' => '🔩', 'Plásticos' => '♻️', 'Madera' => '🪵', 'Químicos' => '🧪', 'Textiles' => '🧵', 'Electrónicos' => '🔌', 'Otros' => '📦'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return '$' . number_format((float)$n, 2); }
function qty($n) { return rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.'); }
function stars($p) { $r = (int)round((float)$p); return str_repeat('★', $r) . str_repeat('☆', 5 - $r); }
function requireLogin($base) { if (empty($_SESSION['uid'])) { header("Location: {$base}pages/login.php"); exit; } }
function promedio(PDO $pdo, int $v) { $s = $pdo->prepare('SELECT ROUND(AVG(calificacion),1) p, COUNT(*) n FROM calificaciones WHERE id_vendedor=?'); $s->execute([$v]); return $s->fetch(); }
function noLeidos(PDO $pdo) {
  if (empty($_SESSION['uid'])) return 0;
  $s = $pdo->prepare('SELECT COUNT(*) FROM mensajes WHERE id_destinatario=? AND leido=0'); $s->execute([$_SESSION['uid']]); return (int)$s->fetchColumn();
}
function enCarrito(PDO $pdo) {
  if (empty($_SESSION['uid'])) return 0;
  $s = $pdo->prepare("SELECT COUNT(*) FROM carrito c JOIN materiales m ON m.id_material=c.id_material AND m.estatus='Disponible' WHERE c.id_usuario=?"); $s->execute([$_SESSION['uid']]); return (int)$s->fetchColumn();
}
function itemsCarrito(PDO $pdo, int $uid) {
  $s = $pdo->prepare("SELECT c.cantidad AS qty, m.*, u.nombre_empresa FROM carrito c JOIN materiales m ON m.id_material=c.id_material JOIN usuarios u ON u.id_usuario=m.id_vendedor WHERE c.id_usuario=? AND m.estatus='Disponible' ORDER BY c.id_carrito");
  $s->execute([$uid]); return $s->fetchAll();
}
