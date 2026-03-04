-- 创建用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 添加测试数据
INSERT IGNORE INTO users (name, email) VALUES
('测试用户1', 'test1@example.com'),
('测试用户2', 'test2@example.com');