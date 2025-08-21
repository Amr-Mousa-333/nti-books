<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';


$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$download_date = trim($_POST['download_date'] ?? '');


if ($title === '' || $author === '' || $download_date === '') {
echo json_encode(['success' => false, 'error' => 'all required   ']);
exit;
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $download_date)) {
echo json_encode(['success' => false, 'error' => 'صيغة التاريخ غير صحيحة']);
exit;
}


$stmt = $mysqli->prepare("INSERT INTO books (title, author, download_date) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $title, $author, $download_date);


if ($stmt->execute()) {
echo json_encode(['success' => true]);
} else {
echo json_encode(['success' => false, 'error' => 'فشل : ' . $mysqli->error]);
}