<?php
require '../includes/db.php'; header('Content-Type: application/json');
$n = noLeidos($pdo); $_SESSION['aviso'] = $n; echo json_encode(['n' => $n]);
