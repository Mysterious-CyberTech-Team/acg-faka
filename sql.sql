/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ============================================================
-- 1. 开发者/后台用户表
-- ============================================================
CREATE TABLE IF NOT EXISTS `developers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user` varchar(50) NOT NULL COMMENT '账号',
  `pass` varchar(255) NOT NULL COMMENT '密码',
  `email` varchar(100) NOT NULL COMMENT '邮箱',
  `QQ` varchar(20) NOT NULL DEFAULT '' COMMENT 'QQ号',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `portrait` varchar(255) NOT NULL DEFAULT '' COMMENT '头像URL',
  `viptime` int(11) NOT NULL DEFAULT '0' COMMENT 'VIP到期时间戳',
  `zctime` datetime NOT NULL COMMENT '注册时间',
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0封禁',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '余额',
  `api_count` int(11) NOT NULL DEFAULT '0' COMMENT '创建的API数量',
  `reg_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '注册IP',
  `last_login` int(11) NOT NULL DEFAULT '0' COMMENT '最后登录时间',
  `is_admin` int(1) NOT NULL DEFAULT '0' COMMENT '是否管理员 0否 1管理员 2超级管理员',
  `role` varchar(20) NOT NULL DEFAULT 'user' COMMENT '角色 user/admin/superadmin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='开发者/后台用户表' AUTO_INCREMENT=1;

-- ============================================================
-- 1b. 管理员表(独立后台管理员)
-- ============================================================
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user` varchar(50) NOT NULL COMMENT '账号',
  `pass` varchar(255) NOT NULL COMMENT '密码(bcrypt)',
  `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `role` varchar(20) NOT NULL DEFAULT 'superadmin' COMMENT '角色',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `last_login` int(11) NOT NULL DEFAULT '0' COMMENT '最后登录时间戳',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='后台管理员表' AUTO_INCREMENT=1;

-- ============================================================
-- 2. API列表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_list` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT 'API唯一标识',
  `user` varchar(50) NOT NULL COMMENT '所属开发者账号',
  `name` varchar(100) NOT NULL COMMENT 'API名称',
  `secret_key` varchar(100) NOT NULL COMMENT 'API密钥',
  `time` datetime NOT NULL COMMENT '创建时间',
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0停用',
  -- 功能开关
  `login_open` int(1) NOT NULL DEFAULT '1' COMMENT '登录功能 1开 0关',
  `login_msg` varchar(255) NOT NULL DEFAULT '登录功能已关闭' COMMENT '登录关闭提示',
  `reg_open` int(1) NOT NULL DEFAULT '1' COMMENT '注册功能 1开 0关',
  `reg_msg` varchar(255) NOT NULL DEFAULT '注册功能已关闭' COMMENT '注册关闭提示',
  `yzm_open` int(1) NOT NULL DEFAULT '1' COMMENT '验证码功能 1开 0关',
  `yzm_msg` varchar(255) NOT NULL DEFAULT '验证码功能已关闭' COMMENT '验证码关闭提示',
  `reg_gift_coin` int(11) NOT NULL DEFAULT '0' COMMENT '注册赠送金币',
  `reg_gift_vip` int(11) NOT NULL DEFAULT '0' COMMENT '注册赠送VIP天数',
  `sign_open` int(1) NOT NULL DEFAULT '1' COMMENT '签到功能 1开 0关',
  `sign_msg` varchar(255) NOT NULL DEFAULT '签到功能已关闭' COMMENT '签到关闭提示',
  `sign_coin` int(11) NOT NULL DEFAULT '0' COMMENT '签到奖励金币',
  `shop_open` int(1) NOT NULL DEFAULT '1' COMMENT '商城功能 1开 0关',
  `shop_msg` varchar(255) NOT NULL DEFAULT '商城功能已关闭' COMMENT '商城关闭提示',
  `file_open` int(1) NOT NULL DEFAULT '1' COMMENT '文件功能 1开 0关',
  `file_msg` varchar(255) NOT NULL DEFAULT '文件功能已关闭' COMMENT '文件关闭提示',
  `feedback_open` int(1) NOT NULL DEFAULT '1' COMMENT '反馈功能 1开 0关',
  `feedback_msg` varchar(255) NOT NULL DEFAULT '反馈功能已关闭' COMMENT '反馈关闭提示',
  `chat_open` int(1) NOT NULL DEFAULT '1' COMMENT '聊天功能 1开 0关',
  `forum_open` int(1) NOT NULL DEFAULT '1' COMMENT '论坛功能 1开 0关',
  `vote_open` int(1) NOT NULL DEFAULT '1' COMMENT '投票功能 1开 0关',
  `blindbox_open` int(1) NOT NULL DEFAULT '1' COMMENT '盲盒功能 1开 0关',
  `online_open` int(1) NOT NULL DEFAULT '1' COMMENT '在线客服功能 1开 0关',
  -- 邮箱配置
  `email_smtp` varchar(100) NOT NULL DEFAULT '' COMMENT 'SMTP邮箱',
  `email_auth` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱授权码',
  -- 转账手续费
  `transfer_fee` int(3) NOT NULL DEFAULT '0' COMMENT '转账手续费百分比(0-99)',
  -- 维护模式
  `maintain_open` int(1) NOT NULL DEFAULT '0' COMMENT '维护模式 0关 1开',
  `maintain_msg` varchar(255) NOT NULL DEFAULT '系统维护中' COMMENT '维护提示',
  -- 软件信息
  `app_name` varchar(100) NOT NULL DEFAULT '' COMMENT '软件名称',
  `app_title` varchar(100) NOT NULL DEFAULT '' COMMENT '网页标题',
  PRIMARY KEY (`id`),
  UNIQUE KEY `appid` (`appid`),
  KEY `user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='API列表' AUTO_INCREMENT=1;

-- ============================================================
-- 3. API用户表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '用户账号',
  `pass` varchar(255) NOT NULL COMMENT '密码',
  `email` varchar(100) NOT NULL COMMENT '邮箱',
  `QQ` varchar(20) NOT NULL DEFAULT '' COMMENT 'QQ号',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `portrait` varchar(255) NOT NULL DEFAULT '' COMMENT '头像URL',
  `coin` int(11) NOT NULL DEFAULT '0' COMMENT '金币',
  `exp` int(11) NOT NULL DEFAULT '0' COMMENT '经验值',
  `viptime` int(11) NOT NULL DEFAULT '0' COMMENT 'VIP到期时间戳',
  `zctime` datetime NOT NULL COMMENT '注册时间',
  `qm` varchar(255) NOT NULL DEFAULT '这个人很懒，还没有签名' COMMENT '签名',
  `fjtime` int(11) NOT NULL DEFAULT '0' COMMENT '封禁到期时间戳',
  `last_login` int(11) NOT NULL DEFAULT '0' COMMENT '最后登录时间',
  `login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '登录IP',
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0封禁',
  -- 称号系统
  `title_name` varchar(50) NOT NULL DEFAULT '' COMMENT '称号名称',
  `title_price` int(11) NOT NULL DEFAULT '0' COMMENT '称号价格',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_user` (`appid`,`user`),
  UNIQUE KEY `app_email` (`appid`,`email`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='API用户表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 4. 卡密表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_km` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `km` varchar(50) NOT NULL COMMENT '卡密',
  `type` varchar(20) NOT NULL COMMENT '类型 vip/coin',
  `value` int(11) NOT NULL COMMENT '数值(VIP天数或金币数)',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0未使用 1已使用',
  `use_time` datetime DEFAULT NULL COMMENT '使用时间',
  `use_user` varchar(50) DEFAULT NULL COMMENT '使用用户',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_km` (`appid`,`km`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='卡密表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 5. 商品表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_shop` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `name` varchar(100) NOT NULL COMMENT '商品名称',
  `price` int(11) NOT NULL COMMENT '价格(金币)',
  `stock` int(11) NOT NULL DEFAULT '0' COMMENT '库存',
  `sold` int(11) NOT NULL DEFAULT '0' COMMENT '已售',
  `type` varchar(20) NOT NULL COMMENT '类型 vip/text/custom',
  `tips` varchar(255) NOT NULL COMMENT '购买成功提示/VIP天数/自定义内容',
  `discount` decimal(3,2) NOT NULL DEFAULT '1.00' COMMENT '会员折扣',
  `introduce` text COMMENT '商品介绍',
  `img` varchar(255) DEFAULT NULL COMMENT '商品图片',
  `link` varchar(255) DEFAULT NULL COMMENT '下载链接(text类型)',
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '状态 1上架 0下架',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='商品表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 6. 反馈表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_feedback` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '用户账号',
  `content` text NOT NULL COMMENT '反馈内容',
  `reply` text COMMENT '回复内容',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0未回复 1已回复',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `reply_time` datetime DEFAULT NULL COMMENT '回复时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='反馈表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 7. 文档表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_doc` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `title` varchar(100) NOT NULL COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `update_time` datetime NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文档表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 8. 文件表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_file` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `filename` varchar(255) NOT NULL COMMENT '文件名',
  `filepath` varchar(255) NOT NULL COMMENT '文件路径',
  `filesize` varchar(50) NOT NULL COMMENT '文件大小',
  `downloads` int(11) NOT NULL DEFAULT '0' COMMENT '下载次数',
  `vip_only` int(1) NOT NULL DEFAULT '0' COMMENT '是否VIP专属 0否 1是',
  `status` int(1) NOT NULL DEFAULT '1' COMMENT '状态 1正常 0禁用',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 9. 公告表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_notice` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `content` text NOT NULL COMMENT '公告内容',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='公告表(共用)' AUTO_INCREMENT=1;

-- ============================================================
-- 10. 签到记录表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_sign_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '用户账号',
  `sign_date` varchar(20) NOT NULL COMMENT '签到日期 Y-m-d',
  `coin` int(11) NOT NULL DEFAULT '0' COMMENT '获得金币',
  `sign_time` int(11) NOT NULL COMMENT '签到时间戳',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_user_date` (`appid`,`user`,`sign_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='签到记录表' AUTO_INCREMENT=1;

-- ============================================================
-- 11. 验证码表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_yzm` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL COMMENT '邮箱',
  `yzm` varchar(10) NOT NULL COMMENT '验证码',
  `type` varchar(20) NOT NULL COMMENT '类型 reg/reset/modify',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0未使用 1已使用',
  `create_time` int(11) NOT NULL COMMENT '创建时间戳',
  PRIMARY KEY (`id`),
  KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='验证码表' AUTO_INCREMENT=1;

-- ============================================================
-- 12. 聊天记录表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_chat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '发送者',
  `content` text NOT NULL COMMENT '内容',
  `is_admin` int(1) NOT NULL DEFAULT '0' COMMENT '是否管理员发送',
  `create_time` int(11) NOT NULL COMMENT '发送时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='聊天记录表' AUTO_INCREMENT=1;

-- ============================================================
-- 13. 私信表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_private_msg` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user_from` varchar(50) NOT NULL COMMENT '发送者',
  `user_to` varchar(50) NOT NULL COMMENT '接收者',
  `content` text NOT NULL COMMENT '内容',
  `create_time` int(11) NOT NULL COMMENT '发送时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='私信表' AUTO_INCREMENT=1;

-- ============================================================
-- 14. 论坛帖子表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_forum` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '发帖用户',
  `title` varchar(200) NOT NULL COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `create_time` int(11) NOT NULL COMMENT '发帖时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='论坛帖子表' AUTO_INCREMENT=1;

-- ============================================================
-- 15. 论坛评论表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_forum_comment` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `forum_id` int(11) NOT NULL COMMENT '帖子ID',
  `user` varchar(50) NOT NULL COMMENT '评论用户',
  `content` text NOT NULL COMMENT '评论内容',
  `create_time` int(11) NOT NULL COMMENT '评论时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`),
  KEY `forum_id` (`forum_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='论坛评论表' AUTO_INCREMENT=1;

-- ============================================================
-- 16. 投票表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_vote` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `title` varchar(200) NOT NULL COMMENT '投票标题',
  `option1` varchar(200) NOT NULL DEFAULT '' COMMENT '选项1',
  `option2` varchar(200) NOT NULL DEFAULT '' COMMENT '选项2',
  `option3` varchar(200) NOT NULL DEFAULT '' COMMENT '选项3',
  `option4` varchar(200) NOT NULL DEFAULT '' COMMENT '选项4',
  `option5` varchar(200) NOT NULL DEFAULT '' COMMENT '选项5',
  `vote1` int(11) NOT NULL DEFAULT '0' COMMENT '选项1票数',
  `vote2` int(11) NOT NULL DEFAULT '0' COMMENT '选项2票数',
  `vote3` int(11) NOT NULL DEFAULT '0' COMMENT '选项3票数',
  `vote4` int(11) NOT NULL DEFAULT '0' COMMENT '选项4票数',
  `vote5` int(11) NOT NULL DEFAULT '0' COMMENT '选项5票数',
  `create_time` int(11) NOT NULL COMMENT '创建时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='投票表' AUTO_INCREMENT=1;

-- ============================================================
-- 17. 投票记录表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_vote_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '投票用户',
  `vote_id` int(11) NOT NULL COMMENT '投票ID',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_user_vote` (`appid`,`user`,`vote_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='投票记录表' AUTO_INCREMENT=1;

-- ============================================================
-- 18. 盲盒表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_blindbox` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '投放用户',
  `sex` int(1) NOT NULL DEFAULT '0' COMMENT '性别 0男 1女',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
  `portrait` varchar(255) NOT NULL DEFAULT '' COMMENT '头像',
  `introduce` varchar(255) NOT NULL DEFAULT '' COMMENT '自我介绍',
  `contact` varchar(100) NOT NULL DEFAULT '' COMMENT '联系方式',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0在池中 1已被抽',
  `draw_user` varchar(50) DEFAULT NULL COMMENT '抽取用户',
  `create_time` int(11) NOT NULL COMMENT '投放时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='盲盒表' AUTO_INCREMENT=1;

-- ============================================================
-- 19. 在线客服消息表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_online_msg` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '用户',
  `content` text NOT NULL COMMENT '消息内容',
  `is_admin` int(1) NOT NULL DEFAULT '0' COMMENT '是否管理员',
  `create_time` int(11) NOT NULL COMMENT '时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='在线客服消息表' AUTO_INCREMENT=1;

-- ============================================================
-- 20. 点赞表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_praise` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user_from` varchar(50) NOT NULL COMMENT '点赞者',
  `user_to` varchar(50) NOT NULL COMMENT '被点赞者',
  `create_time` int(11) NOT NULL COMMENT '时间戳',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_from_to` (`appid`,`user_from`,`user_to`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='点赞表' AUTO_INCREMENT=1;

-- ============================================================
-- 21. 通知表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_notification` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `title` varchar(200) NOT NULL COMMENT '通知标题',
  `content` text NOT NULL COMMENT '通知内容',
  `user` varchar(50) NOT NULL DEFAULT '' COMMENT '目标用户(空=全部)',
  `create_time` int(11) NOT NULL COMMENT '时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知表' AUTO_INCREMENT=1;

-- ============================================================
-- 22. 统计数据表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_statistics` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `type` varchar(30) NOT NULL COMMENT '类型 startup/monthstart/daystart/monthlyreg/dayreg/sign',
  `date` varchar(20) NOT NULL COMMENT '日期 Y-m-d',
  `count` int(11) NOT NULL DEFAULT '0' COMMENT '数量',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_type_date` (`appid`,`type`,`date`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='统计数据表' AUTO_INCREMENT=1;

-- ============================================================
-- 23. 更新信息表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_update` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `edition` varchar(50) NOT NULL COMMENT '版本号',
  `link` varchar(255) NOT NULL DEFAULT '' COMMENT '下载链接',
  `content` text NOT NULL COMMENT '更新内容',
  `create_time` int(11) NOT NULL COMMENT '时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='更新信息表' AUTO_INCREMENT=1;

-- ============================================================
-- 24. 已购商品记录表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_purchase` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '购买用户',
  `shop_id` int(11) NOT NULL COMMENT '商品ID',
  `title` varchar(100) NOT NULL COMMENT '商品名称',
  `content` varchar(255) NOT NULL COMMENT '发货内容',
  `img` varchar(255) NOT NULL DEFAULT '' COMMENT '商品图片',
  `coin` int(11) NOT NULL COMMENT '花费金币',
  `link` varchar(255) NOT NULL DEFAULT '' COMMENT '下载链接',
  `create_time` datetime NOT NULL COMMENT '购买时间',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`),
  KEY `user` (`appid`,`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='已购商品记录表' AUTO_INCREMENT=1;

-- ============================================================
-- 25. 源码投稿表
-- ============================================================
CREATE TABLE IF NOT EXISTS `source_submit` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user` varchar(50) NOT NULL COMMENT '投稿用户',
  `name` varchar(100) NOT NULL COMMENT '源码名称',
  `type` varchar(50) NOT NULL DEFAULT '' COMMENT '类型',
  `layout` varchar(50) NOT NULL DEFAULT '' COMMENT '布局',
  `content` text NOT NULL COMMENT '描述',
  `img` varchar(255) NOT NULL DEFAULT '' COMMENT '图片',
  `link` varchar(255) NOT NULL DEFAULT '' COMMENT '下载链接',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0待审核 1通过 2拒绝',
  `reject_reason` varchar(255) NOT NULL DEFAULT '' COMMENT '拒绝原因',
  `official` int(1) NOT NULL DEFAULT '0' COMMENT '是否官方',
  `create_time` datetime NOT NULL COMMENT '投稿时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='源码投稿表' AUTO_INCREMENT=1;

-- ============================================================
-- 26. 精品推荐表
-- ============================================================
CREATE TABLE IF NOT EXISTS `boutique` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `img` varchar(255) NOT NULL DEFAULT '' COMMENT '图片',
  `coin` int(11) NOT NULL DEFAULT '0' COMMENT '价格(金币)',
  `sell` int(11) NOT NULL DEFAULT '0' COMMENT '销量',
  `link` varchar(255) NOT NULL DEFAULT '' COMMENT '下载链接',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='精品推荐表' AUTO_INCREMENT=1;

-- ============================================================
-- 27. 对接实例表
-- ============================================================
CREATE TABLE IF NOT EXISTS `example` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '名称',
  `type` varchar(20) NOT NULL DEFAULT '' COMMENT '类型(V3/V5)',
  `link` varchar(255) NOT NULL DEFAULT '' COMMENT '下载链接',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='对接实例表' AUTO_INCREMENT=1;

-- ============================================================
-- 28. 友情链接表
-- ============================================================
CREATE TABLE IF NOT EXISTS `friend_link` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL COMMENT '标题',
  `url` varchar(255) NOT NULL COMMENT '链接',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='友情链接表' AUTO_INCREMENT=1;

-- ============================================================
-- 29. IMEI白名单表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_imei` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `imei` varchar(50) NOT NULL COMMENT 'IMEI号',
  `create_time` int(11) NOT NULL COMMENT '添加时间戳',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_imei` (`appid`,`imei`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='IMEI白名单表' AUTO_INCREMENT=1;

-- ============================================================
-- 30. 版主表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_moderator` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '版主账号',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_user` (`appid`,`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='版主表' AUTO_INCREMENT=1;

-- ============================================================
-- 31. AI词库表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_ai_lexicon` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `question` varchar(255) NOT NULL COMMENT '问题关键词',
  `answer` text NOT NULL COMMENT '回答内容',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='AI词库表' AUTO_INCREMENT=1;

-- ============================================================
-- 32. 支付订单表
-- ============================================================
CREATE TABLE IF NOT EXISTS `pay_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_no` varchar(50) NOT NULL COMMENT '订单号',
  `user` varchar(50) NOT NULL COMMENT '用户账号',
  `appid` varchar(50) NOT NULL DEFAULT '' COMMENT 'API标识',
  `money` decimal(10,2) NOT NULL COMMENT '金额',
  `type` varchar(20) NOT NULL COMMENT '支付类型 vip/coin',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT '状态 0未支付 1已支付',
  `pay_time` datetime DEFAULT NULL COMMENT '支付时间',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `remark` varchar(255) DEFAULT NULL COMMENT '备注',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_no` (`order_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='支付订单表' AUTO_INCREMENT=1;

-- ============================================================
-- 33. 管理员操作日志
-- ============================================================
CREATE TABLE IF NOT EXISTS `admin_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `admin` varchar(50) NOT NULL COMMENT '管理员账号',
  `action` varchar(50) NOT NULL COMMENT '操作',
  `content` text COMMENT '内容',
  `ip` varchar(50) NOT NULL COMMENT 'IP地址',
  `time` datetime NOT NULL COMMENT '操作时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员日志' AUTO_INCREMENT=1;

-- ============================================================
-- 34. 系统配置
-- ============================================================
CREATE TABLE IF NOT EXISTS `system_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(50) NOT NULL COMMENT '配置键',
  `value` text COMMENT '配置值',
  `remark` varchar(255) DEFAULT NULL COMMENT '备注',
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统配置' AUTO_INCREMENT=1;

-- ============================================================
-- 35. 在线用户表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_online` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user` varchar(50) NOT NULL COMMENT '用户',
  `last_active` int(11) NOT NULL COMMENT '最后活跃时间戳',
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_user` (`appid`,`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='在线用户表' AUTO_INCREMENT=1;

-- ============================================================
-- 36. 转账记录表
-- ============================================================
CREATE TABLE IF NOT EXISTS `api_transfer_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `appid` varchar(50) NOT NULL COMMENT '所属API',
  `user_from` varchar(50) NOT NULL COMMENT '转出用户',
  `user_to` varchar(50) NOT NULL COMMENT '转入用户',
  `amount` int(11) NOT NULL COMMENT '金额',
  `fee` int(11) NOT NULL DEFAULT '0' COMMENT '手续费',
  `create_time` int(11) NOT NULL COMMENT '时间戳',
  PRIMARY KEY (`id`),
  KEY `appid` (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='转账记录表' AUTO_INCREMENT=1;

-- ============================================================
-- 插入默认配置
-- ============================================================
INSERT INTO `system_config` (`key`, `value`, `remark`) VALUES
('site_name', '后台管理', '网站名称'),
('site_url', 'http://localhost/', '网站地址'),
('reg_open', '1', '是否开放注册'),
('max_api_per_user', '10', '每个开发者最大API数量'),
('default_reg_vip', '1', '默认注册赠送VIP天数'),
('default_reg_coin', '0', '默认注册赠送金币'),
('version', '3.0.0', '系统版本'),
('edition', '3.0.0', '当前版本号'),
('update_link', '', '更新下载链接'),
('update_content', '', '更新内容'),
('random_sentences', '', '随机语句(逗号分隔)'),
('yzm_open', '1', '开发者注册验证码开关 1开 0关'),
('pay_id', '', '支付PID'),
('pay_key', '', '支付密钥'),
('pay_url', '', '支付网关');
