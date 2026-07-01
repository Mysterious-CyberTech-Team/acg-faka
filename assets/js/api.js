/* ==========================================================================
   简墨 API 平台 - 共享 API 客户端 & UI 工具
   所有接口均接收 user/pass (管理员或开发者凭据) + 业务参数,
   统一返回 { code, msg, data }, code===200 为成功。
   ========================================================================== */

(function (global) {
  'use strict';

  var CFG = global.JM_CONFIG;
  var BASE = CFG.API_BASE;

  /* -------------------- 会话管理 -------------------- */
  var Session = {
    get: function (key) {
      try { return JSON.parse(localStorage.getItem(key)) || null; }
      catch (e) { return null; }
    },
    set: function (key, val) { localStorage.setItem(key, JSON.stringify(val)); },
    clear: function (key) { localStorage.removeItem(key); }
  };

  /* -------------------- 请求核心 -------------------- */
  function buildQuery(params) {
    if (!params) return '';
    var parts = [];
    Object.keys(params).forEach(function (k) {
      if (params[k] !== undefined && params[k] !== null && params[k] !== '') {
        parts.push(encodeURIComponent(k) + '=' + encodeURIComponent(params[k]));
      }
    });
    return parts.length ? ('?' + parts.join('&')) : '';
  }

  // 通用请求: endpoint 相对路径如 'dev/login.php'
  function request(endpoint, params, opts) {
    opts = opts || {};
    var url = BASE + endpoint;
    var method = (opts.method || 'POST').toUpperCase();
    var withCreds = opts.credentials !== false; // 默认带 user/pass

    // 自动注入会话凭据 (兼容 FormData 上传)
    var storeKey = opts.role === 'admin' ? CFG.STORAGE_KEY_ADMIN : CFG.STORAGE_KEY_DEV;
    var sess = Session.get(storeKey);
    var data;
    if (params instanceof FormData) {
      data = params;
      if (withCreds && sess && sess.user) {
        if (!data.has('user')) data.append('user', sess.user);
        if (!data.has('pass')) data.append('pass', sess.pass);
      }
    } else {
      data = Object.assign({}, params || {});
      if (withCreds && sess && sess.user) {
        if (data.user === undefined) data.user = sess.user;
        if (data.pass === undefined) data.pass = sess.pass;
      }
    }

    return new Promise(function (resolve, reject) {
      var xhr = new XMLHttpRequest();
      if (method === 'GET') {
        xhr.open('GET', url + buildQuery(data), true);
        xhr.send();
      } else {
        xhr.open('POST', url, true);
        var fd = null;
        if (data instanceof FormData) { fd = data; }
        else {
          fd = new FormData();
          Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
        }
        xhr.send(fd);
      }
      xhr.timeout = CFG.TIMEOUT;
      xhr.onload = function () {
        try {
          var res = JSON.parse(xhr.responseText);
          resolve(res);
        } catch (e) {
          reject({ code: 0, msg: '返回数据解析失败', raw: xhr.responseText });
        }
      };
      xhr.onerror = function () { reject({ code: 0, msg: '网络连接失败，请检查接口地址或跨域配置' }); };
      xhr.ontimeout = function () { reject({ code: 0, msg: '请求超时' }); };
    });
  }

  // 封装: 失败自动 toast, 成功返回 data
  function call(endpoint, params, opts) {
    return request(endpoint, params, opts).then(function (res) {
      if (res && res.code === 200) return res;
      // 未登录 / 鉴权失败
      if (res && (res.code === 401)) {
        var key = (opts && opts.role === 'admin') ? CFG.STORAGE_KEY_ADMIN : CFG.STORAGE_KEY_DEV;
        Session.clear(key);
      }
      if (!(opts && opts.silent)) Toast.error(res && res.msg ? res.msg : '请求失败');
      return Promise.reject(res);
    });
  }

  /* ==================== 开发者接口 (dev/) ==================== */
  var Dev = {
    sendYzm: function (email, type) { return call('dev/send_yzm.php', { email: email, type: type || 'reg' }, { credentials: false, silent: true }); },
    register: function (p) { return call('dev/register.php', p, { credentials: false }); },
    regConfig: function () { return call('dev/reg_config.php', null, { credentials: false, silent: true }); },
    login: function (user, pass) { return call('dev/login.php', { user: user, pass: pass }, { credentials: false }); },
    retrieve: function (p) { return call('dev/retrieve.php', p, { credentials: false }); },
    personal: function () { return call('dev/personal.php'); },
    modifyPass: function (oldpass, newpass) { return call('dev/modify_pass.php', { oldpass: oldpass, newpass: newpass }); },
    modifyEmail: function (p) { return call('dev/modify_email.php', p); },
    modifyEmailCode: function (email) { return call('dev/modify_email_code.php', { email: email }); },
    modifyQq: function (QQ) { return call('dev/modify_qq.php', { QQ: QQ }); },
    apiList: function () { return call('dev/api_list.php'); },
    createApi: function (name) { return call('dev/create_api.php', { name: name }); },
    apiDelete: function (appid) { return call('dev/api_delete.php', { appid: appid }); },
    apiStats: function (appid) { return call('dev/api_stats.php', { appid: appid }); },
    getConfig: function (appid) { return call('api_get_config.php', { appid: appid }); },
    boutiqueList: function () { return call('dev/boutique_list.php'); },
    boutiqueDetails: function (id) { return call('dev/boutique_details.php', { id: id }); },
    sourceList: function () { return call('dev/source_list.php'); },
    sourceUpload: function (fd) { return call('dev/source_upload.php', fd); },
    searchShop: function (appid, search) { return call('dev/search_shop.php', { appid: appid, search: search }); },
    shopHistory: function (appid) { return call('dev/shop_history.php', { appid: appid }); },
    exampleList: function (appid) { return call('dev/example_list.php', { appid: appid }); }
  };

  // 各功能开关 (api_set_*.php), switch=0/1, content=提示语
  var SET_MAP = {
    login: 'api_set_login', reg: 'api_set_register', yzm: 'api_set_yzm', sign: 'api_set_sign',
    shop: 'api_set_shop', file: 'api_set_file', feedback: 'api_set_feedback',
    chat: 'api_set_chat', forum: 'api_set_forum', vote: 'api_set_vote',
    blindbox: 'api_set_blindbox', online: 'api_set_online', maintain: 'api_set_maintain'
  };
  Dev.setSwitch = function (key, appid, sw, content) {
    var ep = SET_MAP[key];
    if (!ep) return Promise.reject({ msg: '未知开关' });
    return call(ep + '.php', { appid: appid, switch: sw, content: content || '' });
  };
  Dev.setRegCoin = function (appid, coin) { return call('api_set_reg_coin.php', { appid: appid, reg_gift_coin: coin }); };
  Dev.setRegVip = function (appid, vip) { return call('api_set_reg_vip.php', { appid: appid, reg_gift_vip: vip }); };
  Dev.setSignCoin = function (appid, coin) { return call('api_set_sign.php', { appid: appid, sign_coin: coin, switch: 1 }); };
  Dev.setAppname = function (appid, app_name) { return call('api_set_appname.php', { appid: appid, app_name: app_name }); };
  Dev.setTitle = function (appid, app_title) { return call('api_set_title.php', { appid: appid, app_title: app_title }); };
  Dev.setEmail = function (appid, p) { return call('api_set_email.php', Object.assign({ appid: appid }, p)); };
  Dev.setTransferFee = function (appid, fee) { return call('api_set_transfer_fee.php', { appid: appid, transfer_fee: fee }); };
  Dev.getEmail = function (appid) { return call('api_get_email.php', { appid: appid }); };
  Dev.setName = function (appid, name) { return call('api_set_name.php', { appid: appid, name: name }); };

  /* ==================== 应用内容管理 (doc/feedback/chat/blindbox/imei) ==================== */
  // 文档管理 (doc/) - 删除/批量删除需 secret_key
  Dev.Doc = {
    list: function (appid) { return call('doc/list.php', { appid: appid }); },
    create: function (appid, title, content) { return call('doc/create.php', { appid: appid, title: title, content: content }); },
    modify: function (appid, id, title, content) { return call('doc/modify.php', { appid: appid, id: id, title: title, content: content }); },
    query: function (appid, id) { return call('doc/query.php', { appid: appid, id: id }); },
    del: function (appid, id, key) { return call('doc/delete.php', { appid: appid, id: id, key: key }); },
    batchDel: function (appid, key) { return call('doc/batch_delete.php', { appid: appid, key: key }); }
  };
  // 反馈管理 (feedback/) - 删除/批量删除需 secret_key; send 为应用用户提交
  Dev.Feedback = {
    list: function (appid) { return call('feedback/list.php', { appid: appid }); },
    reply: function (appid, id, reply) { return call('feedback/reply.php', { appid: appid, id: id, reply: reply }); },
    del: function (appid, id, key) { return call('feedback/delete.php', { appid: appid, id: id, key: key }); },
    batchDel: function (appid, key) { return call('feedback/batch_delete.php', { appid: appid, key: key }); },
    send: function (appid, user, pass, content) { return call('feedback/send.php', { appid: appid, user: user, pass: pass, content: content }, { credentials: false }); }
  };
  // 聊天管理 (chat/) - lexicon/delete 需开发者鉴权; get_list 公开; send/ai 面向应用用户
  Dev.Chat = {
    getList: function (appid) { return call('chat/get_list.php', { appid: appid }, { credentials: false }); },
    getPrivate: function (appid, user, user2) { return call('chat/get_private.php', { appid: appid, user: user, user2: user2 }, { credentials: false }); },
    send: function (appid, user, pass, content, mods) { return call('chat/send.php', { appid: appid, user: user, pass: pass, content: content, mods: mods || '' }, { credentials: false }); },
    del: function (appid, id) { return call('chat/delete.php', { appid: appid, id: id }); },
    lexiconList: function (appid) { return call('chat/lexicon_list.php', { appid: appid }); },
    lexiconAdd: function (appid, question, answer) { return call('chat/lexicon_add.php', { appid: appid, question: question, answer: answer }); },
    lexiconDel: function (appid, question, answer) { return call('chat/lexicon_delete.php', { appid: appid, question: question, answer: answer }); },
    aiReply: function (appid, user, pass, problem) { return call('chat/ai_reply.php', { appid: appid, user: user, pass: pass, problem: problem }, { credentials: false }); },
    aiClear: function (appid, user, pass) { return call('chat/ai_clear.php', { appid: appid, user: user, pass: pass }, { credentials: false }); }
  };
  // 盲盒 (blindbox/) - 面向应用用户; upload 为公共图片上传
  Dev.Blindbox = {
    get: function (appid, user, pass, sex) { return call('blindbox/get.php', { appid: appid, user: user, pass: pass, sex: sex || 0 }, { credentials: false }); },
    add: function (appid, user, pass, p) { return call('blindbox/add.php', Object.assign({ appid: appid, user: user, pass: pass }, p), { credentials: false }); },
    upload: function (fd) { return call('blindbox/upload.php', fd, { credentials: false }); }
  };
  // IMEI 管理 (admin/imei_*) - 实际为开发者鉴权 + appid 归属校验
  Dev.Imei = {
    list: function (appid) { return call('admin/imei_list.php', { appid: appid }); },
    add: function (appid, imei) { return call('admin/imei_add.php', { appid: appid, imei: imei }); },
    clear: function (appid) { return call('admin/imei_clear.php', { appid: appid }); }
  };

  /* ==================== 管理员接口 (admin/) ==================== */
  var Admin = {
    login: function (user, pass) { return call('admin/login.php', { user: user, pass: pass }, { credentials: false, role: 'admin' }); },
    modifyPass: function (user, pass, newpass) { return call('admin/modify_pass.php', { user: user, pass: pass, newpass: newpass }, { credentials: false, role: 'admin', silent: true }); },
    getStats: function () { return call('admin/get_stats.php', null, { role: 'admin' }); },
    onlineCount: function () { return call('admin/online_count.php', null, { role: 'admin' }); },
    devList: function () { return call('admin/dev_list.php', null, { role: 'admin' }); },
    devBan: function (target_user, mods, time) { return call('admin/dev_ban.php', { target_user: target_user, mods: mods, time: time || 0 }, { role: 'admin' }); },
    devVip: function (target_user, vip) { return call('admin/dev_vip.php', { target_user: target_user, vip: vip }, { role: 'admin' }); },
    devDelete: function (target_user) { return call('admin/dev_delete.php', { target_user: target_user }, { role: 'admin' }); },
    devEdit: function (p) { return call('admin/dev_edit.php', p, { role: 'admin' }); },
    devApiCount: function (target_user, api) { return call('admin/dev_api_count.php', { target_user: target_user, api: api }, { role: 'admin' }); },
    getConfig: function (key) { return call('admin/get_config.php', { key: key || '' }, { role: 'admin' }); },
    setConfig: function (key, value) { return call('admin/set_config.php', { key: key, value: value }, { role: 'admin' }); },
    getLog: function (page, limit) { return call('admin/get_log.php', { page: page || 1, limit: limit || 20 }, { role: 'admin' }); },
    clearLog: function () { return call('admin/clear_log.php', null, { role: 'admin' }); },
    boutiqueList: function () { return call('admin/boutique_list.php', null, { role: 'admin' }); },
    boutiqueUpload: function (fd) { return call('admin/boutique_upload.php', fd, { role: 'admin' }); },
    boutiqueDelete: function (id) { return call('admin/boutique_delete.php', { id: id }, { role: 'admin' }); },
    exampleList: function () { return call('admin/example_list.php', null, { role: 'admin' }); },
    exampleUpload: function (fd) { return call('admin/example_upload.php', fd, { role: 'admin' }); },
    exampleDelete: function (id) { return call('admin/example_delete.php', { id: id }, { role: 'admin' }); },
    sourceList: function () { return call('admin/source_list.php', null, { role: 'admin' }); },
    sourceAdopt: function (id, nr) { return call('admin/source_adopt.php', { id: id, nr: nr || 0 }, { role: 'admin' }); },
    sourceReject: function (id, nr) { return call('admin/source_reject.php', { id: id, nr: nr || '' }, { role: 'admin' }); },
    sourceDelete: function (id) { return call('admin/source_delete.php', { id: id }, { role: 'admin' }); },
    friendLinkList: function () { return call('admin/friend_link_list.php', null, { role: 'admin' }); },
    friendLinkAdd: function (p) { return call('admin/friend_link_add.php', p, { role: 'admin' }); },
    friendLinkDelete: function (id) { return call('admin/friend_link_delete.php', { id: id }, { role: 'admin' }); },
    payOrderList: function () { return call('admin/pay_order_list.php', null, { role: 'admin' }); },
    payOrderDelete: function (id) { return call('admin/pay_order_delete.php', { id: id }, { role: 'admin' }); },
    imeiList: function () { return call('admin/imei_list.php', null, { role: 'admin' }); },
    imeiAdd: function (imei) { return call('admin/imei_add.php', { imei: imei }, { role: 'admin' }); },
    imeiClear: function () { return call('admin/imei_clear.php', null, { role: 'admin' }); },
    getUpdate: function () { return call('admin/get_update.php', null, { role: 'admin' }); },
    setUpdate: function (p) { return call('admin/set_update.php', p, { role: 'admin' }); }
  };

  /* ==================== 应用端接口 (面向 App 终端用户) ==================== */
  // 这些接口用 appid + 应用用户 user/pass 鉴权, 不使用开发者凭据

  // 用户接口 user/ (39)
  Dev.User = {
    login: function (appid, user, pass) { return call('user/login.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    register: function (p) { return call('user/register.php', p, { credentials: false }); },
    info: function (appid, user, pass) { return call('user/info.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    detail: function (appid, user, pass, target_user) { return call('user/detail.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); },
    list: function (appid, user, pass) { return call('user/list.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    search: function (appid, user) { return call('user/search.php', { appid: appid, user: user }, { credentials: false }); },
    rank: function (appid) { return call('user/rank.php', { appid: appid }, { credentials: false }); },
    sign: function (appid, user, pass) { return call('user/sign.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    judgeVip: function (appid, user, pass) { return call('user/judge_vip.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    modifyPass: function (appid, user, pass, password) { return call('user/modify_pass.php', { appid: appid, user: user, pass: pass, password: password }, { credentials: false }); },
    modifyName: function (appid, user, pass, name) { return call('user/modify_name.php', { appid: appid, user: user, pass: pass, name: name }, { credentials: false }); },
    modifyEmail: function (appid, user, pass, email, code) { return call('user/modify_email.php', { appid: appid, user: user, pass: pass, email: email, code: code }, { credentials: false }); },
    modifyEmailCode: function (appid, user, pass) { return call('user/modify_email_code.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    modifyQq: function (appid, user, pass, QQ) { return call('user/modify_qq.php', { appid: appid, user: user, pass: pass, QQ: QQ }, { credentials: false }); },
    modifyAutograph: function (appid, user, pass, autograph) { return call('user/modify_autograph.php', { appid: appid, user: user, pass: pass, autograph: autograph }, { credentials: false }); },
    modifyPortrait: function (appid, user, pass, fd) { return call('user/modify_portrait.php', Object.assign(fd ? {} : { appid: appid, user: user, pass: pass }, fd || {}), { credentials: false }); },
    getPortrait: function (appid, user) { return call('user/get_portrait.php', { appid: appid, user: user }, { credentials: false }); },
    retrieve: function (appid, email, code, new_pass) { return call('user/retrieve.php', { appid: appid, email: email, code: code, new_pass: new_pass }, { credentials: false }); },
    sendYzm: function (appid, email) { return call('user/send_yzm.php', { appid: appid, email: email }, { credentials: false }); },
    sendEmail: function (appid, user, pass, target_email, title, content) { return call('user/send_email.php', { appid: appid, user: user, pass: pass, target_email: target_email, title: title, content: content }, { credentials: false }); },
    dataset: function (appid, user, pass, mods) { return call('user/dataset.php', { appid: appid, user: user, pass: pass, mods: mods }, { credentials: false }); },
    delete: function (appid, user, pass, target_user) { return call('user/delete.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); },
    edit: function (appid, user, pass, target_user) { return call('user/edit.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); },
    ban: function (appid, user, pass, target_user, time) { return call('user/ban.php', { appid: appid, user: user, pass: pass, target_user: target_user, time: time }, { credentials: false }); },
    unban: function (appid, user, pass, target_user) { return call('user/unban.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); },
    batchDelete: function (appid, user, pass) { return call('user/batch_delete.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    setCoin: function (appid, user, pass, target_user, type, value) { return call('user/set_coin.php', { appid: appid, user: user, pass: pass, target_user: target_user, type: type, value: value }, { credentials: false }); },
    setCoinDirect: function (appid, user, pass, target_user, coin) { return call('user/set_coin_direct.php', { appid: appid, user: user, pass: pass, target_user: target_user, coin: coin }, { credentials: false }); },
    coinSpend: function (appid, user, pass, num) { return call('user/coin_spend.php', { appid: appid, user: user, pass: pass, num: num }, { credentials: false }); },
    coinTransfer: function (appid, user, pass, user2, num) { return call('user/coin_transfer.php', { appid: appid, user: user, pass: pass, user2: user2, num: num }, { credentials: false }); },
    setVip: function (appid, user, pass, target_user, time) { return call('user/set_vip.php', { appid: appid, user: user, pass: pass, target_user: target_user, time: time }, { credentials: false }); },
    addVip: function (appid, user, pass, target_user, type, value, pay) { return call('user/add_vip.php', { appid: appid, user: user, pass: pass, target_user: target_user, type: type, value: value, pay: pay }, { credentials: false }); },
    setQq: function (appid, user, pass, target_user, QQ) { return call('user/set_qq.php', { appid: appid, user: user, pass: pass, target_user: target_user, QQ: QQ }, { credentials: false }); },
    setTitle: function (appid, user, pass, title_name, title_price) { return call('user/set_title.php', { appid: appid, user: user, pass: pass, title_name: title_name, title_price: title_price }, { credentials: false }); },
    giveTitle: function (appid, user, pass, target_user, title_name, title_price, give) { return call('user/give_title.php', { appid: appid, user: user, pass: pass, target_user: target_user, title_name: title_name, title_price: title_price, give: give }, { credentials: false }); },
    removeTitle: function (appid, user, pass) { return call('user/remove_title.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    deleteTitle: function (appid, user, pass, id, shopname, price) { return call('user/delete_title.php', { appid: appid, user: user, pass: pass, id: id, shopname: shopname, price: price }, { credentials: false }); },
    praise: function (appid, user, pass, user_to) { return call('user/praise.php', { appid: appid, user: user, pass: pass, user_to: user_to }, { credentials: false }); },
    praiseList: function (appid, user, pass) { return call('user/praise_list.php', { appid: appid, user: user, pass: pass }, { credentials: false }); }
  };

  // 商城接口 shop/ (9)
  Dev.Shop = {
    list: function (appid, user) { return call('shop/list.php', { appid: appid, user: user }, { credentials: false }); },
    details: function (appid, id) { return call('shop/details.php', { appid: appid, id: id }, { credentials: false }); },
    search: function (appid, search) { return call('shop/search.php', { appid: appid, search: search }, { credentials: false }); },
    buy: function (appid, user, pass, id) { return call('shop/buy.php', { appid: appid, user: user, pass: pass, id: id }, { credentials: false }); },
    create: function (p) { return call('shop/create.php', p, { credentials: false }); },
    modify: function (p) { return call('shop/modify.php', p, { credentials: false }); },
    delete: function (appid, user, pass, id, key) { return call('shop/delete.php', { appid: appid, user: user, pass: pass, id: id, key: key }, { credentials: false }); },
    batchDelete: function (appid, user, pass, key) { return call('shop/batch_delete.php', { appid: appid, user: user, pass: pass, key: key }, { credentials: false }); },
    addCustom: function (appid, user, pass, shopname, price) { return call('shop/add_custom.php', { appid: appid, user: user, pass: pass, shopname: shopname, price: price }, { credentials: false }); }
  };

  // 卡密接口 km/ (9)
  Dev.Km = {
    list: function (appid, user, pass) { return call('km/list.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    create: function (appid, user, pass, key, number, type, value) { return call('km/create.php', { appid: appid, user: user, pass: pass, key: key, number: number, type: type, value: value }, { credentials: false }); },
    use: function (appid, user, pass, dense) { return call('km/use.php', { appid: appid, user: user, pass: pass, dense: dense }, { credentials: false }); },
    delete: function (appid, user, pass, id, dense, key) { return call('km/delete.php', { appid: appid, user: user, pass: pass, id: id, dense: dense, key: key }, { credentials: false }); },
    batchDelete: function (appid, user, pass, key) { return call('km/batch_delete.php', { appid: appid, user: user, pass: pass, key: key }, { credentials: false }); },
    judge: function (appid, type, user) { return call('km/judge.php', { appid: appid, type: type, user: user }, { credentials: false }); },
    queryOne: function (appid, key, type, user) { return call('km/query_one.php', { appid: appid, key: key, type: type, user: user }, { credentials: false }); },
    dbList: function (user, pass) { return call('km/db_list.php', { user: user, pass: pass }, { credentials: false }); },
    dbDeleteUsed: function (km, user, pass) { return call('km/db_delete_used.php', { km: km, user: user, pass: pass }, { credentials: false }); }
  };

  // 论坛接口 forum/ (8)
  Dev.Forum = {
    list: function (appid) { return call('forum/list.php', { appid: appid }, { credentials: false }); },
    detail: function (appid, id) { return call('forum/detail.php', { appid: appid, id: id }, { credentials: false }); },
    create: function (appid, user, pass, title, content) { return call('forum/create.php', { appid: appid, user: user, pass: pass, title: title, content: content }, { credentials: false }); },
    comment: function (appid, user, pass, forum_id, content) { return call('forum/comment.php', { appid: appid, user: user, pass: pass, forum_id: forum_id, content: content }, { credentials: false }); },
    delete: function (appid, user, pass, id) { return call('forum/delete.php', { appid: appid, user: user, pass: pass, id: id }, { credentials: false }); },
    clearComment: function (appid, user, pass, id) { return call('forum/clear_comment.php', { appid: appid, user: user, pass: pass, id: id }, { credentials: false }); },
    moderatorList: function (appid) { return call('forum/moderator_list.php', { appid: appid }, { credentials: false }); },
    moderatorAdd: function (appid, user, pass, moderator_user) { return call('forum/moderator_add.php', { appid: appid, user: user, pass: pass, moderator_user: moderator_user }, { credentials: false }); }
  };

  // 公告/通知接口 notice/ (8)
  Dev.Notice = {
    list: function (appid, user) { return call('notice/list.php', { appid: appid, user: user }, { credentials: false }); },
    get: function (appid, user) { return call('notice/get.php', { appid: appid, user: user }, { credentials: false }); },
    release: function (appid, user, pass, content) { return call('notice/release.php', { appid: appid, user: user, pass: pass, content: content }, { credentials: false }); },
    send: function (appid, user, pass, target_user, title, content) { return call('notice/send.php', { appid: appid, user: user, pass: pass, target_user: target_user, title: title, content: content }, { credentials: false }); },
    delete: function (appid, user, pass) { return call('notice/delete.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    clearPrivateMsg: function (appid, user, pass, target_user) { return call('notice/clear_private_msg.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); },
    updateGet: function (appid, user) { return call('notice/update_get.php', { appid: appid, user: user }, { credentials: false }); },
    updateRelease: function (appid, user, pass, edition, link, content) { return call('notice/update_release.php', { appid: appid, user: user, pass: pass, edition: edition, link: link, content: content }, { credentials: false }); }
  };

  // 在线客服接口 online/ (5)
  Dev.Online = {
    getMessages: function (appid, user, pass) { return call('online/get_messages.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    send: function (appid, user, pass, content) { return call('online/send.php', { appid: appid, user: user, pass: pass, content: content }, { credentials: false }); },
    adminReply: function (appid, user, pass, target_user, content) { return call('online/admin_reply.php', { appid: appid, user: user, pass: pass, target_user: target_user, content: content }, { credentials: false }); },
    userList: function (appid, user, pass) { return call('online/user_list.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    clear: function (appid, user, pass, target_user) { return call('online/clear.php', { appid: appid, user: user, pass: pass, target_user: target_user }, { credentials: false }); }
  };

  // 支付接口 pay/ (7) — notify_url/return_url 为服务器回调, 不在前端调用
  Dev.Pay = {
    createOrder: function (appid, user, pass, type, money, remark) { return call('pay/create_order.php', { appid: appid, user: user, pass: pass, type: type, money: money, remark: remark || '' }, { credentials: false }); },
    getOrder: function (user, pass, order_no) { return call('pay/get_order.php', { user: user, pass: pass, order_no: order_no }, { credentials: false }); },
    epayConfig: function (user, pass) { return call('pay/epay_config.php', { user: user, pass: pass }, { credentials: false }); },
    coinPage: function (appid, user, pass) { return call('pay/coin_page.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    vipPage: function (appid, user, pass) { return call('pay/vip_page.php', { appid: appid, user: user, pass: pass }, { credentials: false }); },
    // 以下为支付平台服务器回调端点, 由支付网关自动调用, 前端不主动调用:
    notifyUrl: 'pay/notify_url.php',
    returnUrl: 'pay/return_url.php'
  };

  // 投票接口 vote/ (4)
  Dev.Vote = {
    list: function (appid) { return call('vote/list.php', { appid: appid }, { credentials: false }); },
    detail: function (appid, id) { return call('vote/detail.php', { appid: appid, id: id }, { credentials: false }); },
    create: function (appid, user, pass, votetitle, options) { return call('vote/create.php', Object.assign({ appid: appid, user: user, pass: pass, votetitle: votetitle }, options || {}), { credentials: false }); },
    do: function (appid, user, pass, id, option) { return call('vote/do.php', { appid: appid, user: user, pass: pass, id: id, option: option }, { credentials: false }); }
  };

  // 统计接口 statistics/ (4)
  Dev.Statistics = {
    get: function (appid, user) { return call('statistics/get.php', { appid: appid, user: user }, { credentials: false }); },
    details: function (appid, type) { return call('statistics/details.php', { appid: appid, type: type }, { credentials: false }); },
    online: function (appid) { return call('statistics/online.php', { appid: appid }, { credentials: false }); },
    add: function (appid, user) { return call('statistics/add.php', { appid: appid, user: user }, { credentials: false }); }
  };

  // 文件接口 file_* (3)
  Dev.File = {
    list: function (appid) { return call('file_list.php', { appid: appid }, { credentials: false }); },
    upload: function (appid, user, pass, fd) { if (!fd.has('appid')) fd.append('appid', appid); if (!fd.has('user')) fd.append('user', user); if (!fd.has('pass')) fd.append('pass', pass); return call('file_upload.php', fd, { credentials: false }); },
    del: function (appid, user, pass, file) { return call('file_delete.php', { appid: appid, user: user, pass: pass, file: file }, { credentials: false }); }
  };

  /* ==================== 公共接口 ==================== */
  var Public = {
    friendLinks: function () { return call('admin/friend_link_list.php', null, { credentials: false, silent: true }); }
  };

  /* ==================== UI 工具 ==================== */
  // Toast
  var Toast = {
    _stack: null,
    _ensure: function () {
      if (this._stack) return this._stack;
      this._stack = document.createElement('div');
      this._stack.className = 'toast-stack';
      document.body.appendChild(this._stack);
      return this._stack;
    },
    show: function (msg, type, ms) {
      var stack = this._ensure();
      var el = document.createElement('div');
      el.className = 'toast' + (type ? ' ' + type : '');
      el.textContent = msg;
      stack.appendChild(el);
      setTimeout(function () { el.style.opacity = '0'; el.style.transform = 'translateX(30px)'; setTimeout(function () { el.remove(); }, 250); }, ms || 3000);
    },
    success: function (m) { this.show(m, '', 2500); },
    error: function (m) { this.show(m, 'error', 4000); },
    info: function (m) { this.show(m, 'info', 3000); },
    warn: function (m) { this.show(m, 'warn', 3500); }
  };

  // Modal
  var Modal = {
    open: function (opts) {
      var overlay = document.createElement('div');
      overlay.className = 'modal-overlay';
      var size = opts.large ? ' modal-lg' : '';
      overlay.innerHTML =
        '<div class="modal' + size + '">' +
          '<div class="modal-head"><h3>' + esc(opts.title || '') + '</h3>' +
            '<button class="modal-close" type="button" aria-label="关闭">&times;</button></div>' +
          '<div class="modal-body"></div>' +
          (opts.foot === false ? '' : '<div class="modal-foot"></div>') +
        '</div>';
      var body = overlay.querySelector('.modal-body');
      if (typeof opts.body === 'string') body.innerHTML = opts.body;
      else if (opts.body instanceof HTMLElement) body.appendChild(opts.body);

      var foot = overlay.querySelector('.modal-foot');
      if (foot && opts.buttons) {
        opts.buttons.forEach(function (b) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'btn ' + (b.cls || 'btn-outline');
          btn.textContent = b.text;
          btn.onclick = function () { b.onClick && b.onClick(overlay, body); };
          foot.appendChild(btn);
        });
      }
      var closeFn = function () { overlay.remove(); document.removeEventListener('keydown', escKey); };
      function escKey(e) { if (e.key === 'Escape') closeFn(); }
      overlay.querySelector('.modal-close').onclick = closeFn;
      overlay.addEventListener('click', function (e) { if (e.target === overlay) closeFn(); });
      document.addEventListener('keydown', escKey);
      document.body.appendChild(overlay);
      if (opts.onReady) opts.onReady(overlay, body);
      return { overlay: overlay, close: closeFn, body: body };
    },
    confirm: function (msg, onOk, opts) {
      opts = opts || {};
      return this.open({
        title: opts.title || '确认操作',
        body: '<p style="margin:0">' + esc(msg) + '</p>',
        buttons: [
          { text: '取消', cls: 'btn-outline' },
          { text: opts.okText || '确定', cls: 'btn-danger', onClick: function (ov) { ov.remove(); onOk && onOk(); } }
        ]
      });
    }
  };

  // 加载遮罩
  var Loader = {
    _el: null,
    show: function () {
      if (this._el) return;
      this._el = document.createElement('div');
      this._el.className = 'loading-overlay';
      this._el.innerHTML = '<div class="spinner"></div>';
      document.body.appendChild(this._el);
    },
    hide: function () { if (this._el) { this._el.remove(); this._el = null; } }
  };

  /* -------------------- 辅助函数 -------------------- */
  function esc(s) {
    if (s === undefined || s === null) return '';
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function escAttr(s) { return esc(s); }

  function formatDate(t) {
    if (!t) return '-';
    var d;
    if (/^\d+$/.test(t)) {
      d = new Date(Number(t) < 1e12 ? Number(t) * 1000 : Number(t));
    } else { d = new Date(String(t).replace(/-/g, '/')); }
    if (isNaN(d.getTime())) return esc(t);
    var p = function (n) { return n < 10 ? '0' + n : n; };
    return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()) + ' ' + p(d.getHours()) + ':' + p(d.getMinutes());
  }
  function timeLeft(t) {
    if (!t) return '-';
    var ts = /^\d+$/.test(t) ? (Number(t) < 1e12 ? Number(t) * 1000 : Number(t)) : new Date(String(t).replace(/-/g, '/')).getTime();
    if (isNaN(ts)) return '-';
    var diff = ts - Date.now();
    if (diff <= 0) return '已过期';
    var day = Math.floor(diff / 86400000);
    var hr = Math.floor((diff % 86400000) / 3600000);
    return day > 0 ? (day + '天' + hr + '小时') : (hr + '小时');
  }
  function money(n) { return '¥' + (Number(n) || 0).toFixed(2); }
  function badgeStatus(status, type) {
    type = type || 'dev';
    if (type === 'dev') {
      return Number(status) === 1
        ? '<span class="badge badge-green">正常</span>'
        : '<span class="badge badge-danger">封禁</span>';
    }
    return Number(status) === 1
      ? '<span class="badge badge-green">开启</span>'
      : '<span class="badge badge-gray">关闭</span>';
  }

  // 简易分页渲染
  function renderPager(container, page, total, limit, onGo) {
    container.innerHTML = '';
    var pages = Math.ceil(total / limit) || 1;
    if (pages <= 1) return;
    var mk = function (label, p, dis, act) {
      var b = document.createElement('button');
      b.textContent = label;
      b.disabled = !!dis;
      if (act) b.className = 'active';
      b.onclick = function () { if (!dis) onGo(p); };
      return b;
    };
    container.appendChild(mk('‹', page - 1, page <= 1));
    var start = Math.max(1, page - 2), end = Math.min(pages, page + 2);
    if (start > 1) { container.appendChild(mk('1', 1)); if (start > 2) container.appendChild(mk('…', page, true)); }
    for (var i = start; i <= end; i++) container.appendChild(mk(i, i, false, i === page));
    if (end < pages) { if (end < pages - 1) container.appendChild(mk('…', page, true)); container.appendChild(mk(pages, pages)); }
    container.appendChild(mk('›', page + 1, page >= pages));
  }

  // 空状态
  function emptyState(container, text, icon) {
    container.innerHTML = '<div class="empty"><div class="ico">' + (icon || '📭') + '</div><p>' + esc(text || '暂无数据') + '</p></div>';
  }
  function loadingState(container) {
    container.innerHTML = '<div class="spinner"></div>';
  }

  /* -------------------- 导出 -------------------- */
  global.JM = {
    Session: Session,
    request: request,
    call: call,
    Dev: Dev,
    Admin: Admin,
    Public: Public,
    Toast: Toast,
    Modal: Modal,
    Loader: Loader,
    util: { esc: esc, escAttr: escAttr, formatDate: formatDate, timeLeft: timeLeft, money: money, badgeStatus: badgeStatus, renderPager: renderPager, emptyState: emptyState, loadingState: loadingState }
  };

})(window);
