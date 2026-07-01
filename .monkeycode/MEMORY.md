# 用户指令记忆

## 格式

### 用户指令条目
[用户指令摘要]
- Date: [YYYY-MM-DD]
- Context: [提及的场景或时间]
- Instructions:
  - [内容]

### 项目知识条目
[项目知识摘要]
- Date: [YYYY-MM-DD]
- Context: Agent 在执行 [任务] 时发现
- Category: [运维部署|构建方法|测试方法|排错调试|工作流协作|环境配置]
- Instructions:
  - [内容]

## 条目

### 项目用户表架构：动态分表而非全局表
- Date: 2026-07-01
- Context: Agent 在执行 PDO 迁移和漏洞修复时发现
- Category: 排错调试
- Instructions:
  - 用户数据存储在动态表 `{appid}user` 中，不是全局 `api_users` 表
  - `api_users` 表从未有代码向其中写入数据，仅用于统计数据展示
  - `verifyApiUser()` 已改为查询 `{appid}user` 表
  - 所有金币/viptime/签名更新操作已改为操作 `{appid}user` 表
  - 列名映射：`jb`=金币, `fjtime`=封禁到期时间戳, `viptime`=VIP到期时间

### 密码处理规范
- Date: 2026-07-01
- Context: Agent 在执行密码安全加固时确定
- Category: 排错调试
- Instructions:
  - 密码字段使用 `trim()` 而非 `safeFilter()`，后者会破坏密码内容
  - 全部密码使用 bcrypt 哈希存储（`PASSWORD_BCRYPT`）
  - `verifyPassHash()` 函数先尝试验证 bcrypt，回退明文匹配，并自动升级明文
  - `checkAdmin()` 同样使用 bcrypt 验证

### PDO 迁移完成状态
- Date: 2026-07-01
- Context: Agent 在执行全项目 mysqli→PDO 迁移后确认
- Category: 环境配置
- Instructions:
  - 全部 162 个 PHP 文件使用 PDO，mysqli 已清零
  - PDO 模式：`prepare()` + `execute()` + `fetch(\PDO::FETCH_ASSOC)` + `rowCount()`
  - 事务：`beginTransaction()`(驼峰) + `commit()` + `rollback()`
  - 数据库连接：`getDB()` 返回 PDO 实例
