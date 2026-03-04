<?php
// 路由处理
$path = $_SERVER['REQUEST_URI'];

// 如果请求的是 /api/users，则转发到 api/users.php
if (strpos($path, '/api/users') === 0) {
    include __DIR__ . '/api/users.php';
    exit;
}
// 如果请求的是其他 /api 路径，则转发到 api/index.php
elseif (strpos($path, '/api') === 0) {
    include __DIR__ . '/api/index.php';
    exit;
}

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