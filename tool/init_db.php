<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbName = 'laravel_db';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Xóa và tạo lại database
    $pdo->exec("DROP DATABASE IF EXISTS `$dbName`;");
    $pdo->exec("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "✅ Database `$dbName` has been recreated successfully.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
