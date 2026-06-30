# 简墨 API 开放平台

基于 PHP 后端 + 原生前端 (HTML/CSS/JS) 的全功能 API 管理平台。前端 UI 风格参考 Node.js 中文网 (nodejs.p2hp.com)。

## 目录结构

```
简墨API平台/
├── config.php              # 后端核心配置 (数据库连接、邮件、公共函数)
├── sql.sql                 # 数据库建表 SQL (导入即用)
├── index.php               # 原始 PHP 首页 (可保留或忽略)
├── doc.md                  # 原始接口文档 (17模块 160+接口说明)
├── favicon.ico             # 站点图标
│
├── api/                    # PHP 后端接口 (193 个端点, 100% 已对接)
│   ├── admin/              # 管理后台接口 (33 个)
│   ├── user/               # 用户接口 (39 个)
│   ├── dev/                # 开发者接口 (20 个)
│   ├── api_*.php           # 应用配置接口 (21 个, 根目录)
│   ├── shop/               # 商城接口 (9 个)
│   ├── km/                 # 卡密接口 (9 个)
│   ├── chat/               # 聊天接口 (9 个)
│   ├── forum/              # 论坛接口 (8 个)
│   ├── notice/             # 公告通知接口 (8 个)
│   ├── doc/                # 文档管理接口 (6 个)
│   ├── feedback/           # 反馈管理接口 (5 个)
│   ├── online/             # 在线客服接口 (5 个)
│   ├── vote/               # 投票接口 (4 个)
│   ├── statistics/         # 统计接口 (4 个)
│   ├── pay/                # 支付接口 (7 个, 含2个服务器回调)
│   ├── blindbox/           # 盲盒接口 (3 个)
│   └── file_*.php          # 文件接口 (3 个)
│
├── pay/                    # 易支付 SDK (epay 配置/库/样式)
├── phpmailer/              # PHPMailer 邮件库
├── js/                     # 原始前端 JS (main.min.js 等)
├── uploads/                # 文件上传目录
│
├── index.html              # 【新】落地首页 (Node.js 风格)
├── dev.html                # 【新】开发者中心 (登录/应用/配置/测试台)
├── admin.html              # 【新】管理后台 (统计/管理/配置/日志)
└── assets/                 # 【新】前端资源
    ├── css/style.css       # 共享设计系统
    └── js/
        ├── config.js       # 接口地址配置 (部署时修改此处)
        ├── api.js          # 全部 193 接口封装 + UI 组件
        ├── dev.js          # 开发者中心逻辑
        ├── admin.js        # 管理后台逻辑
        └── console.js      # 接口测试台 (96 个应用端接口可调)
```

## 部署方式

### 方式一：同域部署 (推荐)

将整个目录上传到 PHP 服务器根目录：

```
网站根目录/
├── config.php     <- 修改数据库连接信息
├── sql.sql        <- 导入到 MySQL
├── api/           <- PHP 后端
├── index.html     <- 新前端首页
├── dev.html       <- 开发者中心
├── admin.html     <- 管理后台
└── assets/        <- 前端资源
```

`assets/js/config.js` 中默认 `API_BASE: './api/'`，无需修改。

> 注意：若服务器同时存在 `index.php` 和 `index.html`，通常 PHP 服务器优先解析 `index.php`。如需使用新前端，可将 `index.php` 重命名为 `index_old.php`，或在服务器配置中指定 `DirectoryIndex index.html`。

### 方式二：前后端分离部署

1. 后端：将 `api/`、`config.php`、`pay/`、`phpmailer/`、`uploads/` 部署到 PHP 服务器
2. 前端：将 `*.html` 与 `assets/` 部署到任意静态服务器
3. 修改 `assets/js/config.js` 中的 `API_BASE` 为后端完整地址
4. 后端配置 CORS 跨域允许前端域名

## 数据库初始化

1. 创建 MySQL 数据库
2. 导入 `sql.sql` 建表
3. 修改 `config.php` 中的数据库连接参数 ($db_host, $db_user, $db_pass, $db_name)
4. 配置 `config.php` 中的邮箱 SMTP 信息 (用于验证码发送)

## 全部接口清单 (193 个, 100% 对接)

### 管理端 (开发者中心 + 管理后台)

| 模块 | 端点数 | 前端页面 |
|------|--------|----------|
| 管理后台 admin/ | 33 | admin.html |
| 开发者 dev/ | 20 | dev.html |
| 应用配置 api_* | 21 | dev.html (应用配置) |
| 文档管理 doc/ | 6 | dev.html (文档管理) |
| 反馈管理 feedback/ | 5 | dev.html (反馈管理) |
| 聊天 chat/ | 9 | dev.html (聊天管理) |
| 盲盒 blindbox/ | 3 | dev.html (盲盒管理) |
| IMEI admin/imei_* | 3 | dev.html (IMEI 管理) |

### 应用端 (接口测试台, dev.html → 接口测试台)

| 模块 | 端点数 | 说明 |
|------|--------|------|
| 用户 user/ | 39 | 登录/注册/签到/金币/VIP/头衔/排行等 |
| 商城 shop/ | 9 | 商品CRUD/购买/搜索/自定义 |
| 卡密 km/ | 9 | 生成/使用/删除/查询/批量操作 |
| 论坛 forum/ | 8 | 发帖/评论/版主管理 |
| 公告 notice/ | 8 | 通知/私信/更新公告 |
| 在线客服 online/ | 5 | 消息/回复/用户列表 |
| 支付 pay/ | 7 | 订单/充值/VIP (含2个服务器回调) |
| 投票 vote/ | 4 | 创建/参与/列表/详情 |
| 统计 statistics/ | 4 | 启动/在线/详情 |
| 文件 file_* | 3 | 上传/列表/删除 |

### 接口测试台使用

1. 进入 `dev.html` → 侧边栏「接口测试台」
2. 选择应用，填写测试用户账号密码
3. 切换模块标签 (用户/商城/卡密/论坛/公告/客服/支付/投票/统计/文件)
4. 填写参数，点击「调用」
5. 下方实时显示返回的 JSON 结果与耗时

## 技术说明

- 前端零构建依赖，纯原生 HTML + CSS + JavaScript
- 193 个 PHP 端点 100% 对接，零遗漏
- 请求层自动处理会话凭据注入、FormData 上传、统一响应解析
- 内置 Toast/Modal/分页/表格/表单/加载遮罩等 UI 组件
- 响应式设计，适配桌面与移动端
- 视觉风格参考 Node.js 中文网绿色主题
