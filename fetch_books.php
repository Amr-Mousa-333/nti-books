<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';


$result = $mysqli->query("SELECT id, title, author, download_date, created_at FROM books ORDER BY id DESC");
$rows = [];
if ($result) {
while ($r = $result->fetch_assoc()) {
$rows[] = $r;
}
}
echo json_encode($rows, JSON_UNESCAPED_UNICODE);