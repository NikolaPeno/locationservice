<?php
require_once __DIR__ . '/../../config.php';
$stmt = $pdo->query("SELECT id, name, description, category, lat, lng FROM objects ORDER BY id DESC");
$rows = $stmt->fetchAll();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
