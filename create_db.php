<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS dbcar_24cntt1a CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo 'DB Created Successfully';
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
