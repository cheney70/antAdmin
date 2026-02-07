# Ant Admin System

一个基于前后端分离架构的后台管理系统。

## 技术栈

### 后端
- Laravel 8
- PHP 7.4+
- MySQL 5.7+
- Redis
- JWT认证
- Swagger API文档

### 前端
- Vue 2.6
- Ant Design Vue
- Vuex
- Vue Router
- Axios

## 功能特性

1. **用户管理** - 用户的增删改查、角色分配、密码重置
2. **角色管理** - 角色的增删改查、权限分配
3. **菜单管理** - 菜单的增删改查、树形结构展示
4. **权限管理** - 权限的增删改查、与菜单关联
5. **操作日志** - 记录用户操作、日志查询、统计分析
6. **JWT认证** - 基于JWT的用户认证
7. **权限控制** - 基于RBAC的权限管理

## 项目结构

```
antAdmin/
├── backend/              # Laravel后端项目
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/    # 控制器
│   │   │   └── Middleware/     # 中间件
│   │   └── Models/            # 模型
│   ├── config/                # 配置文件
│   ├── database/
│   │   └── migrations/        # 数据库迁移文件
│   └── routes/                # 路由文件
└── frontend/             # Vue前端项目
    ├── src/
    │   ├── api/               # API接口
    │   ├── components/        # 组件
    │   ├── layout/            # 布局组件
    │   ├── router/            # 路由配置
    │   ├── store/             # Vuex状态管理
    │   ├── styles/            # 样式文件
    │   ├── utils/             # 工具函数
    │   └── views/             # 页面组件
    └── public/                # 静态资源
```

## 快速开始

### 后端安装

1. 复制环境配置文件
```bash
cd backend
cp .env.example .env
```

2. 配置数据库连接
编辑 `.env` 文件，设置数据库连接信息：
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. 生成JWT密钥
```bash
php artisan jwt:secret
```

4. 运行数据库迁移
```bash
php artisan migrate
```

5. 填充初始数据
```bash
php artisan db:seed
```

或者一次性执行迁移和填充：
```bash
php artisan migrate:fresh --seed
```

6. 启动开发服务器
```bash
php artisan serve
```

后端服务将运行在 `http://localhost:8000`

### 前端安装

1. 安装依赖
```bash
cd frontend
npm install
```

2. 启动开发服务器
```bash
npm run serve
```

前端服务将运行在 `http://localhost:8080`

## API文档

启动后端服务后，访问 `http://localhost:8000/api/documentation` 查看Swagger API文档。

## 默认账号

系统已预置以下测试账号：

| 用户名 | 密码 | 角色 | 权限 |
|--------|------|------|------|
| admin | 123456 | 超级管理员 | 所有权限 |
| editor | 123456 | 编辑员 | 只读权限 |
| user | 123456 | 普通用户 | 仅日志查看 |

**注意**：生产环境请务必修改默认密码！

## 开发说明

### 后端开发规范
- 遵循PSR-4自动加载规范
- 使用Laravel的Eloquent ORM进行数据库操作
- 控制器负责处理请求和响应
- 中间件用于认证和权限验证

### 运行测试

项目包含完整的单元测试和功能测试：

```bash
# 运行所有测试
cd backend
php artisan test

# 运行特定测试
php artisan test --filter=AuthTest
php artisan test --filter=UserTest

# 生成测试覆盖率报告
php artisan test --coverage
```

测试覆盖了所有核心功能：认证、用户管理、角色管理、权限管理、菜单管理、操作日志。

详细测试文档请参考：[backend/TESTING.md](backend/TESTING.md)

### 前端开发规范
- 使用Vue 2.x语法
- 组件命名使用PascalCase
- 使用Ant Design Vue组件库
- API请求统一封装在 `src/api/` 目录

## 数据库表结构

- `users` - 用户表
- `roles` - 角色表
- `permissions` - 权限表
- `menus` - 菜单表
- `role_user` - 用户角色关联表
- `permission_role` - 角色权限关联表
- `operation_logs` - 操作日志表

## 许可证

MIT License