# 简墨QQ 1460577994
# 能跑就行，别嫌丑
# 用着不爽就来骂，别偷偷改完装没看见
# QQ群: 422637757
# 后台管理 - 完整接口文档

> 版本: v1.0.0
> 基础URL: `https://yourdomain.com`  
> 数据格式: `application/json; charset=utf-8`

---

## 目录

- [返回格式说明](#返回格式说明)
- [Code码说明](#code码说明)
- [一、管理员接口](#一管理员接口)
- [二、开发者接口](#二开发者接口)
- [三、API设置接口](#三api设置接口)
- [四、用户接口](#四用户接口)
- [五、商城接口](#五商城接口)
- [六、卡密接口](#六卡密接口)
- [七、反馈接口](#七反馈接口)
- [八、文档接口](#八文档接口)
- [九、公告/通知接口](#九公告通知接口)
- [十、统计接口](#十统计接口)
- [十一、聊天接口](#十一聊天接口)
- [十二、论坛接口](#十二论坛接口)
- [十三、投票接口](#十三投票接口)
- [十四、盲盒接口](#十四盲盒接口)
- [十五、在线客服接口](#十五在线客服接口)
- [十六、文件接口](#十六文件接口)
- [十七、支付接口](#十七支付接口)

---

## 返回格式说明

所有接口统一返回JSON格式：

```json
{
    "code": 0,
    "msg": "操作成功",
    "data": {}
}
```

| 字段 | 类型 | 说明 |
|------|------|------|
| code | int | 状态码，0表示成功 |
| msg | string | 提示信息 |
| data | object/array | 返回数据（可选） |

---

## Code码说明

| Code | 说明 |
|------|------|
| 0 | 操作成功 |
| -1 | 参数错误/验证失败 |
| -2 | 权限不足 |
| -3 | 资源不存在 |
| -4 | 重复操作 |
| -5 | 频率限制 |
| 500 | 服务器内部错误 |

---

## 一、管理员接口

基础路径: `/api/admin/`

### 1.1 管理员登录

- **URL**: `/api/admin/login.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

- **返回示例**:
```json
{
    "code": 0,
    "msg": "登录成功",
    "data": {
        "user": "admin",
        "is_admin": 1
    }
}
```

### 1.2 开发者列表

- **URL**: `/api/admin/dev_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码，默认1 |
| limit | int | 否 | 每页数量，默认20 |

- **返回**: 开发者列表数组，含分页信息

### 1.3 编辑开发者

- **URL**: `/api/admin/dev_edit.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标开发者账号 |
| field | string | 是 | 要修改的字段 |
| value | string | 是 | 修改的值 |

### 1.4 删除开发者

- **URL**: `/api/admin/dev_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标开发者账号 |

### 1.5 封禁/解封开发者

- **URL**: `/api/admin/dev_ban.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标开发者账号 |
| status | int | 是 | 1封禁 0解封 |

### 1.6 设置开发者VIP

- **URL**: `/api/admin/dev_vip.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标开发者账号 |
| days | int | 是 | VIP天数 |

### 1.7 开发者API统计

- **URL**: `/api/admin/dev_api_count.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标开发者账号 |

- **返回**: 该开发者的API数量和调用统计

### 1.8 源码列表

- **URL**: `/api/admin/source_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |
| status | string | 否 | 筛选状态(pending/adopted/rejected) |

### 1.9 通过源码

- **URL**: `/api/admin/source_adopt.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 源码ID |

### 1.10 驳回源码

- **URL**: `/api/admin/source_reject.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 源码ID |
| reason | string | 否 | 驳回原因 |

### 1.11 上传精品源码

- **URL**: `/api/admin/boutique_upload.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| title | string | 是 | 标题 |
| content | string | 是 | 内容 |
| author | string | 否 | 作者 |

### 1.12 精品列表

- **URL**: `/api/admin/boutique_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 1.13 删除精品

- **URL**: `/api/admin/boutique_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 精品ID |

### 1.14 上传示例

- **URL**: `/api/admin/example_upload.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| title | string | 是 | 标题 |
| content | string | 是 | 内容 |
| lang | string | 否 | 编程语言 |

### 1.15 示例列表

- **URL**: `/api/admin/example_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 1.16 删除示例

- **URL**: `/api/admin/example_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 示例ID |

### 1.17 设置更新公告

- **URL**: `/api/admin/set_update.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| content | string | 是 | 更新内容 |

### 1.18 获取更新公告

- **URL**: `/api/admin/get_update.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

### 1.19 设置系统配置

- **URL**: `/api/admin/set_config.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| key | string | 是 | 配置键名 |
| value | string | 是 | 配置值 |

### 1.20 获取系统配置

- **URL**: `/api/admin/get_config.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| key | string | 否 | 配置键名，不传则返回全部 |

### 1.21 获取日志

- **URL**: `/api/admin/get_log.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |
| action | string | 否 | 按操作类型筛选 |

### 1.22 清空日志

- **URL**: `/api/admin/clear_log.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

### 1.23 获取统计概览

- **URL**: `/api/admin/get_stats.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

- **返回**: 系统各项统计数据（用户数、API数、调用次数等）

### 1.24 添加友情链接

- **URL**: `/api/admin/friend_link_add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| name | string | 是 | 链接名称 |
| url | string | 是 | 链接地址 |
| logo | string | 否 | Logo地址 |

### 1.25 删除友情链接

- **URL**: `/api/admin/friend_link_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 链接ID |

### 1.26 友情链接列表

- **URL**: `/api/admin/friend_link_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

### 1.27 支付订单列表

- **URL**: `/api/admin/pay_order_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |
| status | string | 否 | 按状态筛选 |

### 1.28 删除支付订单

- **URL**: `/api/admin/pay_order_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 订单ID |

### 1.29 删除源码

- **URL**: `/api/admin/source_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 源码ID |

### 1.30 在线人数统计

- **URL**: `/api/admin/online_count.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

- **返回**: 当前在线用户数量

### 1.31 添加IMEI

- **URL**: `/api/admin/imei_add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| imei | string | 是 | IMEI号 |
| remark | string | 否 | 备注 |

### 1.32 清空IMEI

- **URL**: `/api/admin/imei_clear.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |

### 1.33 IMEI列表

- **URL**: `/api/admin/imei_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 管理员账号 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

---

## 二、开发者接口

基础路径: `/api/dev/`

### 2.1 开发者注册

- **URL**: `/api/dev/register.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号(5-18位字母数字下划线) |
| pass | string | 是 | 密码(6-20位) |
| email | string | 是 | 邮箱 |
| qq | string | 否 | QQ号 |

### 2.2 开发者登录

- **URL**: `/api/dev/login.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |

- **返回**:
```json
{
    "code": 0,
    "msg": "登录成功",
    "data": {
        "user": "developer1",
        "email": "dev@example.com",
        "qq": "123456789",
        "is_admin": 0,
        "reg_time": "2024-01-01 00:00:00"
    }
}
```

### 2.3 个人信息

- **URL**: `/api/dev/personal.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |

### 2.4 修改密码

- **URL**: `/api/dev/modify_pass.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 原密码 |
| newpass | string | 是 | 新密码 |

### 2.5 修改邮箱

- **URL**: `/api/dev/modify_email.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| email | string | 是 | 新邮箱 |

### 2.6 修改邮箱验证码

- **URL**: `/api/dev/modify_email_code.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| code | string | 是 | 验证码 |

### 2.7 修改QQ

- **URL**: `/api/dev/modify_qq.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| qq | string | 是 | 新QQ号 |

### 2.8 找回密码

- **URL**: `/api/dev/retrieve.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| email | string | 是 | 注册邮箱 |
| code | string | 是 | 邮箱验证码 |
| newpass | string | 是 | 新密码 |

### 2.9 创建API

- **URL**: `/api/dev/create_api.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| name | string | 是 | API名称 |

- **返回**:
```json
{
    "code": 0,
    "msg": "创建成功",
    "data": {
        "appid": "app_xxxxxxxxxxxx",
        "secret": "sk_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
    }
}
```

### 2.10 API列表

- **URL**: `/api/dev/api_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 2.11 删除API

- **URL**: `/api/dev/api_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| appid | string | 是 | API的AppID |

### 2.12 API统计

- **URL**: `/api/dev/api_stats.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| appid | string | 是 | API的AppID |

### 2.13 购买记录

- **URL**: `/api/dev/shop_history.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 2.14 搜索商城

- **URL**: `/api/dev/search_shop.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| keyword | string | 是 | 搜索关键词 |
| page | int | 否 | 页码 |

### 2.15 源码列表

- **URL**: `/api/dev/source_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 2.16 上传源码

- **URL**: `/api/dev/source_upload.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| title | string | 是 | 标题 |
| content | string | 是 | 内容 |
| lang | string | 否 | 编程语言 |

### 2.17 精品列表

- **URL**: `/api/dev/boutique_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 2.18 精品详情

- **URL**: `/api/dev/boutique_details.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| id | int | 是 | 精品ID |

### 2.19 示例列表

- **URL**: `/api/dev/example_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 2.20 发送验证码

- **URL**: `/api/dev/send_yzm.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 账号 |
| pass | string | 是 | 密码 |
| email | string | 是 | 目标邮箱 |
| type | string | 否 | 类型(modify_email/retrieve) |

---

## 三、API设置接口

基础路径: `/api/`

### 3.1 获取API配置

- **URL**: `/api/api_get_config.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |

- **返回**: 该API的所有配置项

### 3.2 获取邮箱配置

- **URL**: `/api/api_get_email.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |

### 3.3 设置登录配置

- **URL**: `/api/api_set_login.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.4 设置注册配置

- **URL**: `/api/api_set_register.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.5 设置签到配置

- **URL**: `/api/api_set_sign.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| coin | int | 是 | 签到奖励金币数 |

### 3.6 设置注册赠送金币

- **URL**: `/api/api_set_reg_coin.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| coin | int | 是 | 注册赠送金币数 |

### 3.7 设置注册赠送VIP

- **URL**: `/api/api_set_reg_vip.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| days | int | 是 | 注册赠送VIP天数 |

### 3.8 设置应用名称

- **URL**: `/api/api_set_name.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| name | string | 是 | 应用名称 |

### 3.9 设置邮箱配置

- **URL**: `/api/api_set_email.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| host | string | 是 | SMTP主机 |
| port | int | 是 | SMTP端口 |
| user_email | string | 是 | 邮箱账号 |
| pass_email | string | 是 | 邮箱密码/授权码 |
| from_name | string | 否 | 发件人名称 |

### 3.10 设置商城配置

- **URL**: `/api/api_set_shop.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.11 设置文件上传配置

- **URL**: `/api/api_set_file.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| max_size | int | 是 | 最大文件大小(KB) |
| allow_types | string | 是 | 允许的文件类型(逗号分隔) |

### 3.12 设置反馈配置

- **URL**: `/api/api_set_feedback.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.13 设置聊天配置

- **URL**: `/api/api_set_chat.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.14 设置论坛配置

- **URL**: `/api/api_set_forum.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.15 设置投票配置

- **URL**: `/api/api_set_vote.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.16 设置盲盒配置

- **URL**: `/api/api_set_blindbox.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.17 设置在线客服配置

- **URL**: `/api/api_set_online.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |

### 3.18 设置转账手续费

- **URL**: `/api/api_set_transfer_fee.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| fee | int | 是 | 手续费(百分比) |

### 3.19 设置维护模式

- **URL**: `/api/api_set_maintain.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| status | int | 是 | 0关闭 1开启 |
| message | string | 否 | 维护提示信息 |

### 3.20 设置应用标题

- **URL**: `/api/api_set_appname.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| appname | string | 是 | 应用标题 |

### 3.21 设置页面标题

- **URL**: `/api/api_set_title.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| title | string | 是 | 页面标题 |

---

## 四、用户接口

基础路径: `/api/user/`

### 4.1 用户注册

- **URL**: `/api/user/register.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| email | string | 否 | 邮箱 |
| qq | string | 否 | QQ号 |
| invite | string | 否 | 邀请码 |

### 4.2 用户登录

- **URL**: `/api/user/login.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**:
```json
{
    "code": 0,
    "msg": "登录成功",
    "data": {
        "user": "testuser",
        "coin": 100,
        "vip_expire": "2024-12-31 23:59:59",
        "level": 3,
        "exp": 2000
    }
}
```

### 4.3 签到

- **URL**: `/api/user/sign.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**: 签到获得的金币数量

### 4.4 用户信息

- **URL**: `/api/user/info.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

### 4.5 修改密码

- **URL**: `/api/user/modify_pass.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 原密码 |
| newpass | string | 是 | 新密码 |

### 4.6 修改昵称

- **URL**: `/api/user/modify_name.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 新昵称 |

### 4.7 修改邮箱

- **URL**: `/api/user/modify_email.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| email | string | 是 | 新邮箱 |

### 4.8 修改邮箱验证码

- **URL**: `/api/user/modify_email_code.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| code | string | 是 | 验证码 |

### 4.9 修改QQ

- **URL**: `/api/user/modify_qq.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| qq | string | 是 | 新QQ号 |

### 4.10 修改个性签名

- **URL**: `/api/user/modify_autograph.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| autograph | string | 是 | 个性签名 |

### 4.11 修改头像

- **URL**: `/api/user/modify_portrait.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| portrait | string | 是 | 头像URL |

### 4.12 获取头像

- **URL**: `/api/user/get_portrait.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

### 4.13 找回密码

- **URL**: `/api/user/retrieve.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| email | string | 是 | 注册邮箱 |
| code | string | 是 | 验证码 |
| newpass | string | 是 | 新密码 |

### 4.14 发送验证码

- **URL**: `/api/user/send_yzm.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| email | string | 是 | 目标邮箱 |
| type | string | 否 | 类型(modify_email/retrieve) |

### 4.15 搜索用户

- **URL**: `/api/user/search.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 操作用户名 |
| pass | string | 是 | 操作用户密码 |
| keyword | string | 是 | 搜索关键词 |

### 4.16 判断VIP

- **URL**: `/api/user/judge_vip.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**: VIP状态和到期时间

### 4.17 排行榜

- **URL**: `/api/user/rank.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| type | string | 否 | 排行类型(coin/exp) |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 4.18 金币转账

- **URL**: `/api/user/coin_transfer.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 是 | 目标用户名 |
| coin | int | 是 | 转账金币数 |

### 4.19 金币消费

- **URL**: `/api/user/coin_spend.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| coin | int | 是 | 消费金币数 |
| reason | string | 否 | 消费原因 |

### 4.20 点赞

- **URL**: `/api/user/praise.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 是 | 目标用户名 |

### 4.21 点赞列表

- **URL**: `/api/user/praise_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 是 | 目标用户名 |

### 4.22 设置称号

- **URL**: `/api/user/set_title.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| title | string | 是 | 称号内容 |

### 4.23 移除称号

- **URL**: `/api/user/remove_title.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| title | string | 是 | 要移除的称号 |

### 4.24 删除称号

- **URL**: `/api/user/delete_title.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |

- **说明**: 删除目标用户的所有称号

### 4.25 用户列表

- **URL**: `/api/user/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 4.26 用户详情

- **URL**: `/api/user/detail.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |

### 4.27 编辑用户

- **URL**: `/api/user/edit.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| field | string | 是 | 要修改的字段 |
| value | string | 是 | 修改的值 |

### 4.28 设置金币

- **URL**: `/api/user/set_coin.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| coin | int | 是 | 设置的金币数(覆盖) |

### 4.29 直接设置金币(增减)

- **URL**: `/api/user/set_coin_direct.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| coin | int | 是 | 增减的金币数(正数增加，负数减少) |

### 4.30 设置VIP

- **URL**: `/api/user/set_vip.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| days | int | 是 | VIP天数 |

### 4.31 增加VIP时间

- **URL**: `/api/user/add_vip.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| days | int | 是 | 增加的VIP天数 |

### 4.32 封禁用户

- **URL**: `/api/user/ban.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| reason | string | 否 | 封禁原因 |

### 4.33 解封用户

- **URL**: `/api/user/unban.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |

### 4.34 删除用户

- **URL**: `/api/user/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |

### 4.35 批量删除用户

- **URL**: `/api/user/batch_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| users | string | 是 | 用户名列表(逗号分隔) |

### 4.36 设置用户QQ

- **URL**: `/api/user/set_qq.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| qq | string | 是 | QQ号 |

### 4.37 赋予称号

- **URL**: `/api/user/give_title.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| title | string | 是 | 称号内容 |

### 4.38 发送邮件给用户

- **URL**: `/api/user/send_email.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| title | string | 是 | 邮件标题 |
| content | string | 是 | 邮件内容 |

### 4.39 数据集

- **URL**: `/api/user/dataset.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**: 用户相关数据集（用于数据导出等）

---

## 五、商城接口

基础路径: `/api/shop/`

### 5.1 创建商品

- **URL**: `/api/shop/create.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 商品名称 |
| price | int | 是 | 价格(金币) |
| content | string | 是 | 商品描述 |
| stock | int | 否 | 库存数量(-1为无限) |
| type | string | 否 | 商品类型 |

### 5.2 商品列表

- **URL**: `/api/shop/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |
| type | string | 否 | 按类型筛选 |

### 5.3 修改商品

- **URL**: `/api/shop/modify.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 商品ID |
| name | string | 否 | 商品名称 |
| price | int | 否 | 价格 |
| content | string | 否 | 描述 |
| stock | int | 否 | 库存 |

### 5.4 删除商品

- **URL**: `/api/shop/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 商品ID |

### 5.5 搜索商品

- **URL**: `/api/shop/search.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| keyword | string | 是 | 搜索关键词 |

### 5.6 商品详情

- **URL**: `/api/shop/details.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 商品ID |

### 5.7 购买商品

- **URL**: `/api/shop/buy.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 商品ID |
| quantity | int | 否 | 购买数量，默认1 |

### 5.8 批量删除商品

- **URL**: `/api/shop/batch_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| ids | string | 是 | 商品ID列表(逗号分隔) |

### 5.9 添加自定义商品

- **URL**: `/api/shop/add_custom.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 商品名称 |
| price | int | 是 | 价格(金币) |
| content | string | 是 | 商品内容/卡密 |
| stock | int | 否 | 库存 |

---

## 六、卡密接口

基础路径: `/api/km/`

### 6.1 创建卡密

- **URL**: `/api/km/create.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 卡密名称 |
| content | string | 是 | 卡密内容 |
| stock | int | 是 | 生成数量 |

- **返回**: 生成的卡密列表

### 6.2 使用卡密

- **URL**: `/api/km/use.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| code | string | 是 | 卡密代码 |

### 6.3 卡密列表

- **URL**: `/api/km/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 6.4 查询单个卡密

- **URL**: `/api/km/query_one.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| code | string | 是 | 卡密代码 |

### 6.5 判断卡密

- **URL**: `/api/km/judge.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| code | string | 是 | 卡密代码 |

- **返回**: 卡密状态（未使用/已使用/已过期）

### 6.6 删除卡密

- **URL**: `/api/km/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 卡密ID |

### 6.7 批量删除卡密

- **URL**: `/api/km/batch_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| ids | string | 是 | 卡密ID列表(逗号分隔) |

### 6.8 卡密数据库列表

- **URL**: `/api/km/db_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 6.9 删除已使用卡密

- **URL**: `/api/km/db_delete_used.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

---

## 七、反馈接口

基础路径: `/api/feedback/`

### 7.1 反馈列表

- **URL**: `/api/feedback/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 7.2 发送反馈

- **URL**: `/api/feedback/send.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| content | string | 是 | 反馈内容 |
| contact | string | 否 | 联系方式 |

### 7.3 删除反馈

- **URL**: `/api/feedback/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 反馈ID |

### 7.4 批量删除反馈

- **URL**: `/api/feedback/batch_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| ids | string | 是 | 反馈ID列表(逗号分隔) |

### 7.5 回复反馈

- **URL**: `/api/feedback/reply.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 反馈ID |
| content | string | 是 | 回复内容 |

---

## 八、文档接口

基础路径: `/api/doc/`

### 8.1 创建文档

- **URL**: `/api/doc/create.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| title | string | 是 | 文档标题 |
| content | string | 是 | 文档内容 |

### 8.2 文档列表

- **URL**: `/api/doc/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 8.3 查询文档

- **URL**: `/api/doc/query.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 文档ID |

### 8.4 修改文档

- **URL**: `/api/doc/modify.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 文档ID |
| title | string | 否 | 新标题 |
| content | string | 否 | 新内容 |

### 8.5 删除文档

- **URL**: `/api/doc/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 文档ID |

### 8.6 批量删除文档

- **URL**: `/api/doc/batch_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| ids | string | 是 | 文档ID列表(逗号分隔) |

---

## 九、公告/通知接口

基础路径: `/api/notice/`

### 9.1 发布公告

- **URL**: `/api/notice/release.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| title | string | 是 | 公告标题 |
| content | string | 是 | 公告内容 |

### 9.2 获取公告

- **URL**: `/api/notice/get.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 否 | 公告ID，不传则返回最新 |

### 9.3 删除公告

- **URL**: `/api/notice/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 公告ID |

### 9.4 发布更新公告

- **URL**: `/api/notice/update_release.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| content | string | 是 | 更新内容 |

### 9.5 获取更新公告

- **URL**: `/api/notice/update_get.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

### 9.6 发送私信

- **URL**: `/api/notice/send.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 发送者用户名 |
| pass | string | 是 | 发送者密码 |
| target | string | 是 | 接收者用户名 |
| content | string | 是 | 消息内容 |

### 9.7 私信列表

- **URL**: `/api/notice/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 9.8 清空私信

- **URL**: `/api/notice/clear_private_msg.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

---

## 十、统计接口

基础路径: `/api/statistics/`

### 10.1 添加统计

- **URL**: `/api/statistics/add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| action | string | 是 | 统计动作 |
| value | string | 否 | 统计值 |

### 10.2 获取统计

- **URL**: `/api/statistics/get.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| type | string | 否 | 统计类型 |
| date | string | 否 | 日期(YYYY-MM-DD) |

### 10.3 统计详情

- **URL**: `/api/statistics/details.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| start_date | string | 否 | 开始日期 |
| end_date | string | 否 | 结束日期 |

### 10.4 在线统计

- **URL**: `/api/statistics/online.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**: 当前在线用户数量及列表

---

## 十一、聊天接口

基础路径: `/api/chat/`

### 11.1 发送消息

- **URL**: `/api/chat/send.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 是 | 接收者用户名 |
| content | string | 是 | 消息内容 |

### 11.2 获取私聊消息

- **URL**: `/api/chat/get_private.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 是 | 对方用户名 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 11.3 删除消息

- **URL**: `/api/chat/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 消息ID |

### 11.4 获取聊天列表

- **URL**: `/api/chat/get_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

- **返回**: 最近的聊天会话列表

### 11.5 AI回复

- **URL**: `/api/chat/ai_reply.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| content | string | 是 | 用户输入内容 |

- **返回**: AI生成的回复内容

### 11.6 清空AI对话

- **URL**: `/api/chat/ai_clear.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

### 11.7 添加词库

- **URL**: `/api/chat/lexicon_add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| keyword | string | 是 | 关键词 |
| reply | string | 是 | 回复内容 |

### 11.8 删除词库

- **URL**: `/api/chat/lexicon_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| id | int | 是 | 词库ID |

### 11.9 词库列表

- **URL**: `/api/chat/lexicon_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

---

## 十二、论坛接口

基础路径: `/api/forum/`

### 12.1 发帖

- **URL**: `/api/forum/create.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| title | string | 是 | 帖子标题 |
| content | string | 是 | 帖子内容 |
| category | string | 否 | 分类 |

### 12.2 帖子列表

- **URL**: `/api/forum/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |
| category | string | 否 | 按分类筛选 |
| sort | string | 否 | 排序方式(new/hot) |

### 12.3 帖子详情

- **URL**: `/api/forum/detail.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 帖子ID |

### 12.4 评论

- **URL**: `/api/forum/comment.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| post_id | int | 是 | 帖子ID |
| content | string | 是 | 评论内容 |

### 12.5 删除帖子

- **URL**: `/api/forum/delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 帖子ID |

### 12.6 清空评论

- **URL**: `/api/forum/clear_comment.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| post_id | int | 是 | 帖子ID |

### 12.7 添加版主

- **URL**: `/api/forum/moderator_add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 版主用户名 |
| category | string | 否 | 管理的分类 |

### 12.8 版主列表

- **URL**: `/api/forum/moderator_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |

---

## 十三、投票接口

基础路径: `/api/vote/`

### 13.1 创建投票

- **URL**: `/api/vote/create.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| title | string | 是 | 投票标题 |
| options | string | 是 | 选项(JSON数组) |
| end_time | string | 否 | 截止时间 |

### 13.2 参与投票

- **URL**: `/api/vote/do.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 投票ID |
| option_id | int | 是 | 选项ID |

### 13.3 投票列表

- **URL**: `/api/vote/list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 13.4 投票详情

- **URL**: `/api/vote/detail.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 投票ID |

---

## 十四、盲盒接口

基础路径: `/api/blindbox/`

### 14.1 添加盲盒

- **URL**: `/api/blindbox/add.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 盲盒名称 |
| items | string | 是 | 物品列表(JSON) |
| price | int | 是 | 价格(金币) |

### 14.2 获取盲盒

- **URL**: `/api/blindbox/get.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 否 | 盲盒ID，不传返回列表 |

### 14.3 上传盲盒

- **URL**: `/api/blindbox/upload.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| name | string | 是 | 盲盒名称 |
| items | string | 是 | 物品列表(JSON) |
| price | int | 是 | 价格(金币) |
| image | file | 否 | 盲盒封面图片 |

---

## 十五、在线客服接口

基础路径: `/api/online/`

### 15.1 用户发送消息

- **URL**: `/api/online/send.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| content | string | 是 | 消息内容 |

### 15.2 管理员回复

- **URL**: `/api/online/admin_reply.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 是 | 目标用户名 |
| content | string | 是 | 回复内容 |

### 15.3 获取消息记录

- **URL**: `/api/online/get_messages.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| target | string | 否 | 指定用户(管理员用) |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 15.4 清空消息

- **URL**: `/api/online/clear.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |
| target | string | 否 | 指定用户，不传清空全部 |

### 15.5 用户列表

- **URL**: `/api/online/user_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 管理员用户名 |
| pass | string | 是 | 管理员密码 |

- **返回**: 有客服消息的用户列表

---

## 十六、文件接口

基础路径: `/api/`

### 16.1 上传文件

- **URL**: `/api/file_upload.php`
- **方法**: POST (multipart/form-data)
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| file | file | 是 | 文件(支持jpg/png/gif等) |

- **返回**:
```json
{
    "code": 0,
    "msg": "上传成功",
    "data": {
        "url": "https://yourdomain.com/uploads/xxx.jpg",
        "size": "1.5 MB",
        "type": "image/jpeg"
    }
}
```

### 16.2 文件列表

- **URL**: `/api/file_list.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

### 16.3 删除文件

- **URL**: `/api/file_delete.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 用户名 |
| pass | string | 是 | 密码 |
| id | int | 是 | 文件ID |

---

## 十七、支付接口

基础路径: `/api/pay/`

### 17.1 创建支付订单

- **URL**: `/api/pay/create_order.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 开发者账号 |
| appid | string | 是 | AppID |
| money | float | 是 | 支付金额 |
| type | string | 是 | 类型: vip/coin |
| pass | string | 是 | 开发者密码 |
| remark | string | 否 | 备注 |

- **返回**:
```json
{
    "code": 0,
    "msg": "订单创建成功",
    "data": {
        "order_no": "20240101120000123456",
        "pay_url": "https://pay.example.com/submit.php?pid=xxx&...",
        "money": "10.00",
        "type": "vip"
    }
}
```

### 17.2 支付异步通知

- **URL**: `/api/pay/notify_url.php`
- **方法**: POST (由支付网关回调)
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| pay_type | string | 是 | 支付方式(alipay/wxpay) |
| trade_no | string | 是 | 支付平台交易号 |
| out_trade_no | string | 是 | 商户订单号 |
| trade_status | string | 是 | 交易状态(TRADE_SUCCESS) |
| pay_money | string | 是 | 实付金额 |
| param | string | 否 | 附加参数 |
| sign | string | 是 | 签名 |
| sign_type | string | 是 | 签名类型(MD5) |

- **返回**: `success` (纯文本)

### 17.3 支付同步跳转

- **URL**: `/api/pay/return_url.php`
- **方法**: GET (用户支付后跳转)
- **参数**: 同异步通知参数(GET方式)
- **返回**: HTML支付结果页面

### 17.4 查询订单状态

- **URL**: `/api/pay/get_order.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |
| order_no | string | 是 | 订单号 |

- **返回**:
```json
{
    "code": 0,
    "msg": "查询成功",
    "data": {
        "order_no": "20240101120000123456",
        "appid": "app_xxxxxxxxxxxx",
        "money": "10.00",
        "type": "vip",
        "remark": "",
        "status": "paid",
        "status_text": "已支付",
        "trade_no": "2024010121001234567",
        "pay_type": "alipay",
        "pay_money": "10.00",
        "create_time": "2024-01-01 12:00:00",
        "pay_time": "2024-01-01 12:01:00"
    }
}
```

### 17.5 VIP购买页面

- **URL**: `/api/pay/vip_page.php`
- **方法**: GET
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |

- **返回**: HTML页面，包含月度VIP(10元/30天)、季度VIP(30元/90天)、年度VIP(99元/365天)三个套餐

### 17.6 金币购买页面

- **URL**: `/api/pay/coin_page.php`
- **方法**: GET
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| appid | string | 是 | AppID |
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |

- **返回**: HTML页面，包含基础包(5元/50金币)、超值包(20元/220金币)、豪华包(50元/580金币)、至尊包(100元/1200金币)四个套餐

### 17.7 获取支付配置

- **URL**: `/api/pay/epay_config.php`
- **方法**: POST
- **参数**:

| 参数 | 类型 | 必填 | 说明 |
|------|------|------|------|
| user | string | 是 | 开发者账号 |
| pass | string | 是 | 开发者密码 |

- **返回**:
```json
{
    "code": 0,
    "msg": "获取成功",
    "data": {
        "pay_id": "your_pay_id",
        "pay_url": "https://pay.example.com/submit.php"
    }
}
```

> 注意: 此接口不返回支付密钥(PAY_KEY)，确保安全性。

---

## 附录：接口统计

| 模块 | 接口数量 | 基础路径 |
|------|----------|----------|
| 管理员接口 | 33 | /api/admin/ |
| 开发者接口 | 20 | /api/dev/ |
| API设置接口 | 21 | /api/ |
| 用户接口 | 39 | /api/user/ |
| 商城接口 | 9 | /api/shop/ |
| 卡密接口 | 9 | /api/km/ |
| 反馈接口 | 5 | /api/feedback/ |
| 文档接口 | 6 | /api/doc/ |
| 公告/通知接口 | 9 | /api/notice/ |
| 统计接口 | 4 | /api/statistics/ |
| 聊天接口 | 9 | /api/chat/ |
| 论坛接口 | 8 | /api/forum/ |
| 投票接口 | 4 | /api/vote/ |
| 盲盒接口 | 3 | /api/blindbox/ |
| 在线客服接口 | 5 | /api/online/ |
| 文件接口 | 3 | /api/ |
| 支付接口 | 7 | /api/pay/ |
| **合计** | **194** | - |
