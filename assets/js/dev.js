/* ==========================================================================
   简墨 API 平台 - 开发者中心逻辑 (dev.js)
   ========================================================================== */
(function () {
  'use strict';
  var JM = window.JM, u = JM.util;
  var SK = JM_CONFIG.STORAGE_KEY_DEV;
  var main = document.getElementById('appMain');
  var authView = document.getElementById('authView');
  var appView = document.getElementById('appView');
  var dev = null; // 当前会话信息

  /* ==================== 初始化 ==================== */
  function init() {
    bindNav();
    bindAuth();
    dev = JM.Session.get(SK);
    if (dev && dev.user && dev.pass) {
      showApp();
    } else {
      showAuth();
    }
  }

  function showAuth() { authView.classList.remove('hidden'); appView.classList.add('hidden'); var st = document.getElementById('sidebarToggle'); if (st) st.style.display = 'none'; }
  function showApp() {
    authView.classList.add('hidden'); appView.classList.remove('hidden');
    var sd = document.querySelector('.sidebar'), bd = document.getElementById('sidebarBackdrop');
    if (sd) sd.classList.remove('open');
    if (bd) bd.classList.remove('open');
    var st = document.getElementById('sidebarToggle'); if (st) st.style.display = '';
    goto('overview');
  }

  /* ==================== 顶部导航 ==================== */
  function bindNav() {
    var t = document.getElementById('navToggle'), n = document.getElementById('mainNav');
    if (t) t.onclick = function () { n.classList.toggle('open'); };
    var sb = document.getElementById('sidebarToggle'), sd = document.querySelector('.sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    function openSidebar() { sd.classList.add('open'); backdrop.classList.add('open'); }
    function closeSidebar() { sd.classList.remove('open'); backdrop.classList.remove('open'); }
    if (sb && sd) sb.onclick = function () { sd.classList.contains('open') ? closeSidebar() : openSidebar(); };
    if (backdrop) backdrop.onclick = closeSidebar;
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && sd.classList.contains('open')) closeSidebar(); });
    document.querySelectorAll('.sidebar a').forEach(function (a) {
      a.onclick = function (e) {
        e.preventDefault();
        var page = a.getAttribute('data-page');
        if (page === 'logout') { logout(); return; }
        goto(page);
        closeSidebar();
      };
    });
  }

  function goto(page) {
    document.querySelectorAll('.sidebar a').forEach(function (a) {
      a.classList.toggle('active', a.getAttribute('data-page') === page);
    });
    var map = {
      overview: renderOverview, apis: renderApis, config: renderConfig,
      stats: renderStats, shop: renderShop, boutique: renderBoutique,
      source: renderSource, account: renderAccount, docs: renderDocs,
      doc: renderDoc, feedback: renderFeedback, chat: renderChat,
      blindbox: renderBlindbox, imei: renderImei, console: renderConsole
    };
    (map[page] || renderOverview)();
  }

  function logout() {
    JM.Modal.confirm('确定要退出登录吗？', function () {
      JM.Session.clear(SK); dev = null; showAuth();
    }, { okText: '退出' });
  }

  function setActive(page) {
    document.querySelectorAll('.sidebar a').forEach(function (a) {
      a.classList.toggle('active', a.getAttribute('data-page') === page);
    });
  }

  /* ==================== 登录/注册/找回 ==================== */
  // 校验规则(与后端 checkUsername / checkPassword 保持一致)
  var RULES = {
    username: { re: /^[a-zA-Z0-9_]{3,20}$/, msg: '3-20位字母、数字、下划线' },
    password: { re: /^[a-zA-Z0-9._]{6,30}$/, msg: '6-30位，可用字母数字及 ._' },
    email:    { re: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, msg: '邮箱格式不正确' },
    code:     { re: /^[a-zA-Z0-9]{4,8}$/, msg: '请输入正确的验证码' }
  };

  function fieldMsg(input) {
    return input.closest('.form-group').querySelector('.field-msg');
  }

  function setInputState(input, ok, msg) {
    var p = fieldMsg(input);
    var hasVal = !!input.value;
    input.classList.toggle('invalid', !ok && hasVal);
    input.classList.toggle('valid', ok && hasVal);
    if (p) {
      p.classList.toggle('error', !ok && hasVal);
      if (!ok && hasVal && msg) p.textContent = msg;
    }
  }

  function validateInput(input) {
    var rule = input.getAttribute('data-rule');
    if (!rule) return true;
    var v = input.value;
    if (!v) {
      input.classList.remove('invalid', 'valid');
      var p = fieldMsg(input); if (p) p.classList.remove('error');
      return false;
    }
    if (rule === 'confirm') {
      var name = input.getAttribute('data-match');
      var target = input.form.querySelector('[name="' + name + '"]');
      var ok = target && v === target.value;
      setInputState(input, ok, '两次输入的密码不一致');
      return ok;
    }
    var r = RULES[rule];
    if (!r) return true;
    var ok2 = r.re.test(v);
    setInputState(input, ok2, r.msg);
    return ok2;
  }

  function validateForm(form) {
    var ok = true, first = null;
    form.querySelectorAll('[data-rule]').forEach(function (input) {
      if (!validateInput(input)) { ok = false; if (!first) first = input; }
    });
    if (first) first.focus();
    return ok;
  }

  function calcStrength(v) {
    if (!v) return 0;
    var s = 0;
    if (v.length >= 6) s++;
    if (v.length >= 10) s++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
    if (/\d/.test(v) && /[a-zA-Z]/.test(v)) s++;
    if (/[^a-zA-Z0-9]/.test(v)) s++;
    return Math.min(3, s);
  }

  function updateStrength(input) {
    var wrap = input.closest('.form-group');
    if (!wrap) return;
    var bar = wrap.querySelector('.pwd-strength');
    if (!bar) return;
    var lv = calcStrength(input.value);
    var labels = ['弱', '一般', '较强', '强'];
    bar.querySelector('.pwd-strength-text').textContent = input.value ? labels[lv] : '强度';
    bar.classList.toggle('show', !!input.value);
    bar.classList.remove('lv0', 'lv1', 'lv2', 'lv3');
    bar.classList.add('lv' + lv);
    bar.querySelectorAll('span').forEach(function (sp, i) {
      sp.classList.toggle('on', input.value && i < lv);
    });
  }

  function bindPwdToggles() {
    document.querySelectorAll('.pwd-toggle').forEach(function (btn) {
      btn.onclick = function () {
        var wrap = btn.parentElement;
        var input = wrap.querySelector('input');
        if (!input) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        wrap.classList.toggle('show', show);
      };
    });
  }

  function bindFieldEvents(form) {
    form.querySelectorAll('[data-rule]').forEach(function (input) {
      input.addEventListener('input', function () {
        validateInput(input);
        if (input.getAttribute('data-rule') === 'password') updateStrength(input);
        var conf = form.querySelector('[data-rule="confirm"][data-match="' + input.name + '"]');
        if (conf && conf.value) validateInput(conf);
      });
      input.addEventListener('blur', function () { validateInput(input); });
    });
  }

  function resetFormState(form) {
    form.querySelectorAll('.invalid, .valid').forEach(function (el) { el.classList.remove('invalid', 'valid'); });
    form.querySelectorAll('.field-msg').forEach(function (el) { el.classList.remove('error'); });
    form.querySelectorAll('.pwd-strength').forEach(function (el) { el.classList.remove('show', 'lv0', 'lv1', 'lv2', 'lv3'); });
  }

  function switchTab(tab) {
    document.querySelectorAll('.auth-tabs button').forEach(function (x) { x.classList.remove('active'); });
    document.querySelector('.auth-tabs button[data-tab="' + tab + '"]').classList.add('active');
    document.querySelectorAll('.auth-pane').forEach(function (p) { p.classList.add('hidden'); });
    document.getElementById(tab + 'Form').classList.remove('hidden');
  }

  function bindAuth() {
    bindPwdToggles();
    ['loginForm', 'registerForm', 'resetForm'].forEach(function (id) {
      var f = document.getElementById(id);
      if (f) bindFieldEvents(f);
    });

    // tab 切换
    document.querySelectorAll('.auth-tabs button').forEach(function (b) {
      b.onclick = function () { switchTab(b.getAttribute('data-tab')); };
    });

    // 登录
    document.getElementById('loginForm').onsubmit = function (e) {
      e.preventDefault();
      if (!validateForm(this)) { JM.Toast.warn('请检查输入的内容'); return; }
      var f = new FormData(e.target);
      var btn = e.target.querySelector('button[type=submit]');
      btn.disabled = true; btn.textContent = '登录中...';
      JM.Dev.login(f.get('user'), f.get('pass')).then(function (res) {
        JM.Session.set(SK, { user: f.get('user'), pass: f.get('pass'), info: res.data });
        dev = JM.Session.get(SK);
        JM.Toast.success('登录成功，欢迎回来');
        showApp();
      }).catch(function () {}).finally(function () { btn.disabled = false; btn.textContent = '登录'; });
    };

    // 注册 - 发送验证码 + 提交
    bindSendCode('regSendCode', 'reg', 'registerForm', 'email');
    // 加载验证码开关状态
    loadRegConfig();
    document.getElementById('registerForm').onsubmit = function (e) {
      e.preventDefault();
      if (!validateForm(this)) { JM.Toast.warn('请检查输入的内容'); return; }
      var f = new FormData(e.target);
      if (f.get('pass') !== f.get('pass2')) { JM.Toast.warn('两次输入的密码不一致'); return; }
      var codeGroup = document.getElementById('regCodeGroup');
      var p = { user: f.get('user'), pass: f.get('pass'), email: f.get('email'), QQ: f.get('QQ'), nickname: f.get('nickname'), code: f.get('code') };
      if (codeGroup && codeGroup.classList.contains('hidden')) {
        p.code = '';
      }
      var btn = e.target.querySelector('button[type=submit]');
      btn.disabled = true; btn.textContent = '注册中...';
      JM.Dev.register(p).then(function () {
        JM.Toast.success('注册成功，请使用新账号登录');
        e.target.reset();
        resetFormState(e.target);
        switchTab('login');
      }).catch(function () {}).finally(function () { btn.disabled = false; btn.textContent = '注册'; });
    };

    // 找回 - 发送验证码 + 提交
    bindSendCode('resetSendCode', 'reset', 'resetForm', 'email');
    document.getElementById('resetForm').onsubmit = function (e) {
      e.preventDefault();
      if (!validateForm(this)) { JM.Toast.warn('请检查输入的内容'); return; }
      var f = new FormData(e.target);
      if (f.get('newpass') !== f.get('newpass2')) { JM.Toast.warn('两次输入的密码不一致'); return; }
      var btn = e.target.querySelector('button[type=submit]');
      btn.disabled = true; btn.textContent = '重置中...';
      JM.request('dev/retrieve.php', { email: f.get('email'), code: f.get('code'), newpass: f.get('newpass') }, { credentials: false })
        .then(function (res) {
          if (res.code === 200) {
            JM.Toast.success(res.msg || '重置成功，请使用新密码登录');
            e.target.reset();
            resetFormState(e.target);
            switchTab('login');
          } else {
            JM.Toast.error(res.msg || '重置失败');
          }
        }).catch(function (err) { JM.Toast.error((err && err.msg) || '网络错误，请稍后重试'); })
        .finally(function () { btn.disabled = false; btn.textContent = '重置密码'; });
    };
  }

  function bindSendCode(btnId, type, formId, emailField) {
    var btn = document.getElementById(btnId);
    if (!btn) return;
    btn.onclick = function () {
      var form = document.getElementById(formId);
      var emailInput = form.querySelector('[name="' + emailField + '"]');
      var email = emailInput ? emailInput.value.trim() : '';
      if (!email) { JM.Toast.warn('请先填写邮箱'); if (emailInput) emailInput.focus(); return; }
      if (!RULES.email.re.test(email)) { JM.Toast.warn('邮箱格式不正确'); if (emailInput) emailInput.focus(); return; }
      btn.disabled = true;
      var originalText = btn.textContent;
      btn.textContent = '发送中...';
      JM.Dev.sendYzm(email, type).then(function (res) {
        JM.Toast.success(res.msg || '验证码已发送至邮箱，请查收');
        btn.classList.add('counting');
        var n = 60;
        var t = setInterval(function () {
          btn.textContent = n + 's 后重发';
          n--;
          if (n < 0) { clearInterval(t); btn.disabled = false; btn.classList.remove('counting'); btn.textContent = originalText; }
        }, 1000);
      }).catch(function (err) {
        btn.disabled = false;
        btn.classList.remove('counting');
        btn.textContent = originalText;
        JM.Toast.error((err && err.msg) || '验证码发送失败，请稍后重试');
      });
    };
  }

  function loadRegConfig() {
    JM.Dev.regConfig().then(function (res) {
      var data = res.data || {};
      var yzmOpen = data.yzm_open;
      var regOpen = data.reg_open;
      var codeGroup = document.getElementById('regCodeGroup');
      var registerForm = document.getElementById('registerForm');
      var submitBtn = registerForm ? registerForm.querySelector('button[type=submit]') : null;

      if (Number(regOpen) === 0) {
        if (codeGroup) codeGroup.classList.add('hidden');
        if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = '暂未开放注册'; }
        return;
      }

      if (codeGroup) {
        if (Number(yzmOpen) === 0) {
          codeGroup.classList.add('hidden');
          var codeInput = codeGroup.querySelector('input[name="code"]');
          if (codeInput) codeInput.removeAttribute('data-rule');
        } else {
          codeGroup.classList.remove('hidden');
          var codeInput2 = codeGroup.querySelector('input[name="code"]');
          if (codeInput2) codeInput2.setAttribute('data-rule', 'code');
        }
      }
    }).catch(function () {});
  }

  /* ==================== 工作台概览 ==================== */
  function renderOverview() {
    main.innerHTML = '<div class="page-head"><div><h1>工作台</h1><div class="sub">欢迎回来，' + u.esc(dev.info && dev.info.nickname || dev.user) + '</div></div></div><div class="spinner"></div>';
    JM.Dev.personal().then(function (res) {
      var d = res.data; dev.info = d; JM.Session.set(SK, dev);
      var vipBadge = Number(d.vip) === 1 ? '<span class="badge badge-vip">VIP</span>' : '<span class="badge badge-gray">普通</span>';
      main.innerHTML =
        '<div class="page-head"><div><h1>工作台</h1><div class="sub">欢迎回来，' + u.esc(d.nickname || d.user) + ' ' + vipBadge + '</div></div>' +
          '<button class="btn btn-primary" onclick="document.querySelector(\'.sidebar a[data-page=apis]\').click()">创建应用</button></div>' +
        '<div class="stat-grid">' +
          statCard('💰', d.money, '金币余额') +
          statCard('📦', d.api_count, '应用数量') +
          statCard('⏰', u.timeLeft(d.viptime), 'VIP 剩余') +
          statCard('📅', u.formatDate(d.zctime), '注册时间') +
        '</div>' +
        '<div class="card mt-3"><div class="card-header"><h3>账号信息</h3></div>' +
          '<table class="data-table"><tbody>' +
            row('账号', d.user) + row('昵称', d.nickname) + row('邮箱', d.email) +
            row('QQ', d.QQ) + row('VIP 到期', u.formatDate(d.viptime)) + row('最后登录', u.formatDate(d.last_login)) +
          '</tbody></table></div>';
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败，请重试</div>'; });
  }

  function statCard(icon, value, label) {
    return '<div class="stat-card"><div class="stat-icon">' + icon + '</div><div class="stat-value">' + u.esc(value) + '</div><div class="stat-label">' + u.esc(label) + '</div></div>';
  }
  function row(k, v) { return '<tr><th style="width:140px">' + u.esc(k) + '</th><td>' + (v === undefined || v === null || v === '' ? '<span class="text-muted">-</span>' : u.esc(v)) + '</td></tr>'; }

  /* ==================== 我的应用 ==================== */
  function renderApis() {
    main.innerHTML = '<div class="page-head"><div><h1>我的应用</h1><div class="sub">管理你的 API 应用</div></div><button class="btn btn-primary" id="createApiBtn">+ 创建应用</button></div><div class="spinner"></div>';
    loadApis();
    document.getElementById('createApiBtn').onclick = createApi;
  }

  function loadApis() {
    var box = main.querySelector('.spinner') || main;
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) {
        main.innerHTML = '<div class="page-head"><div><h1>我的应用</h1><div class="sub">管理你的 API 应用</div></div><button class="btn btn-primary" id="createApiBtn">+ 创建应用</button></div>' +
          '<div class="empty"><div class="ico">📦</div><p>还没有应用，点击右上角按钮创建第一个应用吧</p></div>';
        bindCreate();
        return;
      }
      main.innerHTML =
        '<div class="page-head"><div><h1>我的应用</h1><div class="sub">共 ' + list.length + ' 个应用</div></div><button class="btn btn-primary" id="createApiBtn">+ 创建应用</button></div>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>应用名称</th><th>AppID</th><th>创建时间</th><th>状态</th><th>功能</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (a) {
          var tags = ['login', 'reg', 'sign', 'shop'].map(function (k) {
            return Number(a[k + '_open']) === 1 ? '<span class="badge badge-green">' + ({ login: '登录', reg: '注册', sign: '签到', shop: '商城' }[k]) + '</span>' : '';
          }).join('');
          return '<tr><td><strong>' + u.esc(a.name) + '</strong></td>' +
            '<td class="mono">' + u.esc(a.appid) + ' <button class="btn btn-ghost btn-sm" data-copy="' + u.escAttr(a.appid) + '">复制</button></td>' +
            '<td>' + u.formatDate(a.time) + '</td><td>' + u.badgeStatus(a.status, 'api') + '</td><td class="tag-row">' + tags + '</td>' +
            '<td class="nowrap"><button class="btn btn-outline btn-sm" data-cfg="' + u.escAttr(a.appid) + '">配置</button> <button class="btn btn-outline btn-sm" data-stat="' + u.escAttr(a.appid) + '">统计</button> <button class="btn btn-danger btn-sm" data-del="' + u.escAttr(a.appid) + '" data-name="' + u.escAttr(a.name) + '">删除</button></td></tr>';
        }).join('') + '</tbody></table></div>';
      bindCreate();
      main.querySelectorAll('[data-copy]').forEach(function (b) { b.onclick = function () { copyText(b.getAttribute('data-copy')); }; });
      main.querySelectorAll('[data-cfg]').forEach(function (b) { b.onclick = function () { window.__appid = b.getAttribute('data-cfg'); setActive('config'); renderConfig(); }; });
      main.querySelectorAll('[data-stat]').forEach(function (b) { b.onclick = function () { window.__appid = b.getAttribute('data-stat'); setActive('stats'); renderStats(); }; });
      main.querySelectorAll('[data-del]').forEach(function (b) { b.onclick = function () { delApi(b.getAttribute('data-del'), b.getAttribute('data-name')); }; });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载应用列表失败</div>'; bindCreate(); });
  }

  function bindCreate() {
    var b = document.getElementById('createApiBtn');
    if (b) b.onclick = createApi;
  }

  function createApi() {
    JM.Modal.open({
      title: '创建应用',
      body: '<div class="form-group"><label class="form-label">应用名称 <span class="req">*</span></label><input class="form-control" id="apiName" placeholder="例如：我的工具箱"></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '创建', cls: 'btn-primary', onClick: function (ov) {
          var name = ov.querySelector('#apiName').value.trim();
          if (!name) { JM.Toast.warn('请填写应用名称'); return; }
          JM.Dev.createApi(name).then(function (res) {
            ov.remove();
            JM.Toast.success('应用创建成功');
            JM.Modal.open({
              title: '应用凭证',
              body: '<div class="alert alert-success">请妥善保管以下凭证，SecretKey 仅显示一次</div>' +
                '<table class="data-table"><tbody>' + row('应用名称', res.data.name) + row('AppID', res.data.appid) + row('SecretKey', res.data.secret_key) + '</tbody></table>',
              buttons: [{ text: '知道了', cls: 'btn-primary' }]
            });
            loadApis();
          }).catch(function () {});
        } }
      ]
    });
  }

  function delApi(appid, name) {
    JM.Modal.confirm('确定删除应用「' + name + '」吗？此操作不可恢复。', function () {
      JM.Dev.apiDelete(appid).then(function () { JM.Toast.success('已删除'); loadApis(); });
    });
  }

  function copyText(t) {
    if (navigator.clipboard) { navigator.clipboard.writeText(t).then(function () { JM.Toast.success('已复制'); }); }
    else { var ta = document.createElement('textarea'); ta.value = t; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove(); JM.Toast.success('已复制'); }
  }

  /* ==================== 应用配置 ==================== */
  function renderConfig() {
    main.innerHTML = '<div class="page-head"><div><h1>应用配置</h1><div class="sub">选择应用并管理功能开关</div></div></div><div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      var sel = '<select class="form-control" id="cfgApp" style="max-width:320px">' + list.map(function (a) { return '<option value="' + u.escAttr(a.appid) + '"' + (a.appid === cur ? ' selected' : '') + '>' + u.esc(a.name) + ' (' + u.esc(a.appid) + ')</option>'; }).join('') + '</select>';
      main.innerHTML = '<div class="page-head"><div><h1>应用配置</h1></div>' + sel + '</div><div id="cfgBody"><div class="spinner"></div></div>';
      document.getElementById('cfgApp').onchange = function () { window.__appid = this.value; loadConfig(this.value); };
      loadConfig(cur);
    });
  }

  var SWITCHES = [
    { key: 'login', label: '登录功能', icon: '🔑' }, { key: 'reg', label: '注册功能', icon: '📝' },
    { key: 'yzm', label: '注册验证码', icon: '🔏' }, { key: 'sign', label: '签到功能', icon: '📅' }, { key: 'shop', label: '商城功能', icon: '🛒' },
    { key: 'file', label: '文件功能', icon: '📁' }, { key: 'feedback', label: '反馈功能', icon: '💬' },
    { key: 'chat', label: '聊天功能', icon: '💭' }, { key: 'forum', label: '论坛功能', icon: '📋' },
    { key: 'vote', label: '投票功能', icon: '🗳️' }, { key: 'blindbox', label: '盲盒功能', icon: '🎁' },
    { key: 'online', label: '在线统计', icon: '📶' }, { key: 'maintain', label: '维护模式', icon: '🛠️' }
  ];

  function loadConfig(appid) {
    var body = document.getElementById('cfgBody');
    body.innerHTML = '<div class="spinner"></div>';
    JM.Dev.getConfig(appid).then(function (res) {
      var d = res.data;
      var cards = SWITCHES.map(function (s) {
        var open = Number(d[s.key + '_open']) === 1;
        var msg = d[s.key + '_msg'] || '';
        return '<div class="card card-hover" style="padding:18px">' +
          '<div class="flex items-center justify-between mb-2"><div class="flex items-center gap-1"><span style="font-size:1.3rem">' + s.icon + '</span><strong>' + s.label + '</strong></div>' +
          '<label class="switch"><input type="checkbox" data-sw="' + s.key + '" ' + (open ? 'checked' : '') + '><span class="track"></span></label></div>' +
          '<input class="form-control form-control-sm" data-msg="' + s.key + '" placeholder="关闭时的提示语" value="' + u.escAttr(msg) + '"></div>';
      }).join('');
      body.innerHTML =
        '<div class="card mb-2"><div class="card-header"><h3>基础信息</h3></div>' +
          '<div class="form-row"><div class="form-group"><label class="form-label">应用名称 (app_name)</label><div class="input-group"><input class="form-control" id="appName" value="' + u.escAttr(d.app_name || '') + '"><button class="btn btn-outline btn-sm" id="saveName">保存</button></div></div>' +
          '<div class="form-group"><label class="form-label">应用标题 (app_title)</label><div class="input-group"><input class="form-control" id="appTitle" value="' + u.escAttr(d.app_title || '') + '"><button class="btn btn-outline btn-sm" id="saveTitle">保存</button></div></div></div>' +
          '<div class="form-row"><div class="form-group"><label class="form-label">API 名称 (name)</label><div class="input-group"><input class="form-control" id="apiName" value="' + u.escAttr(d.name || '') + '"><button class="btn btn-outline btn-sm" id="saveApiName">保存</button></div></div>' +
          '<div class="form-group"><label class="form-label">SecretKey</label><input class="form-control mono" value="' + u.escAttr(d.secret_key || '') + '" readonly></div></div>' +
          '<div class="form-row"><div class="form-group"><label class="form-label">注册赠送金币</label><div class="input-group"><input class="form-control" id="regCoin" value="' + u.escAttr(d.reg_gift_coin || 0) + '"><button class="btn btn-outline btn-sm" id="saveRegCoin">保存</button></div></div>' +
          '<div class="form-group"><label class="form-label">注册赠送VIP(天)</label><div class="input-group"><input class="form-control" id="regVip" value="' + u.escAttr(d.reg_gift_vip || 0) + '"><button class="btn btn-outline btn-sm" id="saveRegVip">保存</button></div></div></div>' +
          '<div class="form-row"><div class="form-group"><label class="form-label">签到金币</label><div class="input-group"><input class="form-control" id="signCoin" value="' + u.escAttr(d.sign_coin || 0) + '"><button class="btn btn-outline btn-sm" id="saveSignCoin">保存</button></div></div>' +
          '<div class="form-group"><label class="form-label">转账手续费</label><div class="input-group"><input class="form-control" id="transFee" value="' + u.escAttr(d.transfer_fee || 0) + '"><button class="btn btn-outline btn-sm" id="saveFee">保存</button></div></div></div>' +
        '</div>' +
        '<div class="card mb-2"><div class="card-header"><h3>邮箱 SMTP 配置</h3><button class="btn btn-outline btn-sm" id="loadEmail">读取</button></div><div id="emailCfg"><p class="text-muted text-sm">点击「读取」加载当前邮箱配置</p></div></div>' +
        '<div class="card"><div class="card-header"><h3>功能开关</h3><button class="btn btn-primary btn-sm" id="saveSwitches">保存全部开关</button></div>' +
          '<div class="feature-grid">' + cards + '</div></div>';
      // 基础信息保存
      bindBasic(appid);
      document.getElementById('saveSwitches').onclick = function () { saveAllSwitches(appid); };
      document.getElementById('loadEmail').onclick = function () { loadEmailCfg(appid); };
    }).catch(function () { body.innerHTML = '<div class="alert alert-danger">加载配置失败</div>'; });
  }

  function bindBasic(appid) {
    var binds = [
      ['saveName', 'appName', function (v) { return JM.Dev.setAppname(appid, v); }],
      ['saveTitle', 'appTitle', function (v) { return JM.Dev.setTitle(appid, v); }],
      ['saveApiName', 'apiName', function (v) { return JM.Dev.setName(appid, v); }],
      ['saveRegCoin', 'regCoin', function (v) { return JM.Dev.setRegCoin(appid, v); }],
      ['saveRegVip', 'regVip', function (v) { return JM.Dev.setRegVip(appid, v); }],
      ['saveSignCoin', 'signCoin', function (v) { return JM.Dev.setSignCoin(appid, v); }],
      ['saveFee', 'transFee', function (v) { return JM.Dev.setTransferFee(appid, v); }]
    ];
    binds.forEach(function (b) {
      var btn = document.getElementById(b[0]); if (!btn) return;
      btn.onclick = function () {
        var v = document.getElementById(b[1]).value.trim();
        btn.disabled = true;
        b[2](v).then(function () { JM.Toast.success('已保存'); }).catch(function () {}).finally(function () { btn.disabled = false; });
      };
    });
  }

  function saveAllSwitches(appid) {
    var tasks = SWITCHES.map(function (s) {
      var sw = document.querySelector('[data-sw="' + s.key + '"]').checked ? 1 : 0;
      var msg = document.querySelector('[data-msg="' + s.key + '"]').value;
      return JM.Dev.setSwitch(s.key, appid, sw, msg);
    });
    Promise.all(tasks).then(function () { JM.Toast.success('全部开关已保存'); }).catch(function () {});
  }

  function loadEmailCfg(appid) {
    var box = document.getElementById('emailCfg');
    box.innerHTML = '<div class="spinner"></div>';
    JM.Dev.getEmail(appid).then(function (res) {
      var d = (res.data && res.data.data) || res.data || {};
      var email = d.email_smtp || d.email || '';
      var auth = d.email_auth || d.pass || '';
      box.innerHTML =
        '<div class="form-row"><div class="form-group"><label class="form-label">SMTP 邮箱账号</label><input class="form-control" id="emailSmtp" value="' + u.escAttr(email) + '"></div>' +
        '<div class="form-group"><label class="form-label">SMTP 授权码</label><input class="form-control" type="text" id="emailAuth" value="' + u.escAttr(auth) + '"></div></div>' +
        '<button class="btn btn-primary" id="saveEmailCfg">保存邮箱配置</button>';
      document.getElementById('saveEmailCfg').onclick = function () {
        var p = { email_smtp: document.getElementById('emailSmtp').value.trim(), email_auth: document.getElementById('emailAuth').value.trim() };
        JM.Dev.setEmail(appid, p).then(function () { JM.Toast.success('邮箱配置已保存'); });
      };
    }).catch(function () { box.innerHTML = '<div class="alert alert-danger">加载邮箱配置失败</div>'; });
  }

  /* ==================== 应用统计 ==================== */
  function renderStats() {
    main.innerHTML = '<div class="page-head"><div><h1>应用统计</h1><div class="sub">查看应用运营数据</div></div></div><div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>应用统计</h1></div><select class="form-control" id="statApp" style="max-width:320px">' + list.map(function (a) { return '<option value="' + u.escAttr(a.appid) + '"' + (a.appid === cur ? ' selected' : '') + '>' + u.esc(a.name) + '</option>'; }).join('') + '</select></div><div id="statBody"><div class="spinner"></div></div>';
      document.getElementById('statApp').onchange = function () { window.__appid = this.value; loadStats(this.value); };
      loadStats(cur);
    });
  }

  function loadStats(appid) {
    var body = document.getElementById('statBody');
    body.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiStats(appid).then(function (res) {
      var d = res.data;
      body.innerHTML = '<div class="stat-grid">' +
        statCard('🚀', d.startup_total, '累计启动') + statCard('⚡', d.startup_today, '今日启动') +
        statCard('👥', d.user_count, '用户总数') + statCard('🆕', d.today_reg, '今日注册') +
        statCard('🔑', d.km_count, '卡密数量') + statCard('📄', d.doc_count, '文档数量') +
        statCard('💬', d.feedback_count, '反馈数量') + statCard('🛒', d.shop_count, '商品数量') +
        '</div><div class="card mt-3"><div class="card-header"><h3>今日签到</h3></div><div class="stat-card" style="box-shadow:none;border:0"><div class="stat-value">' + d.today_sign + '</div><div class="stat-label">人次</div></div></div>';
    }).catch(function () { body.innerHTML = '<div class="alert alert-danger">加载统计失败</div>'; });
  }

  /* ==================== 商城查询 ==================== */
  function renderShop() {
    main.innerHTML = '<div class="page-head"><div><h1>商城查询</h1><div class="sub">搜索商品并查看购买记录</div></div></div><div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>商城查询</h1></div><select class="form-control" id="shopApp" style="max-width:280px">' + list.map(function (a) { return '<option value="' + u.escAttr(a.appid) + '">' + u.esc(a.name) + '</option>'; }).join('') + '</select></div>' +
        '<div class="card mb-2"><div class="card-header"><h3>商品搜索</h3></div><div class="input-group"><input class="form-control" id="shopSearch" placeholder="输入商品名称关键词"><button class="btn btn-primary" id="shopSearchBtn">搜索</button></div><div id="shopList" class="mt-2"></div></div>' +
        '<div class="card"><div class="card-header"><h3>购买记录</h3></div><div id="historyList"></div></div>';
      document.getElementById('shopApp').onchange = function () { cur = this.value; loadHistory(cur); searchShop(cur); };
      document.getElementById('shopSearchBtn').onclick = function () { searchShop(cur); };
      document.getElementById('shopSearch').onkeydown = function (e) { if (e.key === 'Enter') searchShop(cur); };
      loadHistory(cur); searchShop(cur, '');
    });
  }

  function searchShop(appid, kw) {
    var box = document.getElementById('shopList');
    var search = (kw !== undefined ? kw : document.getElementById('shopSearch').value.trim()) || ' ';
    u.loadingState(box);
    JM.Dev.searchShop(appid, search).then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(box, '暂无匹配商品', '🛒'); return; }
      box.innerHTML = '<div class="shop-grid">' + list.map(function (s) {
        return '<div class="shop-item"><div class="thumb">🛍️</div><div class="body"><h4>' + u.esc(s.name) + '</h4><div class="text-muted text-xs mb-2">库存 ' + s.stock + ' · 售出 ' + s.sold + '</div><div class="price">¥' + u.esc(s.price) + '</div></div></div>';
      }).join('') + '</div>';
    }).catch(function () { box.innerHTML = '<div class="alert alert-danger">搜索失败</div>'; });
  }

  function loadHistory(appid) {
    var box = document.getElementById('historyList');
    if (!box) return;
    u.loadingState(box);
    JM.Dev.shopHistory(appid).then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(box, '暂无购买记录', '📋'); return; }
      box.innerHTML = '<div class="table-wrap"><table class="data-table"><thead><tr><th>用户</th><th>商品</th><th>金币</th><th>时间</th></tr></thead><tbody>' +
        list.map(function (h) { return '<tr><td>' + u.esc(h.user) + '</td><td>' + u.esc(h.title) + '</td><td>' + u.esc(h.coin) + '</td><td>' + u.formatDate(h.create_time) + '</td></tr>'; }).join('') + '</tbody></table></div>';
    }).catch(function () {});
  }

  /* ==================== 精品市场 ==================== */
  function renderBoutique() {
    main.innerHTML = '<div class="page-head"><div><h1>精品市场</h1><div class="sub">精选资源与推荐内容</div></div></div><div class="spinner"></div>';
    JM.Dev.boutiqueList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '精品市场暂无内容', '💎'); return; }
      main.innerHTML = '<div class="page-head"><div><h1>精品市场</h1><div class="sub">共 ' + list.length + ' 项推荐</div></div></div>' +
        '<div class="shop-grid">' + list.map(function (b) {
          return '<div class="shop-item"><div class="thumb">💎</div><div class="body"><h4>' + u.esc(b.title) + '</h4><p class="text-muted text-xs" style="margin:0 0 8px;height:38px;overflow:hidden">' + u.esc(b.content) + '</p><div class="price">' + u.esc(b.coin) + ' <span class="unit">金币</span></div></div></div>';
        }).join('') + '</div>';
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  /* ==================== 资源广场 ==================== */
  function renderSource() {
    main.innerHTML = '<div class="page-head"><div><h1>资源广场</h1><div class="sub">开发者共享的资源</div></div></div><div class="spinner"></div>';
    JM.Dev.sourceList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '资源广场暂无内容', '🌐'); return; }
      main.innerHTML = '<div class="page-head"><div><h1>资源广场</h1><div class="sub">共 ' + list.length + ' 个资源</div></div></div>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>名称</th><th>作者</th><th>类型</th><th>布局</th><th>时间</th></tr></thead><tbody>' +
        list.map(function (s) { return '<tr><td><strong>' + u.esc(s.name) + '</strong></td><td>' + u.esc(s.user) + '</td><td><span class="badge badge-info">' + u.esc(s.type || '-') + '</span></td><td>' + u.esc(s.layout || '-') + '</td><td>' + u.formatDate(s.create_time) + '</td></tr>'; }).join('') + '</tbody></table></div>';
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  /* ==================== 账号设置 ==================== */
  function renderAccount() {
    main.innerHTML = '<div class="page-head"><div><h1>账号设置</h1><div class="sub">修改密码、邮箱与 QQ</div></div></div><div class="spinner"></div>';
    JM.Dev.personal().then(function (res) {
      var d = res.data;
      main.innerHTML =
        '<div class="page-head"><div><h1>账号设置</h1></div></div>' +
        '<div class="card mb-2"><div class="card-header"><h3>修改密码</h3></div>' +
          '<div class="form-group"><label class="form-label">原密码</label><input class="form-control" type="password" id="oldPass" placeholder="输入当前密码"></div>' +
          '<div class="form-row"><div class="form-group"><label class="form-label">新密码</label><input class="form-control" type="password" id="newPass" placeholder="6-30位"></div>' +
          '<div class="form-group"><label class="form-label">确认新密码</label><input class="form-control" type="password" id="newPass2" placeholder="再次输入"></div></div>' +
          '<button class="btn btn-primary" id="savePass">修改密码</button></div>' +
        '<div class="card mb-2"><div class="card-header"><h3>修改邮箱</h3></div>' +
          '<div class="form-group"><label class="form-label">当前邮箱</label><input class="form-control" value="' + u.escAttr(d.email) + '" disabled></div>' +
          '<div class="form-group"><label class="form-label">新邮箱</label><input class="form-control" type="email" id="newEmail" placeholder="输入新邮箱"></div>' +
          '<div class="form-group"><label class="form-label">验证码</label><div class="input-group"><input class="form-control" id="emailCode" placeholder="6位验证码"><button class="btn btn-outline" id="emailSendCode">获取验证码</button></div></div>' +
          '<button class="btn btn-primary" id="saveEmail">修改邮箱</button></div>' +
        '<div class="card"><div class="card-header"><h3>修改 QQ</h3></div>' +
          '<div class="form-group"><label class="form-label">QQ 号码</label><input class="form-control" id="newQQ" value="' + u.escAttr(d.QQ || '') + '"></div>' +
          '<button class="btn btn-primary" id="saveQQ">保存</button></div>';
      // 修改密码
      document.getElementById('savePass').onclick = function () {
        var o = document.getElementById('oldPass').value, n = document.getElementById('newPass').value, n2 = document.getElementById('newPass2').value;
        if (!o || !n) { JM.Toast.warn('请填写完整'); return; }
        if (n !== n2) { JM.Toast.warn('两次密码不一致'); return; }
        JM.Dev.modifyPass(o, n).then(function () { JM.Toast.success('密码已修改，请重新登录'); setTimeout(function () { JM.Session.clear(SK); location.reload(); }, 1500); });
      };
      // 修改邮箱
      var codeBtn = document.getElementById('emailSendCode');
      codeBtn.onclick = function () {
        var em = document.getElementById('newEmail').value.trim();
        if (!em) { JM.Toast.warn('请填写新邮箱'); return; }
        codeBtn.disabled = true;
        JM.Dev.modifyEmailCode(em).then(function () {
          JM.Toast.success('验证码已发送'); var n = 60; var t = setInterval(function () { codeBtn.textContent = n + 's'; n--; if (n < 0) { clearInterval(t); codeBtn.disabled = false; codeBtn.textContent = '获取验证码'; } }, 1000);
        }).catch(function () { codeBtn.disabled = false; });
      };
      document.getElementById('saveEmail').onclick = function () {
        var em = document.getElementById('newEmail').value.trim(), code = document.getElementById('emailCode').value.trim();
        if (!em || !code) { JM.Toast.warn('请填写完整'); return; }
        JM.Dev.modifyEmail({ email: em, code: code }).then(function () { JM.Toast.success('邮箱已修改'); renderAccount(); });
      };
      // 修改QQ
      document.getElementById('saveQQ').onclick = function () {
        var qq = document.getElementById('newQQ').value.trim();
        JM.Dev.modifyQq(qq).then(function () { JM.Toast.success('QQ 已保存'); });
      };
    });
  }

  /* ==================== 接口文档 ==================== */
  function renderDocs() {
    var base = (window.JM_CONFIG ? JM_CONFIG.API_BASE : './api/');
    var docs = [
      {
        cat: '用户账号',
        desc: '终端用户的注册、登录、个人信息管理',
        items: [
          {
            t: '用户登录', ep: 'user/login.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"登录成功","data":{"user":"xxx","name":"昵称","viptime":1234567890,"money":100}}'
          },
          {
            t: '用户注册', ep: 'user/register.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'email', req: true, desc: '邮箱(接收验证码)' },
              { name: 'QQ', req: true, desc: 'QQ号' },
              { name: 'name', req: true, desc: '昵称' },
              { name: 'code', req: true, desc: '邮箱验证码(先调用 send_yzm)' }
            ],
            ret: '{"code":200,"msg":"注册成功"}'
          },
          {
            t: '找回密码', ep: 'user/retrieve.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'email', req: true, desc: '注册邮箱' },
              { name: 'code', req: true, desc: '邮箱验证码' },
              { name: 'new_pass', req: true, desc: '新密码' }
            ],
            ret: '{"code":200,"msg":"密码重置成功"}'
          },
          {
            t: '发送验证码', ep: 'user/send_yzm.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'email', req: true, desc: '接收验证码的邮箱' }
            ],
            ret: '{"code":200,"msg":"验证码已发送"}'
          },
          {
            t: '获取用户信息', ep: 'user/info.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"user":"xxx","name":"昵称","email":"xxx","QQ":"xxx","viptime":1234567890,"money":100}}'
          },
          {
            t: '每日签到', ep: 'user/sign.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"签到成功","data":{"coin":10}}'
          },
          {
            t: '修改密码', ep: 'user/modify_pass.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '当前密码' },
              { name: 'password', req: true, desc: '新密码' }
            ],
            ret: '{"code":200,"msg":"密码修改成功"}'
          },
          {
            t: '修改昵称', ep: 'user/modify_name.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'name', req: true, desc: '新昵称' }
            ],
            ret: '{"code":200,"msg":"修改成功"}'
          },
          {
            t: '修改QQ', ep: 'user/modify_qq.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'QQ', req: true, desc: '新QQ号' }
            ],
            ret: '{"code":200,"msg":"修改成功"}'
          },
          {
            t: '修改邮箱', ep: 'user/modify_email.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'email', req: true, desc: '新邮箱' },
              { name: 'code', req: true, desc: '验证码(先调用 modify_email_code)' }
            ],
            ret: '{"code":200,"msg":"邮箱修改成功"}'
          },
          {
            t: '获取修改邮箱验证码', ep: 'user/modify_email_code.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"验证码已发送至新邮箱"}'
          },
          {
            t: '修改签名', ep: 'user/modify_autograph.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'autograph', req: true, desc: '个性签名' }
            ],
            ret: '{"code":200,"msg":"修改成功"}'
          },
          {
            t: '搜索用户', ep: 'user/search.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '搜索关键词(用户名)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"user":"xxx","name":"昵称","viptime":1234567890}}'
          },
          {
            t: '用户排行榜', ep: 'user/rank.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"user":"xxx","name":"昵称","money":100}]}'
          },
          {
            t: '判断VIP', ep: 'user/judge_vip.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"is_vip":1,"viptime":1234567890}}'
          }
        ]
      },
      {
        cat: '金币系统',
        desc: '金币消费、转账、点赞',
        items: [
          {
            t: '金币消费', ep: 'user/coin_spend.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'num', req: true, desc: '消费数量' }
            ],
            ret: '{"code":200,"msg":"消费成功","data":{"money":90}}'
          },
          {
            t: '金币转账', ep: 'user/coin_transfer.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '转出账号' },
              { name: 'pass', req: true, desc: '转出密码' },
              { name: 'user2', req: true, desc: '转入账号' },
              { name: 'num', req: true, desc: '转账数量' }
            ],
            ret: '{"code":200,"msg":"转账成功","data":{"money":90}}'
          },
          {
            t: '点赞用户', ep: 'user/praise.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '点赞者账号' },
              { name: 'pass', req: true, desc: '点赞者密码' },
              { name: 'user_to', req: true, desc: '被点赞用户' }
            ],
            ret: '{"code":200,"msg":"点赞成功"}'
          },
          {
            t: '点赞列表', ep: 'user/praise_list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"user":"xxx","time":1234567890}]}'
          }
        ]
      },
      {
        cat: '商城系统',
        desc: '商品浏览、搜索、购买',
        items: [
          {
            t: '商品列表', ep: 'shop/list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"id":1,"name":"商品名","coin":10,"stock":100}]}'
          },
          {
            t: '搜索商品', ep: 'shop/search.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'search', req: true, desc: '搜索关键词' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"id":1,"name":"商品名","coin":10}]}'
          },
          {
            t: '商品详情', ep: 'shop/details.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'id', req: true, desc: '商品ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"id":1,"name":"商品名","coin":10,"introduce":"详情"}}'
          },
          {
            t: '购买商品', ep: 'shop/buy.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'id', req: true, desc: '商品ID' }
            ],
            ret: '{"code":200,"msg":"购买成功","data":{"money":90}}'
          }
        ]
      },
      {
        cat: '卡密系统',
        desc: '卡密使用',
        items: [
          {
            t: '使用卡密', ep: 'km/use.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'dense', req: true, desc: '卡密' }
            ],
            ret: '{"code":200,"msg":"卡密使用成功","data":{"type":"vip","value":30}}'
          }
        ]
      },
      {
        cat: '聊天系统',
        desc: '公共聊天、私聊、AI回复',
        items: [
          {
            t: '发送消息', ep: 'chat/send.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'content', req: true, desc: '消息内容' },
              { name: 'mods', req: false, desc: 'mods=admin 为管理员发言' }
            ],
            ret: '{"code":200,"msg":"发送成功"}'
          },
          {
            t: '聊天记录', ep: 'chat/get_list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"user":"xxx","content":"xxx","time":1234567890}]}'
          },
          {
            t: '私聊记录', ep: 'chat/get_private.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户A' },
              { name: 'user2', req: true, desc: '用户B' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"user":"xxx","content":"xxx","time":1234567890}]}'
          },
          {
            t: 'AI回复', ep: 'chat/ai_reply.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'problem', req: true, desc: '提问内容' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"answer":"AI回复内容"}}'
          },
          {
            t: '清空AI记录', ep: 'chat/ai_clear.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"已清空"}'
          }
        ]
      },
      {
        cat: '论坛系统',
        desc: '帖子浏览、发帖、评论',
        items: [
          {
            t: '帖子列表', ep: 'forum/list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"id":1,"title":"标题","user":"xxx","time":1234567890}]}'
          },
          {
            t: '帖子详情', ep: 'forum/detail.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'id', req: true, desc: '帖子ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"id":1,"title":"标题","content":"内容","user":"xxx"}}'
          },
          {
            t: '发布帖子', ep: 'forum/create.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'title', req: true, desc: '帖子标题' },
              { name: 'content', req: true, desc: '帖子内容' }
            ],
            ret: '{"code":200,"msg":"发布成功"}'
          },
          {
            t: '发表评论', ep: 'forum/comment.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'forum_id', req: true, desc: '帖子ID' },
              { name: 'content', req: true, desc: '评论内容' }
            ],
            ret: '{"code":200,"msg":"评论成功"}'
          },
          {
            t: '版主列表', ep: 'forum/moderator_list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"user":"xxx"}]}'
          }
        ]
      },
      {
        cat: '投票系统',
        desc: '投票浏览与参与',
        items: [
          {
            t: '投票列表', ep: 'vote/list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"id":1,"title":"标题","options":[]}]}'
          },
          {
            t: '投票详情', ep: 'vote/detail.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'id', req: true, desc: '投票ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"id":1,"title":"标题","options":[{"name":"选项1","count":10}]}}'
          },
          {
            t: '参与投票', ep: 'vote/do.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'option', req: true, desc: '选项序号' },
              { name: 'id', req: true, desc: '投票ID' }
            ],
            ret: '{"code":200,"msg":"投票成功"}'
          }
        ]
      },
      {
        cat: '盲盒系统',
        desc: '抽取与投放',
        items: [
          {
            t: '盲盒抽取', ep: 'blindbox/get.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'sex', req: false, desc: '性别筛选(可选)' }
            ],
            ret: '{"code":200,"msg":"抽取成功","data":{"name":"xxx","contact":"xxx"}}'
          },
          {
            t: '盲盒投放', ep: 'blindbox/add.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'sex', req: false, desc: '性别' },
              { name: 'name', req: false, desc: '投放名称' },
              { name: 'portrait', req: false, desc: '头像' },
              { name: 'introduce', req: false, desc: '简介' },
              { name: 'contact', req: false, desc: '联系方式' }
            ],
            ret: '{"code":200,"msg":"投放成功,消耗100金币"}'
          }
        ]
      },
      {
        cat: '在线客服',
        desc: '用户与客服的消息交互',
        items: [
          {
            t: '发送客服消息', ep: 'online/send.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'content', req: true, desc: '消息内容' }
            ],
            ret: '{"code":200,"msg":"发送成功"}'
          },
          {
            t: '获取客服消息', ep: 'online/get_messages.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"type":"user","content":"xxx","time":1234567890}]}'
          }
        ]
      },
      {
        cat: '公告与文档',
        desc: '公告通知、文档查询',
        items: [
          {
            t: '公告列表', ep: 'notice/list.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: false, desc: '用户账号(传则附带私信)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":[{"id":1,"title":"标题","content":"内容","time":1234567890}]}'
          },
          {
            t: '获取公告', ep: 'notice/get.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: false, desc: '用户账号(可选)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"content":"公告内容"}}'
          },
          {
            t: '检查更新', ep: 'notice/update_get.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: false, desc: '用户账号(可选)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"edition":"3.0.0","link":"下载地址","content":"更新内容"}}'
          },
          {
            t: '文档查询', ep: 'doc/query.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'id', req: true, desc: '文档ID' },
              { name: 'user', req: false, desc: '用户账号(可选)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"id":1,"title":"标题","content":"内容"}}'
          }
        ]
      },
      {
        cat: '反馈系统',
        desc: '用户提交反馈',
        items: [
          {
            t: '提交反馈', ep: 'feedback/send.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'content', req: true, desc: '反馈内容' }
            ],
            ret: '{"code":200,"msg":"反馈成功"}'
          }
        ]
      },
      {
        cat: '统计与支付',
        desc: '数据统计、在线人数、支付下单',
        items: [
          {
            t: '上报统计', ep: 'statistics/add.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: false, desc: '用户账号(可选)' }
            ],
            ret: '{"code":200,"msg":"上报成功"}'
          },
          {
            t: '获取统计', ep: 'statistics/get.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: false, desc: '用户账号(可选)' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"today":10,"total":100}}'
          },
          {
            t: '在线人数', ep: 'statistics/online.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"online":5}}'
          },
          {
            t: '创建支付订单', ep: 'pay/create_order.php', m: 'POST',
            params: [
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'money', req: true, desc: '金额' },
              { name: 'type', req: true, desc: '类型: vip=充值VIP coin=充值金币' },
              { name: 'remark', req: false, desc: '备注(可选)' }
            ],
            ret: '{"code":200,"msg":"订单创建成功","data":{"order_no":"xxx","pay_url":"支付链接"}}'
          }
        ]
      },
      {
        cat: '头像与称号',
        desc: '头像管理、称号设置',
        items: [
          {
            t: '获取头像', ep: 'user/get_portrait.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' }
            ],
            ret: '{"code":200,"msg":"获取成功","data":{"portrait":"头像URL"}}'
          },
          {
            t: '修改头像', ep: 'user/modify_portrait.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"修改成功"}'
          },
          {
            t: '设置称号', ep: 'user/set_title.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'title_name', req: true, desc: '称号名称' },
              { name: 'title_price', req: true, desc: '称号价格(金币)' }
            ],
            ret: '{"code":200,"msg":"设置成功"}'
          },
          {
            t: '取消称号', ep: 'user/remove_title.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' }
            ],
            ret: '{"code":200,"msg":"取消成功"}'
          },
          {
            t: '数据集', ep: 'user/dataset.php', m: 'POST',
            params: [
              { name: 'appid', req: true, desc: '应用ID' },
              { name: 'user', req: true, desc: '用户账号' },
              { name: 'pass', req: true, desc: '用户密码' },
              { name: 'mods', req: true, desc: '操作类型' }
            ],
            ret: '{"code":200,"msg":"操作成功"}'
          }
        ]
      }
    ];

    var html = '<div class="page-head"><div><h1>接口文档</h1><div class="sub">某应用下全部功能的接口 · 提交链接 · 参数说明 · 返回示例</div></div></div>';

    // 提交说明
    html += '<div class="card mb-2"><div class="card-header"><h3>通用说明</h3></div>' +
      '<div class="doc-intro">' +
      '<p><b>基础地址：</b><code class="doc-base-url">' + u.esc(base) + '</code></p>' +
      '<p><b>请求方式：</b>全部支持 POST 和 GET，推荐使用 POST</p>' +
      '<p><b>数据格式：</b>表单提交（application/x-www-form-urlencoded）或 GET 查询参数</p>' +
      '<p><b>返回格式：</b>统一返回 JSON，结构为 <code>{"code":200,"msg":"提示","data":{...}}</code></p>' +
      '<p><b>状态码：</b><span class="badge badge-green">200</span> 成功 · <span class="badge badge-warn">400</span> 参数错误 · <span class="badge badge-danger">401</span> 鉴权失败 · <span class="badge badge-gray">500</span> 服务器错误</p>' +
      '<p><b>通用参数：</b>几乎所有接口都需要 <code>appid</code>（应用ID），涉及用户操作的还需要 <code>user</code>（用户账号）+ <code>pass</code>（用户密码）</p>' +
      '</div></div>';

    // 按分类渲染
    docs.forEach(function (group) {
      html += '<div class="card mb-2"><div class="card-header"><h3>' + u.esc(group.cat) + '</h3>' + (group.desc ? '<span class="text-sm text-muted">' + u.esc(group.desc) + '</span>' : '') + '</div>';
      group.items.forEach(function (d) {
        var fullUrl = base + d.ep;
        html += '<div class="doc-item">' +
          '<div class="doc-item-head">' +
            '<span class="doc-method method-' + d.m.toLowerCase() + '">' + d.m + '</span>' +
            '<span class="doc-title">' + u.esc(d.t) + '</span>' +
            '<span class="doc-path mono">' + u.esc(d.ep) + '</span>' +
            '<button class="btn btn-outline btn-sm doc-copy-btn" data-url="' + u.escAttr(fullUrl) + '">复制链接</button>' +
          '</div>' +
          '<div class="doc-item-body">' +
            '<div class="doc-section"><div class="doc-section-title">提交地址</div>' +
              '<div class="doc-url-box"><code class="mono">' + u.esc(fullUrl) + '</code></div></div>' +
            '<div class="doc-section"><div class="doc-section-title">请求参数</div>' +
              '<table class="data-table doc-param-table"><thead><tr><th style="width:120px">参数名</th><th style="width:60px">必填</th><th>说明</th></tr></thead><tbody>' +
              d.params.map(function (p) {
                return '<tr><td class="mono"><strong>' + u.esc(p.name) + '</strong></td><td>' + (p.req ? '<span class="badge badge-danger">是</span>' : '<span class="badge badge-gray">否</span>') + '</td><td class="text-sm">' + u.esc(p.desc) + '</td></tr>';
              }).join('') +
              '</tbody></table></div>' +
            '<div class="doc-section"><div class="doc-section-title">返回示例</div>' +
              '<pre class="doc-code-block">' + u.esc(d.ret) + '</pre></div>' +
          '</div></div>';
      });
      html += '</div>';
    });

    main.innerHTML = html;

    // 绑定复制链接
    main.querySelectorAll('.doc-copy-btn').forEach(function (btn) {
      btn.onclick = function () {
        var url = btn.getAttribute('data-url');
        if (navigator.clipboard) {
          navigator.clipboard.writeText(url).then(function () { JM.Toast.success('链接已复制'); });
        } else {
          var ta = document.createElement('textarea'); ta.value = url; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
          JM.Toast.success('链接已复制');
        }
      };
    });

    // 绑定展开/收起
    main.querySelectorAll('.doc-item-head').forEach(function (head) {
      head.onclick = function (e) {
        if (e.target.classList.contains('doc-copy-btn')) return;
        var item = head.parentElement;
        item.classList.toggle('expanded');
      };
    });
  }

  /* -------------------- 共享：应用选择器 -------------------- */
  function appPickerHTML(list, cur) {
    return '<select class="form-control" id="appPick" style="max-width:320px">' +
      list.map(function (a) { return '<option value="' + u.escAttr(a.appid) + '"' + (a.appid === cur ? ' selected' : '') + '>' + u.esc(a.name) + ' (' + u.esc(a.appid) + ')</option>'; }).join('') + '</select>';
  }
  function bindAppPicker(cb) {
    var sel = document.getElementById('appPick');
    if (sel) sel.onchange = function () { window.__appid = this.value; cb(this.value); };
  }
  function fetchSecretKey(appid) {
    return JM.Dev.getConfig(appid).then(function (res) { return res.data.secret_key; });
  }

  /* ==================== 文档管理 (doc/) ==================== */
  function renderDoc() {
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>文档管理</h1><div class="sub">应用接口文档的增删改查</div></div>' + appPickerHTML(list, cur) + '</div><div id="docBody"><div class="spinner"></div></div>';
      bindAppPicker(loadDoc);
      loadDoc(cur);
    });
  }
  function loadDoc(appid) {
    var body = document.getElementById('docBody');
    body.innerHTML = '<div class="spinner"></div>';
    JM.Dev.Doc.list(appid).then(function (res) {
      var list = (res.data && res.data.list) || [];
      body.innerHTML =
        '<div class="card mb-2"><div class="flex justify-between items-center"><h3 style="margin:0">文档列表 (' + list.length + ')</h3><div class="gap-1 flex"><button class="btn btn-primary btn-sm" id="docCreate">+ 新建</button><button class="btn btn-danger btn-sm" id="docBatchDel">清空全部</button></div></div></div>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>标题</th><th>内容</th><th>创建时间</th><th>更新时间</th><th>操作</th></tr></thead><tbody>' +
        (list.length ? list.map(function (d) { return '<tr><td><strong>' + u.esc(d.title) + '</strong></td><td class="text-sm text-muted" style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">' + u.esc(d.content) + '</td><td class="text-sm">' + u.formatDate(d.time) + '</td><td class="text-sm">' + u.formatDate(d.modify) + '</td><td class="nowrap"><button class="btn btn-outline btn-sm" data-dedit="' + d.id + '" data-t="' + u.escAttr(d.title) + '" data-c="' + u.escAttr(d.content) + '">编辑</button> <button class="btn btn-danger btn-sm" data-ddel="' + d.id + '">删除</button></td></tr>'; }).join('') : '<tr><td colspan="5"><div class="empty"><div class="ico">📄</div><p>暂无文档</p></div></td></tr>') + '</tbody></table></div>';
      document.getElementById('docCreate').onclick = function () { docEdit(appid, null); };
      document.getElementById('docBatchDel').onclick = function () { docBatchDel(appid); };
      body.querySelectorAll('[data-dedit]').forEach(function (b) { b.onclick = function () { docEdit(appid, { id: b.getAttribute('data-dedit'), title: b.getAttribute('data-t'), content: b.getAttribute('data-c') }); }; });
      body.querySelectorAll('[data-ddel]').forEach(function (b) { b.onclick = function () { docDel(appid, b.getAttribute('data-ddel')); }; });
    });
  }
  function docEdit(appid, doc) {
    var isNew = !doc;
    JM.Modal.open({
      title: isNew ? '新建文档' : '编辑文档',
      body: '<div class="form-group"><label class="form-label">标题 <span class="req">*</span></label><input class="form-control" id="docTitle" value="' + (doc ? u.escAttr(doc.title) : '') + '"></div><div class="form-group"><label class="form-label">内容 <span class="req">*</span></label><textarea class="form-control" id="docContent" style="min-height:160px">' + (doc ? u.esc(doc.content) : '') + '</textarea></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '保存', cls: 'btn-primary', onClick: function (ov) {
          var t = ov.querySelector('#docTitle').value.trim(), c = ov.querySelector('#docContent').value.trim();
          if (!t || !c) { JM.Toast.warn('请填写标题和内容'); return; }
          var p = isNew ? JM.Dev.Doc.create(appid, t, c) : JM.Dev.Doc.modify(appid, doc.id, t, c);
          p.then(function () { ov.remove(); JM.Toast.success('已保存'); loadDoc(appid); });
        } }
      ]
    });
  }
  function docDel(appid, id) {
    JM.Modal.confirm('确定删除该文档吗？', function () {
      JM.Loader.show();
      fetchSecretKey(appid).then(function (key) {
        return JM.Dev.Doc.del(appid, id, key);
      }).then(function () { JM.Toast.success('已删除'); loadDoc(appid); }).finally(function () { JM.Loader.hide(); });
    });
  }
  function docBatchDel(appid) {
    JM.Modal.confirm('确定清空该应用全部文档吗？此操作不可恢复！', function () {
      JM.Loader.show();
      fetchSecretKey(appid).then(function (key) { return JM.Dev.Doc.batchDel(appid, key); })
        .then(function (res) { JM.Toast.success(res.msg || '已清空'); loadDoc(appid); }).finally(function () { JM.Loader.hide(); });
    });
  }

  /* ==================== 反馈管理 (feedback/) ==================== */
  function renderFeedback() {
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>反馈管理</h1><div class="sub">查看用户反馈并回复</div></div>' + appPickerHTML(list, cur) + '</div><div id="fbBody"><div class="spinner"></div></div>';
      bindAppPicker(loadFeedback);
      loadFeedback(cur);
    });
  }
  function loadFeedback(appid) {
    var body = document.getElementById('fbBody');
    body.innerHTML = '<div class="spinner"></div>';
    JM.Dev.Feedback.list(appid).then(function (res) {
      var list = (res.data && res.data.list) || [];
      body.innerHTML =
        '<div class="card mb-2"><div class="flex justify-between items-center"><h3 style="margin:0">反馈列表 (' + list.length + ')</h3><button class="btn btn-danger btn-sm" id="fbBatchDel">清空全部</button></div></div>' +
        (list.length ? '<div class="gap-2 flex-wrap">' + list.map(function (f) {
          var st = Number(f.status) === 1 ? '<span class="badge badge-green">已回复</span>' : '<span class="badge badge-warn">待处理</span>';
          return '<div class="card" style="width:100%"><div class="flex justify-between items-center mb-1"><div><strong>' + u.esc(f.user) + '</strong> ' + st + '</div><div class="text-sm text-muted">' + u.formatDate(f.time) + '</div></div><p style="margin:0 0 8px">' + u.esc(f.content) + '</p>' + (f.reply ? '<div class="alert alert-success" style="margin:0 0 8px;padding:8px 12px"><strong>回复：</strong>' + u.esc(f.reply) + '</div>' : '') + '<div class="gap-1 flex"><button class="btn btn-outline btn-sm" data-fbrep="' + f.id + '">回复</button><button class="btn btn-danger btn-sm" data-fbdel="' + f.id + '">删除</button></div></div>';
        }).join('') + '</div>' : '<div class="empty"><div class="ico">💬</div><p>暂无反馈</p></div>');
      var bd = document.getElementById('fbBatchDel'); if (bd) bd.onclick = function () { fbBatchDel(appid); };
      body.querySelectorAll('[data-fbrep]').forEach(function (b) { b.onclick = function () { fbReply(appid, b.getAttribute('data-fbrep')); }; });
      body.querySelectorAll('[data-fbdel]').forEach(function (b) { b.onclick = function () { fbDel(appid, b.getAttribute('data-fbdel')); }; });
    });
  }
  function fbReply(appid, id) {
    JM.Modal.open({
      title: '回复反馈',
      body: '<div class="form-group"><label class="form-label">回复内容 <span class="req">*</span></label><textarea class="form-control" id="fbReplyTxt"></textarea></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '回复', cls: 'btn-primary', onClick: function (ov) {
          var r = ov.querySelector('#fbReplyTxt').value.trim();
          if (!r) { JM.Toast.warn('请输入回复内容'); return; }
          JM.Dev.Feedback.reply(appid, id, r).then(function () { ov.remove(); JM.Toast.success('已回复'); loadFeedback(appid); });
        } }
      ]
    });
  }
  function fbDel(appid, id) {
    JM.Modal.confirm('确定删除该反馈吗？', function () {
      JM.Loader.show();
      fetchSecretKey(appid).then(function (key) { return JM.Dev.Feedback.del(appid, id, key); })
        .then(function () { JM.Toast.success('已删除'); loadFeedback(appid); }).finally(function () { JM.Loader.hide(); });
    });
  }
  function fbBatchDel(appid) {
    JM.Modal.confirm('确定清空全部反馈吗？此操作不可恢复！', function () {
      JM.Loader.show();
      fetchSecretKey(appid).then(function (key) { return JM.Dev.Feedback.batchDel(appid, key); })
        .then(function (res) { JM.Toast.success(res.msg || '已清空'); loadFeedback(appid); }).finally(function () { JM.Loader.hide(); });
    });
  }

  /* ==================== 聊天管理 (chat/) ==================== */
  function renderChat() {
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>聊天管理</h1><div class="sub">聊天室消息、AI 词库与发言</div></div>' + appPickerHTML(list, cur) + '</div>' +
        '<div class="tab-bar"><button class="active" data-ct="msg">聊天消息</button><button data-ct="lex">AI 词库</button><button data-ct="send">发言测试</button></div><div id="chatBody"><div class="spinner"></div></div>';
      var tab = 'msg';
      function loadTab() {
        document.querySelectorAll('.tab-bar button').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-ct') === tab); });
        if (tab === 'msg') chatMsg(cur); else if (tab === 'lex') chatLex(cur); else chatSend(cur);
      }
      document.querySelectorAll('.tab-bar button').forEach(function (b) { b.onclick = function () { tab = b.getAttribute('data-ct'); loadTab(); }; });
      bindAppPicker(function (v) { cur = v; loadTab(); });
      loadTab();
    });
  }
  function chatMsg(appid) {
    var body = document.getElementById('chatBody');
    body.innerHTML = '<div class="card"><div class="card-header"><h3>最近聊天消息</h3><button class="btn btn-primary btn-sm" id="chatRefresh">刷新</button></div><div id="msgList"><div class="spinner"></div></div></div>';
    document.getElementById('chatRefresh').onclick = function () { chatMsg(appid); };
    JM.Dev.Chat.getList(appid).then(function (res) {
      var list = res.data || [];
      var box = document.getElementById('msgList');
      if (!list.length) { u.emptyState(box, '暂无聊天消息', '💭'); return; }
      box.innerHTML = '<div class="table-wrap"><table class="data-table"><thead><tr><th>用户</th><th>内容</th><th>身份</th><th>时间</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (m) { return '<tr><td><strong>' + u.esc(m.user) + '</strong></td><td>' + u.esc(m.content) + '</td><td>' + (Number(m.is_admin) === 1 ? '<span class="badge badge-vip">管理员</span>' : '<span class="badge badge-gray">用户</span>') + '</td><td class="text-sm">' + u.formatDate(m.create_time) + '</td><td><button class="btn btn-danger btn-sm" data-cdel="' + u.escAttr(m.id) + '">删除</button></td></tr>'; }).join('') + '</tbody></table></div>';
      box.querySelectorAll('[data-cdel]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该消息吗？', function () { JM.Dev.Chat.del(appid, b.getAttribute('data-cdel')).then(function () { JM.Toast.success('已删除'); chatMsg(appid); }); }); }; });
    });
  }
  function chatLex(appid) {
    var body = document.getElementById('chatBody');
    body.innerHTML = '<div class="card mb-2"><div class="card-header"><h3>添加 AI 词库</h3></div><div class="form-group"><label class="form-label">问题</label><input class="form-control" id="lexQ"></div><div class="form-group"><label class="form-label">回答</label><textarea class="form-control" id="lexA"></textarea></div><button class="btn btn-primary" id="lexAdd">添加</button></div><div class="card"><div class="card-header"><h3>词库列表</h3></div><div id="lexList"><div class="spinner"></div></div></div>';
    document.getElementById('lexAdd').onclick = function () {
      var q = document.getElementById('lexQ').value.trim(), a = document.getElementById('lexA').value.trim();
      if (!q || !a) { JM.Toast.warn('请填写问题和回答'); return; }
      JM.Dev.Chat.lexiconAdd(appid, q, a).then(function () { JM.Toast.success('已添加'); chatLex(appid); });
    };
    JM.Dev.Chat.lexiconList(appid).then(function (res) {
      var list = res.data || [];
      var box = document.getElementById('lexList');
      if (!list.length) { u.emptyState(box, '暂无词库', '🤖'); return; }
      box.innerHTML = '<div class="table-wrap"><table class="data-table"><thead><tr><th>问题</th><th>回答</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (l) { return '<tr><td>' + u.esc(l.question) + '</td><td class="text-sm">' + u.esc(l.answer) + '</td><td><button class="btn btn-danger btn-sm" data-lexdel-q="' + u.escAttr(l.question) + '" data-lexdel-a="' + u.escAttr(l.answer) + '">删除</button></td></tr>'; }).join('') + '</tbody></table></div>';
      box.querySelectorAll('[data-lexdel-q]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该词库吗？', function () { JM.Dev.Chat.lexiconDel(appid, b.getAttribute('data-lexdel-q'), b.getAttribute('data-lexdel-a')).then(function () { JM.Toast.success('已删除'); chatLex(appid); }); }); }; });
    });
  }
  function chatSend(appid) {
    var body = document.getElementById('chatBody');
    body.innerHTML = '<div class="card"><div class="card-header"><h3>管理员发言测试</h3></div><div class="alert alert-info">以管理员身份在聊天室发言（需开发者凭据）</div><div class="form-group"><label class="form-label">发言内容</label><textarea class="form-control" id="sendContent"></textarea></div><button class="btn btn-primary" id="sendBtn">发送</button></div>';
    document.getElementById('sendBtn').onclick = function () {
      var c = document.getElementById('sendContent').value.trim();
      if (!c) { JM.Toast.warn('请输入内容'); return; }
      // 以开发者身份发言 mods=admin
      JM.Dev.Chat.send(appid, dev.user, dev.pass, c, 'admin').then(function () { JM.Toast.success('发言成功'); document.getElementById('sendContent').value = ''; });
    };
  }

  /* ==================== 盲盒管理 (blindbox/) ==================== */
  function renderBlindbox() {
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>盲盒管理</h1><div class="sub">投放与抽取盲盒（应用用户操作）</div></div>' + appPickerHTML(list, cur) + '</div>' +
        '<div class="tab-bar"><button class="active" data-bt="add">投放盲盒</button><button data-bt="get">抽取盲盒</button></div><div id="bbBody"></div>';
      var tab = 'add';
      function loadTab() {
        document.querySelectorAll('.tab-bar button').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-bt') === tab); });
        if (tab === 'add') bbAdd(cur); else bbGet(cur);
      }
      document.querySelectorAll('.tab-bar button').forEach(function (b) { b.onclick = function () { tab = b.getAttribute('data-bt'); loadTab(); }; });
      bindAppPicker(function (v) { cur = v; loadTab(); });
      loadTab();
    });
  }
  function bbAdd(appid) {
    var body = document.getElementById('bbBody');
    body.innerHTML = '<div class="card"><div class="card-header"><h3>投放盲盒</h3></div><div class="alert alert-warn">投放盲盒需消耗应用用户 100 金币，请输入应用用户账号</div>' +
      '<div class="form-row"><div class="form-group"><label class="form-label">应用用户账号</label><input class="form-control" id="bbUser"></div><div class="form-group"><label class="form-label">应用用户密码</label><input class="form-control" type="password" id="bbPass"></div></div>' +
      '<div class="form-row"><div class="form-group"><label class="form-label">性别 (0女/1男)</label><select class="form-control" id="bbSex"><option value="0">女</option><option value="1">男</option></select></div><div class="form-group"><label class="form-label">昵称</label><input class="form-control" id="bbName"></div></div>' +
      '<div class="form-group"><label class="form-label">头像URL</label><div class="input-group"><input class="form-control" id="bbPortrait" placeholder="可上传图片或填URL"><input class="form-control" type="file" id="bbFile" accept="image/*" style="max-width:200px"></div></div>' +
      '<div class="form-group"><label class="form-label">简介</label><textarea class="form-control" id="bbIntroduce"></textarea></div>' +
      '<div class="form-group"><label class="form-label">联系方式</label><input class="form-control" id="bbContact"></div>' +
      '<button class="btn btn-primary" id="bbAddBtn">投放（-100金币）</button></div>';
    document.getElementById('bbFile').onchange = function () {
      var f = this.files[0]; if (!f) return;
      var fd = new FormData(); fd.append('file', f);
      JM.Dev.Blindbox.upload(fd).then(function (res) { document.getElementById('bbPortrait').value = res.data.url; JM.Toast.success('图片已上传'); });
    };
    document.getElementById('bbAddBtn').onclick = function () {
      var user = document.getElementById('bbUser').value.trim(), pass = document.getElementById('bbPass').value;
      if (!user || !pass) { JM.Toast.warn('请填写应用用户账号密码'); return; }
      var p = { sex: document.getElementById('bbSex').value, name: document.getElementById('bbName').value.trim(), portrait: document.getElementById('bbPortrait').value.trim(), introduce: document.getElementById('bbIntroduce').value.trim(), contact: document.getElementById('bbContact').value.trim() };
      JM.Dev.Blindbox.add(appid, user, pass, p).then(function () { JM.Toast.success('投放成功'); });
    };
  }
  function bbGet(appid) {
    var body = document.getElementById('bbBody');
    body.innerHTML = '<div class="card"><div class="card-header"><h3>抽取盲盒</h3></div><div class="alert alert-info">抽取盲盒需消耗应用用户 100 金币</div>' +
      '<div class="form-row"><div class="form-group"><label class="form-label">应用用户账号</label><input class="form-control" id="gbUser"></div><div class="form-group"><label class="form-label">应用用户密码</label><input class="form-control" type="password" id="gbPass"></div></div>' +
      '<div class="form-group"><label class="form-label">性别 (0女/1男)</label><select class="form-control" id="gbSex"><option value="0">女</option><option value="1">男</option></select></div>' +
      '<button class="btn btn-primary" id="gbBtn">抽取（-100金币）</button><div id="gbResult" class="mt-2"></div></div>';
    document.getElementById('gbBtn').onclick = function () {
      var user = document.getElementById('gbUser').value.trim(), pass = document.getElementById('gbPass').value;
      if (!user || !pass) { JM.Toast.warn('请填写应用用户账号密码'); return; }
      var sex = document.getElementById('gbSex').value;
      JM.Dev.Blindbox.get(appid, user, pass, sex).then(function (res) {
        var d = res.data;
        document.getElementById('gbResult').innerHTML = '<div class="alert alert-success"><strong>恭喜抽中：</strong>' + u.esc(d.name) + '<br>简介：' + u.esc(d.introduce) + '<br>联系方式：' + u.esc(d.contact) + '</div>';
      });
    };
  }

  /* ==================== IMEI 管理 (admin/imei_*) ==================== */
  function renderImei() {
    main.innerHTML = '<div class="spinner"></div>';
    JM.Dev.apiList().then(function (res) {
      var list = (res.data && res.data.list) || [];
      if (!list.length) { u.emptyState(main, '请先创建应用', '📦'); return; }
      var cur = window.__appid || list[0].appid;
      main.innerHTML = '<div class="page-head"><div><h1>IMEI 管理</h1><div class="sub">设备黑名单管理</div></div>' + appPickerHTML(list, cur) + '</div><div id="imeiBody"><div class="spinner"></div></div>';
      bindAppPicker(loadImei);
      loadImei(cur);
    });
  }
  function loadImei(appid) {
    var body = document.getElementById('imeiBody');
    body.innerHTML = '<div class="spinner"></div>';
    JM.Dev.Imei.list(appid).then(function (res) {
      var list = res.data || [];
      body.innerHTML =
        '<div class="card mb-2"><div class="card-header"><h3>添加 IMEI</h3></div><div class="input-group"><input class="form-control" id="imeiInput" placeholder="输入 IMEI 号码"><button class="btn btn-primary" id="imeiAddBtn">添加</button></div></div>' +
        '<div class="card"><div class="card-header"><h3>IMEI 列表 (' + list.length + ')</h3><button class="btn btn-danger btn-sm" id="imeiClear">清空全部</button></div>' +
        (list.length ? '<div class="table-wrap"><table class="data-table"><thead><tr><th>IMEI</th><th>添加时间</th></tr></thead><tbody>' + list.map(function (m) { return '<tr><td class="mono">' + u.esc(m.imei) + '</td><td class="text-sm">' + u.formatDate(m.create_time) + '</td></tr>'; }).join('') + '</tbody></table></div>' : '<div class="empty"><div class="ico">📱</div><p>暂无 IMEI 记录</p></div>') + '</div>';
      document.getElementById('imeiAddBtn').onclick = function () {
        var v = document.getElementById('imeiInput').value.trim();
        if (!v) { JM.Toast.warn('请输入 IMEI'); return; }
        JM.Dev.Imei.add(appid, v).then(function () { JM.Toast.success('已添加'); loadImei(appid); });
      };
      var clr = document.getElementById('imeiClear'); if (clr) clr.onclick = function () { JM.Modal.confirm('确定清空全部 IMEI 吗？', function () { JM.Dev.Imei.clear(appid).then(function () { JM.Toast.success('已清空'); loadImei(appid); }); }); };
    });
  }

  init();
})();
