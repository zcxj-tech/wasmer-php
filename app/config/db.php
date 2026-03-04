<?php
// 数据库配置
$host = 'db.fr-pari1.bengt.wasmernet.com';
$port = 10272;
$dbname = 'wasmer_php';
$username = '7e5073ca73038000c2bbc9a0d4bf';
$password = '069a7e50-73ca-7447-8000-7f5952418374';

// 连接数据库
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}
?>