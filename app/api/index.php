<?php
header('Content-Type: application/json');

// 获取系统信息
$systemInfo = [
    'php_version' => phpversion(),
    'server_software' => $_SERVER['SERVER_SOFTWARE'],
    'server_name' => $_SERVER['SERVER_NAME'],
    'request_method' => $_SERVER['REQUEST_METHOD'],
    'timestamp' => time(),
    'datetime' => date('Y-m-d H:i:s')
];

// 返回 JSON 响应
echo json_encode($systemInfo, JSON_PRETTY_PRINT);
?>