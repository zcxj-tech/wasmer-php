<?php
header('Content-Type: application/json');
require_once '../config/db.php';

// 获取请求方法和路径
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['REQUEST_URI'];

// 处理用户管理接口
if (strpos($path, '/api/users') === 0) {
    switch ($method) {
        case 'GET':
            // 获取用户列表或单个用户
            if (preg_match('/\/api\/users\/(\d+)/', $path, $matches)) {
                // 获取单个用户
                $id = $matches[1];
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($user) {
                    echo json_encode(['success' => true, 'data' => $user]);
                } else {
                    echo json_encode(['success' => false, 'message' => '用户不存在']);
                }
            } else {
                // 获取所有用户
                $stmt = $pdo->query("SELECT * FROM users");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode(['success' => true, 'data' => $users]);
            }
            break;
        
        case 'POST':
            // 添加用户
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['name']) && isset($data['email'])) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
                    $stmt->execute([$data['name'], $data['email']]);
                    $id = $pdo->lastInsertId();
                    echo json_encode(['success' => true, 'data' => ['id' => $id, 'name' => $data['name'], 'email' => $data['email']]]);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => '添加用户失败: ' . $e->getMessage()]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => '缺少必要参数']);
            }
            break;
        
        case 'DELETE':
            // 删除用户
            if (preg_match('/\/api\/users\/(\d+)/', $path, $matches)) {
                $id = $matches[1];
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $result = $stmt->execute([$id]);
                if ($result) {
                    echo json_encode(['success' => true, 'message' => '用户删除成功']);
                } else {
                    echo json_encode(['success' => false, 'message' => '用户删除失败']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => '缺少用户ID']);
            }
            break;
        
        default:
            echo json_encode(['success' => false, 'message' => '不支持的请求方法']);
            break;
    }
} else {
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
}
?>