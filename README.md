# 前后端分离项目

## 项目结构

```
├── app/              # 前端构建输出目录
│   ├── api/          # 后端 PHP 接口
│   │   └── index.php # 后端测试接口
├── frontend/         # 前端 Vue 项目
│   ├── src/          # 前端源代码
│   │   ├── App.vue   # 主组件
│   │   ├── main.js   # 入口文件
│   │   └── style.css # 样式文件
│   ├── index.html    # HTML 模板
│   ├── package.json  # 前端依赖
│   └── vite.config.js # Vite 配置
├── .gitignore        # Git 忽略文件
└── README.md         # 项目说明
```

## 安装依赖

```bash
cd frontend
npm install
```

## 开发模式

```bash
cd frontend
npm run dev
```

## 构建项目

```bash
cd frontend
npm run build
```

## 测试后端接口

前端页面中有一个 "测试后端接口" 按钮，点击后会请求后端 `/api` 接口，返回系统信息和时间戳。
