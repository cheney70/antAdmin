# Ant Admin 前端管理系统

基于 Vue 2.x 和 Ant Design Vue 2.x 的后台管理系统前端项目。

## 技术栈

- Vue 2.6.14
- Vue Router 3.5.3
- Vuex 3.6.2
- Ant Design Vue 1.7.8
- Axios 0.27.2
- Moment.js 2.29.4
- NProgress 0.2.0

## 功能特性

- 用户管理：增删改查、角色分配、密码重置、状态管理
- 角色管理：增删改查、权限分配、用户分配
- 权限管理：增删改查、权限分组、菜单关联
- 菜单管理：增删改查、树形结构展示、权限关联
- 操作日志：记录用户操作、日志查询、统计、导出
- JWT 认证：基于 JWT 的用户认证
- RBAC 权限控制：基于角色的访问控制
- 响应式布局：适配不同屏幕尺寸

## 项目结构

```
frontend/
├── public/                 # 静态资源
│   └── index.html        # HTML 模板
├── src/                   # 源代码
│   ├── api/             # API 接口
│   │   ├── admin.js      # 用户管理接口
│   │   ├── auth.js       # 认证接口
│   │   ├── menu.js       # 菜单管理接口
│   │   ├── operation-log.js # 操作日志接口
│   │   ├── permission.js # 权限管理接口
│   │   └── role.js      # 角色管理接口
│   ├── components/      # 公共组件
│   ├── layouts/         # 布局组件
│   │   ├── components/   # 布局子组件
│   │   │   ├── AppMain.vue
│   │   │   ├── Breadcrumb.vue
│   │   │   ├── Hamburger.vue
│   │   │   ├── Item.vue
│   │   │   ├── Link.vue
│   │   │   ├── Navbar.vue
│   │   │   ├── Screenfull.vue
│   │   │   ├── Sidebar.vue
│   │   │   └── SidebarItem.vue
│   │   └── Layout.vue
│   ├── router/          # 路由配置
│   │   └── index.js
│   ├── store/           # Vuex 状态管理
│   │   ├── modules/      # Vuex 模块
│   │   │   ├── app.js
│   │   │   ├── permission.js
│   │   │   └── user.js
│   │   └── index.js
│   ├── styles/          # 全局样式
│   │   └── variables.scss
│   ├── utils/           # 工具函数
│   │   ├── auth.js       # 认证工具
│   │   ├── request.js    # HTTP 请求封装
│   │   └── validate.js   # 表单验证
│   ├── views/           # 页面组件
│   │   ├── dashboard/    # 首页
│   │   ├── error/        # 错误页面
│   │   ├── login/        # 登录页面
│   │   └── system/       # 系统管理
│   │       ├── admin/       # 用户管理
│   │       ├── menu/        # 菜单管理
│   │       ├── operation-log/ # 操作日志
│   │       ├── permission/   # 权限管理
│   │       └── role/        # 角色管理
│   ├── App.vue          # 根组件
│   └── main.js          # 入口文件
├── .gitignore           # Git 忽略文件
├── babel.config.js      # Babel 配置
├── package.json         # 项目依赖
└── vue.config.js       # Vue CLI 配置
```

## 安装说明

### 环境要求

- Node.js >= 12.0.0
- npm >= 6.0.0

### 安装依赖

```bash
npm install
```

### 开发模式运行

```bash
npm run serve
```

访问 http://localhost:8080

### 生产环境构建

```bash
npm run build
```

构建产物在 `dist` 目录

### 代码检查

```bash
npm run lint
```

## 配置说明

### 环境变量

在项目根目录创建 `.env` 文件：

```env
VUE_APP_BASE_API=/api
```

### 代理配置

在 `vue.config.js` 中配置开发环境代理：

```javascript
devServer: {
  port: 8080,
  proxy: {
    '/api': {
      target: 'http://127.0.0.1:8000',
      changeOrigin: true,
      pathRewrite: {
        '^/api': '/api'
      }
    }
  }
}
```

## 使用说明

### 登录系统

1. 访问系统地址
2. 输入用户名和密码
3. 点击登录按钮
4. 登录成功后跳转到首页

默认账号：
- 用户名：admin
- 密码：admin123

### 用户管理

- 查询：支持按用户名、姓名、状态查询
- 新增：填写用户信息并保存
- 编辑：修改用户信息
- 删除：删除用户（软删除）
- 分配角色：为用户分配角色
- 重置密码：重置用户密码

### 角色管理

- 查询：支持按角色名称、角色编码、状态查询
- 新增：填写角色信息并保存
- 编辑：修改角色信息
- 删除：删除角色（软删除）
- 分配权限：为角色分配权限

### 权限管理

- 查询：支持按权限名称、权限编码、权限类型查询
- 新增：填写权限信息并保存
- 编辑：修改权限信息
- 删除：删除权限（软删除）

### 菜单管理

- 查询：支持按菜单标题、状态查询
- 新增：填写菜单信息并保存
- 编辑：修改菜单信息
- 删除：删除菜单（软删除）
- 树形展示：以树形结构展示菜单

### 操作日志

- 查询：支持按用户名、模块、操作、时间范围查询
- 查看详情：查看操作详情
- 导出：导出操作日志

## API 接口

所有 API 接口都在 `src/api/` 目录下定义，使用 `request` 工具进行 HTTP 请求。

### 示例

```javascript
import { getList, create, update, remove } from '@/api/admin'

export default {
  methods: {
    async fetchData() {
      const response = await getList({ page: 1, per_page: 15 })
      this.dataSource = response.data
    },
    async handleAdd() {
      await create({ username: 'test', name: '测试用户' })
      this.$message.success('创建成功')
    }
  }
}
```

## 状态管理

使用 Vuex 进行状态管理，主要模块包括：

- user：用户信息、Token
- app：应用设置（侧边栏、设备类型）
- permission：权限、路由

### 示例

```javascript
import { mapGetters } from 'vuex'

export default {
  computed: {
    ...mapGetters([
      'token',
      'userInfo',
      'sidebar'
    ])
  },
  methods: {
    async handleLogout() {
      await this.$store.dispatch('user/logout')
      this.$router.push('/login')
    }
  }
}
```

## 路由配置

路由配置在 `src/router/index.js` 中，支持动态路由和权限控制。

### 路由守卫

- 登录拦截：未登录用户跳转到登录页
- 权限控制：根据用户权限过滤路由
- 页面标题：自动设置页面标题

## 样式规范

- 使用 SCSS 编写样式
- 遵循 BEM 命名规范
- 使用 CSS 变量管理主题色

## 注意事项

1. 开发环境需要启动后端服务，并配置正确的代理地址
2. 生产环境构建前请修改 `VUE_APP_BASE_API` 环境变量
3. 所有 API 请求都会自动添加 Token 到请求头
4. Token 失效后会自动跳转到登录页
5. 使用 Ant Design Vue 组件时请参考官方文档
6. 路由配置中的 `hidden: true` 表示不在菜单中显示
7. 路由配置中的 `permission` 表示需要的权限
8. 所有表单验证规则都在组件中定义
9. 使用 `this.$message` 显示提示信息
10. 使用 `this.$confirm` 显示确认对话框

## 浏览器支持

- Chrome >= 60
- Firefox >= 60
- Safari >= 12
- Edge >= 79

## 常见问题

### 1. 安装依赖失败

尝试使用淘宝镜像：

```bash
npm install --registry=https://registry.npm.taobao.org
```

### 2. 跨域问题

开发环境已配置代理，生产环境需要后端配置 CORS。

### 3. Token 失效

Token 默认有效期为 60 分钟，失效后需要重新登录。

### 4. 权限不生效

检查路由配置中的 `permission` 字段是否正确，以及用户是否拥有对应权限。

## 开发建议

1. 遵循 Vue 官方风格指南
2. 组件命名使用 PascalCase
3. 文件命名使用 kebab-case
4. 使用 ESLint 进行代码检查
5. 提交代码前运行 `npm run lint`

## 许可证

MIT

## 联系方式

- 作者：Cheney
- 邮箱：support@example.com
