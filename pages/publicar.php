<?php
$base = '../'; $title = 'Publicar material'; $robots = 'noindex,nofollow'; require '../includes/db.php'; require '../includes/materiales_lib.php'; requireLogin($base); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $r = guardarMaterial($pdo, null, $_SESSION['uid']); if ($r === true) { header('Location: mis_productos.php'); exit; } $err = $r; }
require '../includes/header.php'; formMaterial($_POST, $err, false); require '../includes/footer.php';
