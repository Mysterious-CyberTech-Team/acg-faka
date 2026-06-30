/* ==========================================================================
   简墨 API 平台 - 接口测试台 (console.js)
   覆盖全部 96 个应用端接口: user/shop/km/forum/notice/online/pay/vote/statistics/file
   ========================================================================== */
(function () {
  'use strict';
  var JM = window.JM, u = JM.util;

  // 测试台状态: 当前选中的 appid, 测试用户凭据
  var st = { appid: '', user: '', pass: '', key: '' };

  // 模块定义: 每个模块含一组接口, 每个接口含 name, desc, params, exec
  var MODULES = [
    { id: 'user', name: '用户', icon: '👤', apis: [
      { n: '用户登录', ep: 'user/login', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.login(st.appid, v('user'), v('pass')); } },
      { n: '用户注册', ep: 'user/register', p: ['user*','pass*','email*','QQ*','name*','code*'], fn: function(){ return JM.Dev.User.register(collect(['appid','user','pass','email','QQ','name','code'])); } },
      { n: '用户信息', ep: 'user/info', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.info(st.appid, v('user'), v('pass')); } },
      { n: '用户详情', ep: 'user/detail', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.User.detail(st.appid, v('user'), v('pass'), v('target_user')); } },
      { n: '用户列表', ep: 'user/list', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.list(st.appid, v('user'), v('pass')); } },
      { n: '搜索用户', ep: 'user/search', p: ['user*'], fn: function(){ return JM.Dev.User.search(st.appid, v('user')); } },
      { n: '用户排行', ep: 'user/rank', p: [], fn: function(){ return JM.Dev.User.rank(st.appid); } },
      { n: '每日签到', ep: 'user/sign', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.sign(st.appid, v('user'), v('pass')); } },
      { n: '判断VIP', ep: 'user/judge_vip', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.judgeVip(st.appid, v('user'), v('pass')); } },
      { n: '修改密码', ep: 'user/modify_pass', p: ['user*','pass*','password*'], fn: function(){ return JM.Dev.User.modifyPass(st.appid, v('user'), v('pass'), v('password')); } },
      { n: '修改昵称', ep: 'user/modify_name', p: ['user*','pass*','name*'], fn: function(){ return JM.Dev.User.modifyName(st.appid, v('user'), v('pass'), v('name')); } },
      { n: '修改邮箱', ep: 'user/modify_email', p: ['user*','pass*','email*','code*'], fn: function(){ return JM.Dev.User.modifyEmail(st.appid, v('user'), v('pass'), v('email'), v('code')); } },
      { n: '修改邮箱验证码', ep: 'user/modify_email_code', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.modifyEmailCode(st.appid, v('user'), v('pass')); } },
      { n: '修改QQ', ep: 'user/modify_qq', p: ['user*','pass*','QQ*'], fn: function(){ return JM.Dev.User.modifyQq(st.appid, v('user'), v('pass'), v('QQ')); } },
      { n: '修改签名', ep: 'user/modify_autograph', p: ['user*','pass*','autograph*'], fn: function(){ return JM.Dev.User.modifyAutograph(st.appid, v('user'), v('pass'), v('autograph')); } },
      { n: '获取头像', ep: 'user/get_portrait', p: ['user*'], fn: function(){ return JM.Dev.User.getPortrait(st.appid, v('user')); } },
      { n: '找回密码', ep: 'user/retrieve', p: ['email*','code*','new_pass*'], fn: function(){ return JM.Dev.User.retrieve(st.appid, v('email'), v('code'), v('new_pass')); } },
      { n: '发送验证码', ep: 'user/send_yzm', p: ['email*'], fn: function(){ return JM.Dev.User.sendYzm(st.appid, v('email')); } },
      { n: '发送邮件', ep: 'user/send_email', p: ['user*','pass*','target_email*','title*','content*'], fn: function(){ return JM.Dev.User.sendEmail(st.appid, v('user'), v('pass'), v('target_email'), v('title'), v('content')); } },
      { n: '数据集合', ep: 'user/dataset', p: ['user*','pass*','mods*'], fn: function(){ return JM.Dev.User.dataset(st.appid, v('user'), v('pass'), v('mods')); } },
      { n: '删除用户', ep: 'user/delete', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.User.delete(st.appid, v('user'), v('pass'), v('target_user')); } },
      { n: '编辑用户', ep: 'user/edit', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.User.edit(st.appid, v('user'), v('pass'), v('target_user')); } },
      { n: '封禁用户', ep: 'user/ban', p: ['user*','pass*','target_user*','time*'], fn: function(){ return JM.Dev.User.ban(st.appid, v('user'), v('pass'), v('target_user'), v('time')); } },
      { n: '解封用户', ep: 'user/unban', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.User.unban(st.appid, v('user'), v('pass'), v('target_user')); } },
      { n: '批量删除', ep: 'user/batch_delete', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.batchDelete(st.appid, v('user'), v('pass')); } },
      { n: '设置金币', ep: 'user/set_coin', p: ['user*','pass*','target_user*','type*','value*'], fn: function(){ return JM.Dev.User.setCoin(st.appid, v('user'), v('pass'), v('target_user'), v('type'), v('value')); } },
      { n: '直接设金币', ep: 'user/set_coin_direct', p: ['user*','pass*','target_user*','coin*'], fn: function(){ return JM.Dev.User.setCoinDirect(st.appid, v('user'), v('pass'), v('target_user'), v('coin')); } },
      { n: '消费金币', ep: 'user/coin_spend', p: ['user*','pass*','num*'], fn: function(){ return JM.Dev.User.coinSpend(st.appid, v('user'), v('pass'), v('num')); } },
      { n: '转账', ep: 'user/coin_transfer', p: ['user*','pass*','user2*','num*'], fn: function(){ return JM.Dev.User.coinTransfer(st.appid, v('user'), v('pass'), v('user2'), v('num')); } },
      { n: '设置VIP', ep: 'user/set_vip', p: ['user*','pass*','target_user*','time*'], fn: function(){ return JM.Dev.User.setVip(st.appid, v('user'), v('pass'), v('target_user'), v('time')); } },
      { n: '增加VIP', ep: 'user/add_vip', p: ['user*','pass*','target_user*','type*','value*','pay*'], fn: function(){ return JM.Dev.User.addVip(st.appid, v('user'), v('pass'), v('target_user'), v('type'), v('value'), v('pay')); } },
      { n: '设置QQ', ep: 'user/set_qq', p: ['user*','pass*','target_user*','QQ*'], fn: function(){ return JM.Dev.User.setQq(st.appid, v('user'), v('pass'), v('target_user'), v('QQ')); } },
      { n: '设置头衔', ep: 'user/set_title', p: ['user*','pass*','title_name*','title_price*'], fn: function(){ return JM.Dev.User.setTitle(st.appid, v('user'), v('pass'), v('title_name'), v('title_price')); } },
      { n: '赠送头衔', ep: 'user/give_title', p: ['user*','pass*','target_user*','title_name*','title_price*','give*'], fn: function(){ return JM.Dev.User.giveTitle(st.appid, v('user'), v('pass'), v('target_user'), v('title_name'), v('title_price'), v('give')); } },
      { n: '移除头衔', ep: 'user/remove_title', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.removeTitle(st.appid, v('user'), v('pass')); } },
      { n: '删除头衔', ep: 'user/delete_title', p: ['user*','pass*','id*','shopname*','price*'], fn: function(){ return JM.Dev.User.deleteTitle(st.appid, v('user'), v('pass'), v('id'), v('shopname'), v('price')); } },
      { n: '点赞', ep: 'user/praise', p: ['user*','pass*','user_to*'], fn: function(){ return JM.Dev.User.praise(st.appid, v('user'), v('pass'), v('user_to')); } },
      { n: '点赞列表', ep: 'user/praise_list', p: ['user*','pass*'], fn: function(){ return JM.Dev.User.praiseList(st.appid, v('user'), v('pass')); } }
    ]},
    { id: 'shop', name: '商城', icon: '🛒', apis: [
      { n: '商品列表', ep: 'shop/list', p: ['user*'], fn: function(){ return JM.Dev.Shop.list(st.appid, v('user')); } },
      { n: '商品详情', ep: 'shop/details', p: ['id*'], fn: function(){ return JM.Dev.Shop.details(st.appid, v('id')); } },
      { n: '搜索商品', ep: 'shop/search', p: ['search*'], fn: function(){ return JM.Dev.Shop.search(st.appid, v('search')); } },
      { n: '购买商品', ep: 'shop/buy', p: ['user*','pass*','id*'], fn: function(){ return JM.Dev.Shop.buy(st.appid, v('user'), v('pass'), v('id')); } },
      { n: '创建商品', ep: 'shop/create', p: ['user*','pass*','key*','name*','coin*','stock*','type*','fracture','introduce','tips'], fn: function(){ return JM.Dev.Shop.create(collect(['appid','user','pass','key','name','coin','stock','type','fracture','introduce','tips'])); } },
      { n: '修改商品', ep: 'shop/modify', p: ['user*','pass*','key*','id*','name*','coin*','stock*','fracture','introduce'], fn: function(){ return JM.Dev.Shop.modify(collect(['appid','user','pass','key','id','name','coin','stock','fracture','introduce'])); } },
      { n: '删除商品', ep: 'shop/delete', p: ['user*','pass*','id*','key*'], fn: function(){ return JM.Dev.Shop.delete(st.appid, v('user'), v('pass'), v('id'), v('key')); } },
      { n: '批量删除', ep: 'shop/batch_delete', p: ['user*','pass*','key*'], fn: function(){ return JM.Dev.Shop.batchDelete(st.appid, v('user'), v('pass'), v('key')); } },
      { n: '添加自定义', ep: 'shop/add_custom', p: ['user*','pass*','shopname*','price*'], fn: function(){ return JM.Dev.Shop.addCustom(st.appid, v('user'), v('pass'), v('shopname'), v('price')); } }
    ]},
    { id: 'km', name: '卡密', icon: '🔑', apis: [
      { n: '卡密列表', ep: 'km/list', p: ['user*','pass*'], fn: function(){ return JM.Dev.Km.list(st.appid, v('user'), v('pass')); } },
      { n: '生成卡密', ep: 'km/create', p: ['user*','pass*','key*','number*','type*','value*'], fn: function(){ return JM.Dev.Km.create(st.appid, v('user'), v('pass'), v('key'), v('number'), v('type'), v('value')); } },
      { n: '使用卡密', ep: 'km/use', p: ['user*','pass*','dense*'], fn: function(){ return JM.Dev.Km.use(st.appid, v('user'), v('pass'), v('dense')); } },
      { n: '删除卡密', ep: 'km/delete', p: ['user*','pass*','id*','dense*','key*'], fn: function(){ return JM.Dev.Km.delete(st.appid, v('user'), v('pass'), v('id'), v('dense'), v('key')); } },
      { n: '批量删除', ep: 'km/batch_delete', p: ['user*','pass*','key*'], fn: function(){ return JM.Dev.Km.batchDelete(st.appid, v('user'), v('pass'), v('key')); } },
      { n: '判断卡密', ep: 'km/judge', p: ['type*','user*'], fn: function(){ return JM.Dev.Km.judge(st.appid, v('type'), v('user')); } },
      { n: '查询单个', ep: 'km/query_one', p: ['key*','type*','user*'], fn: function(){ return JM.Dev.Km.queryOne(st.appid, v('key'), v('type'), v('user')); } },
      { n: '数据库列表', ep: 'km/db_list', p: ['user*','pass*'], fn: function(){ return JM.Dev.Km.dbList(v('user'), v('pass')); } },
      { n: '删除已用', ep: 'km/db_delete_used', p: ['km*','user*','pass*'], fn: function(){ return JM.Dev.Km.dbDeleteUsed(v('km'), v('user'), v('pass')); } }
    ]},
    { id: 'forum', name: '论坛', icon: '📋', apis: [
      { n: '帖子列表', ep: 'forum/list', p: [], fn: function(){ return JM.Dev.Forum.list(st.appid); } },
      { n: '帖子详情', ep: 'forum/detail', p: ['id*'], fn: function(){ return JM.Dev.Forum.detail(st.appid, v('id')); } },
      { n: '发帖', ep: 'forum/create', p: ['user*','pass*','title*','content*'], fn: function(){ return JM.Dev.Forum.create(st.appid, v('user'), v('pass'), v('title'), v('content')); } },
      { n: '评论', ep: 'forum/comment', p: ['user*','pass*','forum_id*','content*'], fn: function(){ return JM.Dev.Forum.comment(st.appid, v('user'), v('pass'), v('forum_id'), v('content')); } },
      { n: '删帖', ep: 'forum/delete', p: ['user*','pass*','id*'], fn: function(){ return JM.Dev.Forum.delete(st.appid, v('user'), v('pass'), v('id')); } },
      { n: '清空评论', ep: 'forum/clear_comment', p: ['user*','pass*','id*'], fn: function(){ return JM.Dev.Forum.clearComment(st.appid, v('user'), v('pass'), v('id')); } },
      { n: '版主列表', ep: 'forum/moderator_list', p: [], fn: function(){ return JM.Dev.Forum.moderatorList(st.appid); } },
      { n: '添加版主', ep: 'forum/moderator_add', p: ['user*','pass*','moderator_user*'], fn: function(){ return JM.Dev.Forum.moderatorAdd(st.appid, v('user'), v('pass'), v('moderator_user')); } }
    ]},
    { id: 'notice', name: '公告', icon: '📢', apis: [
      { n: '通知列表', ep: 'notice/list', p: ['user'], fn: function(){ return JM.Dev.Notice.list(st.appid, v('user')); } },
      { n: '获取通知', ep: 'notice/get', p: ['user'], fn: function(){ return JM.Dev.Notice.get(st.appid, v('user')); } },
      { n: '发布公告', ep: 'notice/release', p: ['user*','pass*','content*'], fn: function(){ return JM.Dev.Notice.release(st.appid, v('user'), v('pass'), v('content')); } },
      { n: '发送私信', ep: 'notice/send', p: ['user*','pass*','target_user*','title*','content*'], fn: function(){ return JM.Dev.Notice.send(st.appid, v('user'), v('pass'), v('target_user'), v('title'), v('content')); } },
      { n: '删除通知', ep: 'notice/delete', p: ['user*','pass*'], fn: function(){ return JM.Dev.Notice.delete(st.appid, v('user'), v('pass')); } },
      { n: '清空私信', ep: 'notice/clear_private_msg', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.Notice.clearPrivateMsg(st.appid, v('user'), v('pass'), v('target_user')); } },
      { n: '获取更新', ep: 'notice/update_get', p: ['user'], fn: function(){ return JM.Dev.Notice.updateGet(st.appid, v('user')); } },
      { n: '发布更新', ep: 'notice/update_release', p: ['user*','pass*','edition*','link*','content*'], fn: function(){ return JM.Dev.Notice.updateRelease(st.appid, v('user'), v('pass'), v('edition'), v('link'), v('content')); } }
    ]},
    { id: 'online', name: '客服', icon: '🎧', apis: [
      { n: '消息列表', ep: 'online/get_messages', p: ['user*','pass*'], fn: function(){ return JM.Dev.Online.getMessages(st.appid, v('user'), v('pass')); } },
      { n: '发送消息', ep: 'online/send', p: ['user*','pass*','content*'], fn: function(){ return JM.Dev.Online.send(st.appid, v('user'), v('pass'), v('content')); } },
      { n: '管理员回复', ep: 'online/admin_reply', p: ['user*','pass*','target_user*','content*'], fn: function(){ return JM.Dev.Online.adminReply(st.appid, v('user'), v('pass'), v('target_user'), v('content')); } },
      { n: '用户列表', ep: 'online/user_list', p: ['user*','pass*'], fn: function(){ return JM.Dev.Online.userList(st.appid, v('user'), v('pass')); } },
      { n: '清空记录', ep: 'online/clear', p: ['user*','pass*','target_user*'], fn: function(){ return JM.Dev.Online.clear(st.appid, v('user'), v('pass'), v('target_user')); } }
    ]},
    { id: 'pay', name: '支付', icon: '💳', apis: [
      { n: '创建订单', ep: 'pay/create_order', p: ['user*','pass*','type*','money*','remark'], fn: function(){ return JM.Dev.Pay.createOrder(st.appid, v('user'), v('pass'), v('type'), v('money'), v('remark')); } },
      { n: '查询订单', ep: 'pay/get_order', p: ['user*','pass*','order_no*'], fn: function(){ return JM.Dev.Pay.getOrder(v('user'), v('pass'), v('order_no')); } },
      { n: '支付配置', ep: 'pay/epay_config', p: ['user*','pass*'], fn: function(){ return JM.Dev.Pay.epayConfig(v('user'), v('pass')); } },
      { n: '金币充值页', ep: 'pay/coin_page', p: ['user*','pass*'], fn: function(){ return JM.Dev.Pay.coinPage(st.appid, v('user'), v('pass')); } },
      { n: 'VIP购买页', ep: 'pay/vip_page', p: ['user*','pass*'], fn: function(){ return JM.Dev.Pay.vipPage(st.appid, v('user'), v('pass')); } },
      { n: '异步通知(回调)', ep: 'pay/notify_url', p: [], note: '服务器回调端点，由支付平台自动调用，无需手动测试', fn: function(){ return Promise.reject({msg:'此为服务器回调端点'}); } },
      { n: '同步跳转(回调)', ep: 'pay/return_url', p: [], note: '支付完成后浏览器跳转端点，由支付平台自动调用', fn: function(){ return Promise.reject({msg:'此为支付回跳端点'}); } }
    ]},
    { id: 'vote', name: '投票', icon: '🗳️', apis: [
      { n: '投票列表', ep: 'vote/list', p: [], fn: function(){ return JM.Dev.Vote.list(st.appid); } },
      { n: '投票详情', ep: 'vote/detail', p: ['id*'], fn: function(){ return JM.Dev.Vote.detail(st.appid, v('id')); } },
      { n: '创建投票', ep: 'vote/create', p: ['user*','pass*','votetitle*','option1*','option2*','option3','option4','option5'], fn: function(){ return JM.Dev.Vote.create(st.appid, v('user'), v('pass'), v('votetitle'), collect(['option1','option2','option3','option4','option5'])); } },
      { n: '参与投票', ep: 'vote/do', p: ['user*','pass*','id*','option*'], fn: function(){ return JM.Dev.Vote.do(st.appid, v('user'), v('pass'), v('id'), v('option')); } }
    ]},
    { id: 'statistics', name: '统计', icon: '📊', apis: [
      { n: '获取统计', ep: 'statistics/get', p: ['user'], fn: function(){ return JM.Dev.Statistics.get(st.appid, v('user')); } },
      { n: '统计详情', ep: 'statistics/details', p: ['type*'], fn: function(){ return JM.Dev.Statistics.details(st.appid, v('type')); } },
      { n: '在线统计', ep: 'statistics/online', p: [], fn: function(){ return JM.Dev.Statistics.online(st.appid); } },
      { n: '添加启动', ep: 'statistics/add', p: ['user'], fn: function(){ return JM.Dev.Statistics.add(st.appid, v('user')); } }
    ]},
    { id: 'file', name: '文件', icon: '📁', apis: [
      { n: '文件列表', ep: 'file_list', p: [], fn: function(){ return JM.Dev.File.list(st.appid); } },
      { n: '上传文件', ep: 'file_upload', p: ['user*','pass*','file*'], file: true, fn: function(){ var fd = new FormData(); fd.append('file', document.getElementById('param_file').files[0]); return JM.Dev.File.upload(st.appid, v('user'), v('pass'), fd); } },
      { n: '删除文件', ep: 'file_delete', p: ['user*','pass*','file*'], fn: function(){ return JM.Dev.File.del(st.appid, v('user'), v('pass'), v('file')); } }
    ]}
  ];

  // 获取表单参数值
  function v(name) { var el = document.getElementById('param_' + name); return el ? el.value.trim() : ''; }
  function collect(names) { var o = { appid: st.appid }; names.forEach(function(n){ var val = v(n); if (val !== '' || n.indexOf('*') === -1) { o[n.replace('*','')] = val; } }); return o; }

  // 暴露给 dev.js
  window.renderConsole = function () {
    var main = document.getElementById('appMain');
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      st.appid = window.__appid || list[0].appid;
      // 获取 secret_key
      JM.Dev.getConfig(st.appid).then(function (cfg) { st.key = cfg.data.secret_key || ''; });

      main.innerHTML =
        '<div class="page-head"><div><h1>接口测试台</h1><div class="sub">覆盖全部 96 个应用端接口 · 选择应用与测试用户后即可调用</div></div></div>' +
        '<div class="card mb-2" style="padding:16px"><div class="form-row">' +
          '<div class="form-group" style="margin:0"><label class="form-label">选择应用</label><select class="form-control" id="consoleApp">' + list.map(function(a){ return '<option value="'+u.escAttr(a.appid)+'"'+(a.appid===st.appid?' selected':'')+'>'+u.esc(a.name)+' ('+u.esc(a.appid)+')</option>'; }).join('') + '</select></div>' +
          '<div class="form-group" style="margin:0"><label class="form-label">测试用户</label><input class="form-control" id="consoleUser" placeholder="应用端用户账号" value="' + u.escAttr(st.user) + '"></div>' +
          '<div class="form-group" style="margin:0"><label class="form-label">用户密码</label><input class="form-control" type="password" id="consolePass" placeholder="应用端用户密码" value="' + u.escAttr(st.pass) + '"></div>' +
        '</div></div>' +
        '<div class="tab-bar" id="modTabs">' + MODULES.map(function(m, i){ return '<button data-mod="'+m.id+'"'+(i===0?' class="active"':'')+'>'+m.icon+' '+m.name+' ('+m.apis.length+')</button>'; }).join('') + '</div>' +
        '<div id="modBody"></div><div id="resultPanel" class="hidden"></div>';

      document.getElementById('consoleApp').onchange = function () {
        st.appid = this.value; window.__appid = this.value;
        JM.Dev.getConfig(st.appid).then(function (cfg) { st.key = cfg.data.secret_key || ''; });
        renderModule(currentMod);
      };
      ['consoleUser','consolePass'].forEach(function(id){ document.getElementById(id).oninput = function(){ st.user = document.getElementById('consoleUser').value; st.pass = document.getElementById('consolePass').value; }; });
      st.user = document.getElementById('consoleUser').value;
      st.pass = document.getElementById('consolePass').value;

      document.querySelectorAll('#modTabs button').forEach(function(b){ b.onclick = function(){ document.querySelectorAll('#modTabs button').forEach(function(x){x.classList.remove('active');}); b.classList.add('active'); renderModule(b.getAttribute('data-mod')); }; });
      renderModule(MODULES[0].id);
    });
  };

  var currentMod = null;
  function renderModule(modId) {
    currentMod = modId;
    var mod = MODULES.filter(function(m){ return m.id === modId; })[0];
    if (!mod) return;
    var body = document.getElementById('modBody');
    body.innerHTML = '<div class="feature-grid">' + mod.apis.map(function(api, i){
      var fields = api.p.map(function(pname){
        var required = pname.indexOf('*') > -1;
        var name = pname.replace('*','');
        if (api.file && name === 'file') return '<div class="form-group" style="margin:0"><label class="form-label">'+name+(required?' <span class="req">*</span>':'')+'</label><input class="form-control" type="file" id="param_file"></div>';
        return '<div class="form-group" style="margin:0"><label class="form-label">'+name+(required?' <span class="req">*</span>':'')+'</label><input class="form-control" id="param_'+name+'" placeholder="'+name+'"></div>';
      }).join('');
      return '<div class="card card-hover" style="padding:16px">' +
        '<div class="flex items-center justify-between mb-1"><strong>' + api.n + '</strong><span class="badge badge-gray mono">'+api.ep+'</span></div>' +
        (api.note ? '<div class="alert alert-warn" style="padding:8px 12px;margin:8px 0;font-size:.8rem">'+u.esc(api.note)+'</div>' : '') +
        (fields ? '<div class="gap-1 flex-wrap mb-1">' + fields + '</div>' : '<p class="text-muted text-sm mb-1">无需参数</p>') +
        '<button class="btn btn-primary btn-sm" data-idx="'+i+'">调用</button></div>';
    }).join('') + '</div>';
    body.querySelectorAll('[data-idx]').forEach(function(b){ b.onclick = function(){ execApi(mod, parseInt(b.getAttribute('data-idx'),10)); }; });
  }

  function execApi(mod, idx) {
    var api = mod.apis[idx];
    var panel = document.getElementById('resultPanel');
    panel.classList.remove('hidden');
    panel.innerHTML = '<div class="card"><div class="card-header"><h3>调用结果 · ' + api.n + '</h3></div><div class="spinner"></div></div>';
    var t0 = Date.now();
    api.fn().then(function(res){
      var ms = Date.now() - t0;
      panel.innerHTML = '<div class="card"><div class="card-header"><h3>调用结果 · ' + api.n + '</h3><span class="badge badge-green">'+ms+'ms</span></div>' +
        '<div class="code-block" style="max-height:400px;overflow:auto">'+u.esc(JSON.stringify(res, null, 2))+'</div></div>';
    }).catch(function(err){
      var ms = Date.now() - t0;
      panel.innerHTML = '<div class="card"><div class="card-header"><h3>调用结果 · ' + api.n + '</h3><span class="badge badge-danger">'+ms+'ms</span></div>' +
        '<div class="alert alert-danger">'+u.esc(err && err.msg ? err.msg : '请求失败')+'</div>' +
        (err ? '<div class="code-block" style="max-height:300px;overflow:auto">'+u.esc(JSON.stringify(err, null, 2))+'</div>' : '') + '</div>';
    });
  }
})();
