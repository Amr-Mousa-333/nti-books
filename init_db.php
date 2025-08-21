<?php
require_once __DIR__ . '/config.php';


$sql = "CREATE TABLE IF NOT EXISTS books (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
author VARCHAR(255) NOT NULL,
download_date DATE NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";


if ($mysqli->query($sql)) {
echo '<h2>✔ done create data base</h2>';
echo '<p><a href="./"> second page </a></p>';
} else {
echo 'خطأ في إنشاء : ' . $mysqli->error;
}