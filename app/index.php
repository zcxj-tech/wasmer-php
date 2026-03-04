<?php
// 路由处理
$path = $_SERVER['REQUEST_URI'];

// 否则，返回 index.html 文件
$indexPath = __DIR__ . '/index.html';

if (file_exists($indexPath)) {
    header('Content-Type: text/html');
    readfile($indexPath);
    exit;
}

// 如果文件不存在，返回 404
http_response_code(404);
echo '404 Not Found';
?>