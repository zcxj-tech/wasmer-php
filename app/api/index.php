<?php
header('Content-Type: application/json');

// 系统信息接口
$systemInfo = [
    'php_version' => phpversion(),
    'server_software' => $_SERVER['SERVER_SOFTWARE'],
    'server_name' => $_SERVER['SERVER_NAME'],
    'request_method' => $_SERVER['REQUEST_METHOD'],
    'timestamp' => time(),
    'datetime' => date('Y-m-d H:i:s')
];

echo json_encode($systemInfo, JSON_PRETTY_PRINT);
?>