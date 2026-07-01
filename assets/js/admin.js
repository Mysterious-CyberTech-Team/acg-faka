/* ==========================================================================
   简墨 API 平台 - 管理后台逻辑 (admin.js)
   ========================================================================== */
(function () {
  'use strict';
  var JM = window.JM, u = JM.util;
  var SK = JM_CONFIG.STORAGE_KEY_ADMIN;
  var main = document.getElementById('appMain');
  var authView = document.getElementById('authView');
  var appView = document.getElementById('appView');
  var admin = null;

  function init() {
    bindNav();
    bindAuth();
    admin = JM.Session.get(SK);
    if (admin && admin.user && admin.pass) showApp();
    else showAuth();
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

  function bindNav() {
    var t = document.getElementById('navToggle'), n = document.getElementById('mainNav');
    if (t) t.onclick = function () { n.classList.toggle('open'); };
    var lo = document.getElementById('navLogout');
    if (lo) lo.onclick = function (e) { e.preventDefault(); logout(); };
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
      overview: renderOverview, online: renderOnline, logs: renderLogs,
      devs: renderDevs, orders: renderOrders, boutique: renderBoutique,
      example: renderExample, source: renderSource, links: renderLinks,
      config: renderConfig, update: renderUpdate
    };
    (map[page] || renderOverview)();
  }

  function logout() {
    JM.Modal.confirm('确定退出管理后台吗？', function () { JM.Session.clear(SK); admin = null; showAuth(); }, { okText: '退出' });
  }

  function bindAuth() {
    // 密码可见切换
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

    document.getElementById('loginForm').onsubmit = function (e) {
      e.preventDefault();
      var f = new FormData(e.target);
      var user = (f.get('user') || '').trim();
      var pass = (f.get('pass') || '').trim();
      if (!user || !pass) { JM.Toast.warn('请输入账号和密码'); return; }
      var btn = e.target.querySelector('button[type=submit]');
      btn.disabled = true; btn.textContent = '登录中...';
      JM.Admin.login(f.get('user'), f.get('pass')).then(function (res) {
        var info = res.data || {};
        // 检测是否需要强制修改密码(默认密码登录)
        if (info.must_change_pass) {
          JM.Session.set(SK, { user: f.get('user'), pass: f.get('pass'), info: info });
          admin = JM.Session.get(SK);
          showApp();
          JM.Toast.warn('首次登录请修改默认密码');
          setTimeout(function () { forceChangePass(); }, 300);
        } else {
          JM.Session.set(SK, { user: f.get('user'), pass: f.get('pass'), info: info });
          admin = JM.Session.get(SK);
          JM.Toast.success('登录成功，欢迎进入管理后台');
          showApp();
        }
      }).catch(function () {}).finally(function () { btn.disabled = false; btn.textContent = '登录后台'; });
    };
  }

  /* -------------------- 强制修改密码 -------------------- */
  function forceChangePass() {
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.style.zIndex = '2000';
    overlay.innerHTML =
      '<div class="modal" style="max-width:440px">' +
        '<div class="modal-head"><h3>修改默认密码</h3></div>' +
        '<div class="modal-body">' +
          '<div class="alert alert-warn" style="margin-bottom:16px">检测到您正在使用默认密码 <b>admin123</b>，为保障安全请先修改密码。</div>' +
          '<div class="form-group">' +
            '<label class="form-label">新密码 <span class="req">*</span></label>' +
            '<div class="pwd-wrap">' +
              '<input class="form-control" type="password" id="fcNewPass" placeholder="6-30位字母数字" autocomplete="new-password">' +
              '<button type="button" class="pwd-toggle" tabindex="-1">' +
                '<svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>' +
                '<svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>' +
              '</button>' +
            '</div>' +
            '<p class="field-msg">6-30位，支持字母、数字、点、下划线</p>' +
          '</div>' +
          '<div class="form-group">' +
            '<label class="form-label">确认新密码 <span class="req">*</span></label>' +
            '<input class="form-control" type="password" id="fcNewPass2" placeholder="再次输入新密码" autocomplete="new-password">' +
            '<p class="field-msg">两次输入必须一致</p>' +
          '</div>' +
        '</div>' +
        '<div class="modal-foot" style="display:flex;gap:12px;justify-content:flex-end">' +
          '<button class="btn btn-primary" id="fcSubmit" disabled>确认修改</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    var np = overlay.querySelector('#fcNewPass');
    var np2 = overlay.querySelector('#fcNewPass2');
    var submit = overlay.querySelector('#fcSubmit');

    // 密码可见切换
    overlay.querySelector('.pwd-toggle').onclick = function () {
      var show = np.type === 'password';
      np.type = show ? 'text' : 'password';
      this.parentElement.classList.toggle('show', show);
    };

    function validate() {
      var p1 = np.value, p2 = np2.value;
      var ok = p1.length >= 6 && p1.length <= 30 && p1 === p2;
      submit.disabled = !ok;
      return ok;
    }
    np.oninput = validate;
    np2.oninput = validate;

    submit.onclick = function () {
      if (!validate()) { JM.Toast.warn('两次密码不一致或格式不正确'); return; }
      submit.disabled = true; submit.textContent = '修改中...';
      JM.Admin.modifyPass(admin.user, admin.pass, np.value).then(function () {
        admin.pass = np.value;
        JM.Session.set(SK, admin);
        overlay.remove();
        JM.Toast.success('密码修改成功，请牢记新密码');
      }).catch(function (err) {
        submit.disabled = false; submit.textContent = '确认修改';
        JM.Toast.error((err && err.msg) || '密码修改失败');
      });
    };
  }

  /* -------------------- 辅助 -------------------- */
  function statCard(icon, value, label) {
    return '<div class="stat-card"><div class="stat-icon">' + icon + '</div><div class="stat-value">' + u.esc(value) + '</div><div class="stat-label">' + u.esc(label) + '</div></div>';
  }
  function head(title, sub) { return '<div class="page-head"><div><h1>' + u.esc(title) + '</h1>' + (sub ? '<div class="sub">' + u.esc(sub) + '</div>' : '') + '</div></div>'; }
  function copyText(t) {
    if (navigator.clipboard) { navigator.clipboard.writeText(t).then(function () { JM.Toast.success('已复制'); }); }
    else { var ta = document.createElement('textarea'); ta.value = t; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove(); JM.Toast.success('已复制'); }
  }

  /* ==================== 数据概览 ==================== */
  function renderOverview() {
    main.innerHTML = head('数据概览', '平台全局运营数据') + '<div class="spinner"></div>';
    JM.Admin.getStats().then(function (res) {
      var d = res.data;
      main.innerHTML = head('数据概览', '平台全局运营数据') +
        '<div class="stat-grid">' +
          statCard('👥', d.dev_total, '开发者总数') +
          statCard('🆕', d.dev_today, '今日新增开发者') +
          statCard('📦', d.api_total, 'API 应用总数') +
          statCard('🙋', d.user_total, '终端用户总数') +
        '</div><div class="stat-grid mt-2">' +
          statCard('⚡', d.user_today, '今日活跃用户') +
          statCard('🔑', d.card_total, '卡密总数') +
          statCard('💳', d.order_total, '订单总数') +
          statCard('💰', u.money(d.total_income), '总收入') +
        '</div>';
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载统计数据失败</div>'; });
  }

  /* ==================== 在线人数 ==================== */
  function renderOnline() {
    main.innerHTML = head('在线人数', '最近 5 分钟活跃统计') + '<div class="spinner"></div>';
    JM.Admin.onlineCount().then(function (res) {
      var d = res.data;
      main.innerHTML = head('在线人数') +
        '<div class="stat-grid">' +
          statCard('👨‍💻', d.dev_online, '开发者在线') +
          statCard('🙋', d.user_online, '用户在线') +
          statCard('🌐', d.total_online, '总在线') +
        '</div><div class="card mt-3"><div class="alert alert-info">统计口径为最近 5 分钟内有活跃记录的账号，数据实时刷新。</div></div>';
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  /* ==================== 开发者管理 ==================== */
  function renderDevs() {
    main.innerHTML = head('开发者管理', '查看与管理全部开发者') + '<div class="spinner"></div>';
    JM.Admin.devList().then(function (res) {
      var list = res.data || [];
      if (!list.length) { u.emptyState(main, '暂无开发者', '👥'); return; }
      main.innerHTML = head('开发者管理', '共 ' + list.length + ' 位开发者') +
        '<div class="card" style="padding:14px;margin-bottom:16px"><div class="input-group"><input class="form-control" id="devSearch" placeholder="搜索账号 / 昵称 / 邮箱"><button class="btn btn-primary" id="devSearchBtn">搜索</button></div></div>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>账号</th><th>昵称</th><th>邮箱</th><th>QQ</th><th>VIP到期</th><th>状态</th><th>金币</th><th>应用数</th><th>注册时间</th><th>操作</th></tr></thead><tbody id="devBody">' + devRows(list) + '</tbody></table></div>';
      bindDevActions();
      var filter = function () {
        var kw = document.getElementById('devSearch').value.trim().toLowerCase();
        var fl = kw ? list.filter(function (x) { return (x.user + x.nickname + x.email).toLowerCase().indexOf(kw) > -1; }) : list;
        document.getElementById('devBody').innerHTML = devRows(fl);
        bindDevActions();
      };
      document.getElementById('devSearchBtn').onclick = filter;
      document.getElementById('devSearch').onkeydown = function (e) { if (e.key === 'Enter') filter(); };
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  function devRows(list) {
    return list.map(function (d) {
      var st = Number(d.status) === 1 ? '<span class="badge badge-green">正常</span>' : (Number(d.status) === 3 ? '<span class="badge badge-danger">封禁</span>' : '<span class="badge badge-gray">' + d.status + '</span>');
      var vip = d.viptime && (String(d.viptime).length > 10 ? new Date(String(d.viptime).replace(/-/g, '/')).getTime() > Date.now() : Number(d.viptime) * 1000 > Date.now());
      return '<tr><td><strong>' + u.esc(d.user) + '</strong></td><td>' + u.esc(d.nickname || '-') + '</td><td class="text-sm">' + u.esc(d.email || '-') + '</td><td>' + u.esc(d.QQ || '-') + '</td><td>' + (vip ? '<span class="badge badge-vip">' + u.formatDate(d.viptime) + '</span>' : '<span class="badge badge-gray">未开通</span>') + '</td><td>' + st + '</td><td>' + u.esc(d.money) + '</td><td>' + u.esc(d.api_count) + '</td><td class="text-sm">' + u.formatDate(d.zctime) + '</td>' +
        '<td class="nowrap"><button class="btn btn-outline btn-sm" data-edit="' + u.escAttr(d.user) + '">编辑</button> <button class="btn btn-outline btn-sm" data-vip="' + u.escAttr(d.user) + '">VIP</button> <button class="btn btn-danger btn-sm" data-ban="' + u.escAttr(d.user) + '">' + (Number(d.status) === 3 ? '解封' : '封禁') + '</button> <button class="btn btn-danger btn-sm" data-del="' + u.escAttr(d.user) + '">删除</button></td></tr>';
    }).join('');
  }

  function bindDevActions() {
    main.querySelectorAll('[data-edit]').forEach(function (b) { b.onclick = function () { editDev(b.getAttribute('data-edit')); }; });
    main.querySelectorAll('[data-vip]').forEach(function (b) { b.onclick = function () { setVip(b.getAttribute('data-vip')); }; });
    main.querySelectorAll('[data-ban]').forEach(function (b) { b.onclick = function () { banDev(b.getAttribute('data-ban'), b.textContent); }; });
    main.querySelectorAll('[data-del]').forEach(function (b) { b.onclick = function () { delDev(b.getAttribute('data-del')); }; });
  }

  function editDev(target) {
    JM.Modal.open({
      title: '编辑开发者 - ' + target, large: true,
      body: '<div class="form-row"><div class="form-group"><label class="form-label">昵称</label><input class="form-control" id="e_nickname"></div>' +
        '<div class="form-group"><label class="form-label">邮箱</label><input class="form-control" id="e_email"></div></div>' +
        '<div class="form-row"><div class="form-group"><label class="form-label">QQ</label><input class="form-control" id="e_QQ"></div>' +
        '<div class="form-group"><label class="form-label">金币</label><input class="form-control" id="e_money" type="number"></div></div>' +
        '<div class="form-row"><div class="form-group"><label class="form-label">VIP到期(如 2026-12-31)</label><input class="form-control" id="e_viptime"></div>' +
        '<div class="form-group"><label class="form-label">状态(1正常)</label><input class="form-control" id="e_status" type="number"></div></div>' +
        '<div class="form-group"><label class="form-label">API数量上限</label><input class="form-control" id="e_api_count" type="number"></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '保存', cls: 'btn-primary', onClick: function (ov) {
          var p = { target_user: target };
          ['nickname', 'email', 'QQ', 'money', 'viptime', 'status', 'api_count'].forEach(function (k) {
            var v = ov.querySelector('#e_' + k).value.trim();
            if (v !== '') p[k] = v;
          });
          JM.Admin.devEdit(p).then(function () { ov.remove(); JM.Toast.success('已保存'); renderDevs(); });
        } }
      ]
    });
  }

  function setVip(target) {
    JM.Modal.open({
      title: '修改 VIP - ' + target,
      body: '<div class="form-group"><label class="form-label">VIP 到期日期</label><input class="form-control" type="date" id="vipDate"></div><p class="form-hint">选择 VIP 到期日期</p>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '保存', cls: 'btn-primary', onClick: function (ov) {
          var v = ov.querySelector('#vipDate').value;
          if (!v) { JM.Toast.warn('请选择日期'); return; }
          JM.Admin.devVip(target, v).then(function () { ov.remove(); JM.Toast.success('VIP 已修改'); renderDevs(); });
        } }
      ]
    });
  }

  function banDev(target, label) {
    if (label === '解封') {
      JM.Modal.confirm('确定解封开发者「' + target + '」吗？', function () {
        JM.Admin.devBan(target, 2).then(function () { JM.Toast.success('已解封'); renderDevs(); });
      }, { okText: '解封' });
    } else {
      JM.Modal.open({
        title: '封禁开发者 - ' + target,
        body: '<div class="form-group"><label class="form-label">封禁天数</label><input class="form-control" type="number" id="banDays" value="7" min="1"></div>',
        buttons: [
          { text: '取消', cls: 'btn-outline' },
          { text: '封禁', cls: 'btn-danger', onClick: function (ov) {
            var days = parseInt(ov.querySelector('#banDays').value, 10);
            if (!days || days < 1) { JM.Toast.warn('请输入有效天数'); return; }
            JM.Admin.devBan(target, 1, days).then(function () { ov.remove(); JM.Toast.success('已封禁'); renderDevs(); });
          } }
        ]
      });
    }
  }

  function delDev(target) {
    JM.Modal.confirm('确定删除开发者「' + target + '」吗？此操作不可恢复！', function () {
      JM.Admin.devDelete(target).then(function () { JM.Toast.success('已删除'); renderDevs(); });
    });
  }

  /* ==================== 订单管理 ==================== */
  function renderOrders() {
    main.innerHTML = head('订单管理', '支付订单列表') + '<div class="spinner"></div>';
    var page = 1, limit = 20;
    function load() {
      JM.Admin.payOrderList(page, limit).then(function (res) {
        var d = res.data, list = d.list || [];
        if (!list.length) { u.emptyState(main, '暂无订单', '💳'); return; }
        main.innerHTML = head('订单管理', '共 ' + d.total + ' 笔订单') +
          '<div class="table-wrap"><table class="data-table"><thead><tr><th>订单号</th><th>用户</th><th>金额</th><th>状态</th><th>时间</th><th>操作</th></tr></thead><tbody>' +
          list.map(function (o) {
            var st = Number(o.status) === 1 ? '<span class="badge badge-green">已支付</span>' : '<span class="badge badge-gray">未支付</span>';
            return '<tr><td class="mono">' + u.esc(o.order_no || o.id) + '</td><td>' + u.esc(o.user || '-') + '</td><td>' + u.money(o.money) + '</td><td>' + st + '</td><td class="text-sm">' + u.formatDate(o.time || o.create_time) + '</td><td><button class="btn btn-danger btn-sm" data-odel="' + u.escAttr(o.id) + '">删除</button></td></tr>';
          }).join('') + '</tbody></table></div><div class="pager" id="orderPager"></div>';
        u.renderPager(document.getElementById('orderPager'), d.page, d.total, d.limit, function (p) { page = p; load(); });
        main.querySelectorAll('[data-odel]').forEach(function (b) { b.onclick = function () { delOrder(b.getAttribute('data-odel')); }; });
      }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
    }
    load();
  }
  function delOrder(id) {
    JM.Modal.confirm('确定删除该订单吗？', function () { JM.Admin.payOrderDelete(id).then(function () { JM.Toast.success('已删除'); renderOrders(); }); });
  }

  /* ==================== 精品管理 ==================== */
  function renderBoutique() {
    main.innerHTML = head('精品管理') + '<div class="spinner"></div>';
    JM.Admin.boutiqueList().then(function (res) {
      var list = (res.data && res.data.list) || res.data || [];
      if (!Array.isArray(list)) list = [];
      if (!list.length) {
        main.innerHTML = head('精品管理', '管理精品推荐内容') + '<button class="btn btn-primary" id="addBoutique">+ 上传精品</button>' +
          '<div class="empty"><div class="ico">💎</div><p>暂无精品内容，点击上方按钮上传</p></div>';
        bindAddBoutique();
        return;
      }
      main.innerHTML = head('精品管理', '共 ' + list.length + ' 项') +
        '<button class="btn btn-primary mb-2" id="addBoutique">+ 上传精品</button>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>标题</th><th>内容</th><th>金币</th><th>时间</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (b) { return '<tr><td><strong>' + u.esc(b.title) + '</strong></td><td class="text-sm text-muted">' + u.esc(b.content) + '</td><td>' + u.esc(b.coin) + '</td><td class="text-sm">' + u.formatDate(b.create_time || b.time) + '</td><td><button class="btn btn-danger btn-sm" data-bdel="' + u.escAttr(b.id) + '">删除</button></td></tr>'; }).join('') + '</tbody></table></div>';
      bindAddBoutique();
      main.querySelectorAll('[data-bdel]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该精品吗？', function () { JM.Admin.boutiqueDelete(b.getAttribute('data-bdel')).then(function () { JM.Toast.success('已删除'); renderBoutique(); }); }); }; });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }
  function bindAddBoutique() {
    var b = document.getElementById('addBoutique');
    if (!b) return;
    b.onclick = function () {
      JM.Modal.open({
        title: '上传精品推荐', large: true,
        body: '<div class="form-group"><label class="form-label">标题 <span class="req">*</span></label><input class="form-control" id="b_title"></div>' +
          '<div class="form-group"><label class="form-label">内容 <span class="req">*</span></label><textarea class="form-control" id="b_content"></textarea></div>' +
          '<div class="form-group"><label class="form-label">金币</label><input class="form-control" type="number" id="b_coin" value="0"></div>' +
          '<div class="form-group"><label class="form-label">封面图片</label><input class="form-control" type="file" id="b_file" accept="image/*"></div>' +
          '<div class="form-group"><label class="form-label">附件文件</label><input class="form-control" type="file" id="b_file2"></div>',
        buttons: [
          { text: '取消', cls: 'btn-outline' },
          { text: '上传', cls: 'btn-primary', onClick: function (ov) {
            var fd = new FormData();
            fd.append('title', ov.querySelector('#b_title').value.trim());
            fd.append('content', ov.querySelector('#b_content').value.trim());
            fd.append('coin', ov.querySelector('#b_coin').value);
            var f1 = ov.querySelector('#b_file').files[0]; if (f1) fd.append('file', f1);
            var f2 = ov.querySelector('#b_file2').files[0]; if (f2) fd.append('file2', f2);
            if (!fd.get('title') || !fd.get('content')) { JM.Toast.warn('请填写标题和内容'); return; }
            JM.Admin.boutiqueUpload(fd).then(function () { ov.remove(); JM.Toast.success('上传成功'); renderBoutique(); });
          } }
        ]
      });
    };
  }

  /* ==================== 示例管理 ==================== */
  function renderExample() {
    main.innerHTML = head('对接示例管理') + '<div class="spinner"></div>';
    JM.Admin.exampleList().then(function (res) {
      var list = res.data || [];
      if (!list.length) {
        main.innerHTML = head('对接示例管理', '管理对接示例文件') + '<button class="btn btn-primary" id="addExample">+ 上传示例</button>' +
          '<div class="empty"><div class="ico">📄</div><p>暂无示例，点击上方按钮上传</p></div>';
        bindAddExample();
        return;
      }
      main.innerHTML = head('对接示例管理', '共 ' + list.length + ' 个') +
        '<button class="btn btn-primary mb-2" id="addExample">+ 上传示例</button>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>名称</th><th>类型</th><th>文件</th><th>时间</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (e) { return '<tr><td><strong>' + u.esc(e.name) + '</strong></td><td><span class="badge badge-info">' + u.esc(e.type) + '</span></td><td><a href="' + u.escAttr(e.file || e.url || '#') + '" target="_blank" class="text-sm">下载</a></td><td class="text-sm">' + u.formatDate(e.time) + '</td><td><button class="btn btn-danger btn-sm" data-edel="' + u.escAttr(e.id) + '">删除</button></td></tr>'; }).join('') + '</tbody></table></div>';
      bindAddExample();
      main.querySelectorAll('[data-edel]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该示例吗？', function () { JM.Admin.exampleDelete(b.getAttribute('data-edel')).then(function () { JM.Toast.success('已删除'); renderExample(); }); }); }; });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }
  function bindAddExample() {
    var b = document.getElementById('addExample');
    if (!b) return;
    b.onclick = function () {
      JM.Modal.open({
        title: '上传对接示例',
        body: '<div class="form-group"><label class="form-label">名称 <span class="req">*</span></label><input class="form-control" id="ex_name"></div>' +
          '<div class="form-group"><label class="form-label">类型 <span class="req">*</span></label><select class="form-control" id="ex_type"><option value="V3">V3</option><option value="V5">V5</option></select></div>' +
          '<div class="form-group"><label class="form-label">文件(.iApp) <span class="req">*</span></label><input class="form-control" type="file" id="ex_file"></div>',
        buttons: [
          { text: '取消', cls: 'btn-outline' },
          { text: '上传', cls: 'btn-primary', onClick: function (ov) {
            var fd = new FormData();
            fd.append('name', ov.querySelector('#ex_name').value.trim());
            fd.append('type', ov.querySelector('#ex_type').value);
            var f = ov.querySelector('#ex_file').files[0];
            if (!fd.get('name') || !f) { JM.Toast.warn('请填写名称并选择文件'); return; }
            fd.append('file', f);
            JM.Admin.exampleUpload(fd).then(function () { ov.remove(); JM.Toast.success('上传成功'); renderExample(); });
          } }
        ]
      });
    };
  }

  /* ==================== 资源审核 ==================== */
  function renderSource() {
    main.innerHTML = head('资源审核', '开发者提交的源码资源') + '<div class="spinner"></div>';
    JM.Admin.sourceList().then(function (res) {
      var list = (res.data && res.data.list) || res.data || [];
      if (!Array.isArray(list)) list = [];
      if (!list.length) { u.emptyState(main, '暂无资源提交', '🌐'); return; }
      var stMap = { 0: '<span class="badge badge-warn">待审核</span>', 1: '<span class="badge badge-green">已通过</span>', 2: '<span class="badge badge-danger">已拒绝</span>' };
      main.innerHTML = head('资源审核', '共 ' + list.length + ' 条') +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>名称</th><th>提交者</th><th>类型</th><th>状态</th><th>时间</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (s) {
          var acts = Number(s.status) === 0 ? '<button class="btn btn-primary btn-sm" data-adopt="' + u.escAttr(s.id) + '">通过</button> <button class="btn btn-danger btn-sm" data-reject="' + u.escAttr(s.id) + '">拒绝</button> ' : '';
          return '<tr><td><strong>' + u.esc(s.name) + '</strong></td><td>' + u.esc(s.user) + '</td><td>' + u.esc(s.type || '-') + '</td><td>' + (stMap[s.status] || '-') + '</td><td class="text-sm">' + u.formatDate(s.create_time) + '</td><td class="nowrap">' + acts + '<button class="btn btn-danger btn-sm" data-sdel="' + u.escAttr(s.id) + '">删除</button></td></tr>';
        }).join('') + '</tbody></table></div>';
      main.querySelectorAll('[data-adopt]').forEach(function (b) { b.onclick = function () { adoptSource(b.getAttribute('data-adopt')); }; });
      main.querySelectorAll('[data-reject]').forEach(function (b) { b.onclick = function () { rejectSource(b.getAttribute('data-reject')); }; });
      main.querySelectorAll('[data-sdel]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该资源吗？', function () { JM.Admin.sourceDelete(b.getAttribute('data-sdel')).then(function () { JM.Toast.success('已删除'); renderSource(); }); }); }; });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }
  function adoptSource(id) {
    JM.Modal.open({
      title: '审核通过',
      body: '<div class="form-group"><label class="form-label">赠送 VIP 天数 (可选)</label><input class="form-control" type="number" id="adoptNr" value="0" min="0"></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '通过', cls: 'btn-primary', onClick: function (ov) {
          var nr = parseInt(ov.querySelector('#adoptNr').value, 10) || 0;
          JM.Admin.sourceAdopt(id, nr).then(function (res) { ov.remove(); JM.Toast.success(res.msg || '已通过'); renderSource(); });
        } }
      ]
    });
  }
  function rejectSource(id) {
    JM.Modal.open({
      title: '审核拒绝',
      body: '<div class="form-group"><label class="form-label">拒绝原因</label><input class="form-control" id="rejectNr" placeholder="如：内容不符合规范"></div>',
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '拒绝', cls: 'btn-danger', onClick: function (ov) {
          JM.Admin.sourceReject(id, ov.querySelector('#rejectNr').value.trim()).then(function () { ov.remove(); JM.Toast.success('已拒绝'); renderSource(); });
        } }
      ]
    });
  }

  /* ==================== 友情链接 ==================== */
  function renderLinks() {
    main.innerHTML = head('友情链接') + '<div class="spinner"></div>';
    JM.Admin.friendLinkList().then(function (res) {
      var list = res.data || [];
      if (!list.length) {
        main.innerHTML = head('友情链接', '管理友情链接') + '<button class="btn btn-primary" id="addLink">+ 添加链接</button>' +
          '<div class="empty"><div class="ico">🔗</div><p>暂无友情链接，点击上方按钮添加</p></div>';
        bindAddLink();
        return;
      }
      main.innerHTML = head('友情链接', '共 ' + list.length + ' 条') +
        '<button class="btn btn-primary mb-2" id="addLink">+ 添加链接</button>' +
        '<div class="table-wrap"><table class="data-table"><thead><tr><th>名称</th><th>链接</th><th>操作</th></tr></thead><tbody>' +
        list.map(function (l) { return '<tr><td><strong>' + u.esc(l.title || l.name) + '</strong></td><td><a href="' + u.escAttr(l.url) + '" target="_blank" class="text-sm">' + u.esc(l.url) + '</a></td><td><button class="btn btn-danger btn-sm" data-ldel="' + u.escAttr(l.id) + '">删除</button></td></tr>'; }).join('') + '</tbody></table></div>';
      bindAddLink();
      main.querySelectorAll('[data-ldel]').forEach(function (b) { b.onclick = function () { JM.Modal.confirm('确定删除该链接吗？', function () { JM.Admin.friendLinkDelete(b.getAttribute('data-ldel')).then(function () { JM.Toast.success('已删除'); renderLinks(); }); }); }; });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }
  function bindAddLink() {
    var b = document.getElementById('addLink');
    if (!b) return;
    b.onclick = function () {
      JM.Modal.open({
        title: '添加友情链接',
        body: '<div class="form-group"><label class="form-label">名称 <span class="req">*</span></label><input class="form-control" id="l_title"></div><div class="form-group"><label class="form-label">链接 <span class="req">*</span></label><input class="form-control" id="l_url" placeholder="https://"></div>',
        buttons: [
          { text: '取消', cls: 'btn-outline' },
          { text: '添加', cls: 'btn-primary', onClick: function (ov) {
            var t = ov.querySelector('#l_title').value.trim(), url = ov.querySelector('#l_url').value.trim();
            if (!t || !url) { JM.Toast.warn('请填写完整'); return; }
            JM.Admin.friendLinkAdd({ title: t, url: url }).then(function () { ov.remove(); JM.Toast.success('已添加'); renderLinks(); });
          } }
        ]
      });
    };
  }

  /* ==================== 操作日志 ==================== */
  function renderLogs() {
    main.innerHTML = head('操作日志') + '<div class="spinner"></div>';
    var page = 1, limit = 20;
    function load() {
      JM.Admin.getLog(page, limit).then(function (res) {
        var d = res.data, list = d.list || [];
        if (!list.length) { u.emptyState(main, '暂无日志', '📋'); addClearBtn(); return; }
        main.innerHTML = head('操作日志', '共 ' + d.total + ' 条') +
          '<div class="table-wrap"><table class="data-table"><thead><tr><th>时间</th><th>操作者</th><th>动作</th><th>详情</th></tr></thead><tbody>' +
          list.map(function (l) { return '<tr><td class="text-sm nowrap">' + u.formatDate(l.time || l.create_time) + '</td><td>' + u.esc(l.user || l.admin || '-') + '</td><td><span class="badge badge-info">' + u.esc(l.action || l.title || '-') + '</span></td><td class="text-sm">' + u.esc(l.detail || l.content || '-') + '</td></tr>'; }).join('') + '</tbody></table></div><div class="pager" id="logPager"></div>';
        u.renderPager(document.getElementById('logPager'), d.page, d.total, d.limit, function (p) { page = p; load(); });
        addClearBtn();
      }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
    }
    load();
  }
  function addClearBtn() {
    var h = main.querySelector('.page-head');
    if (h) h.insertAdjacentHTML('beforeend', '<button class="btn btn-danger" id="clearLog">清空日志</button>');
    var b = document.getElementById('clearLog');
    if (b) b.onclick = function () { JM.Modal.confirm('确定清空全部操作日志吗？此操作不可恢复！', function () { JM.Admin.clearLog().then(function () { JM.Toast.success('已清空'); renderLogs(); }); }); };
  }

  /* ==================== 系统配置 ==================== */
  // 配置项中文标签和说明
  var CFG_META = {
    site_name:          { label: '站点名称',     desc: '显示在浏览器标题和首页',           type: 'text' },
    site_url:           { label: '站点地址',     desc: '网站根URL(含http://, 末尾加/)',    type: 'text' },
    reg_open:           { label: '开放注册',     desc: '是否允许新开发者注册 (1=开启 0=关闭)', type: 'switch' },
    yzm_open:           { label: '注册验证码',   desc: '开发者注册时是否需要邮箱验证码 (1=需要 0=不需要)', type: 'switch' },
    max_api_per_user:   { label: '每人应用上限', desc: '每个开发者最多可创建的API数量',     type: 'number' },
    default_reg_vip:    { label: '注册赠送VIP',  desc: '新注册开发者赠送的VIP天数',         type: 'number' },
    default_reg_coin:   { label: '注册赠送金币', desc: '新注册开发者赠送的金币数量',        type: 'number' },
    version:            { label: '系统版本',     desc: '当前系统版本号',                   type: 'text' },
    edition:            { label: '更新版本号',   desc: '最新更新包版本号',                 type: 'text' },
    update_link:        { label: '更新下载地址', desc: '更新包下载链接',                   type: 'text' },
    update_content:     { label: '更新内容',     desc: '更新公告内容(支持多行)',           type: 'textarea' },
    random_sentences:   { label: '随机一言',     desc: '首页随机显示的句子(一行一句)',     type: 'textarea' },
    pay_id:             { label: '支付商户ID',   desc: '易支付商户ID',                     type: 'text' },
    pay_key:            { label: '支付商户密钥', desc: '易支付商户密钥(请勿泄露)',         type: 'password' },
    pay_url:            { label: '支付接口地址', desc: '易支付网关地址(含http://)',        type: 'text' }
  };

  function renderConfig() {
    main.innerHTML = head('系统配置', '查看与修改系统配置项') + '<div class="spinner"></div>';
    JM.Admin.getConfig('').then(function (res) {
      var list = res.data || [];
      if (!Array.isArray(list)) list = [];

      // 按分组渲染配置项(用卡片形式, 每个配置项都有中文标签和说明)
      var groups = {
        '站点设置':   ['site_name', 'site_url'],
        '注册与用户': ['reg_open', 'yzm_open', 'max_api_per_user', 'default_reg_vip', 'default_reg_coin'],
        '版本与更新': ['version', 'edition', 'update_link', 'update_content'],
        '支付配置':   ['pay_id', 'pay_key', 'pay_url'],
        '其他':       ['random_sentences']
      };

      // 找出未分组的配置项
      var grouped = {};
      Object.values(groups).forEach(function (keys) { keys.forEach(function (k) { grouped[k] = true; }); });
      var others = list.filter(function (c) { return !grouped[c.key]; });

      var html = head('系统配置', '共 ' + list.length + ' 项配置');

      // 渲染每个分组
      Object.keys(groups).forEach(function (gname) {
        var items = groups[gname].map(function (key) {
          var cfg = list.find(function (c) { return c.key === key; });
          if (!cfg) return '';
          return cfgRow(cfg);
        }).join('');
        if (!items) return;
        html += '<div class="card mb-2"><div class="card-header"><h3>' + gname + '</h3></div><div class="cfg-list">' + items + '</div></div>';
      });

      // 渲染未分组的配置项
      if (others.length) {
        html += '<div class="card mb-2"><div class="card-header"><h3>其他配置</h3></div><div class="cfg-list">' +
          others.map(function (cfg) { return cfgRow(cfg); }).join('') + '</div></div>';
      }

      // 新增配置区域
      html += '<div class="card"><div class="card-header"><h3>自定义配置</h3></div>' +
        '<div class="form-row"><div class="form-group"><label class="form-label">配置键 (英文key)</label><input class="form-control" id="cfgKey" placeholder="如 my_custom_key"></div>' +
        '<div class="form-group"><label class="form-label">配置值</label><input class="form-control" id="cfgVal"></div></div>' +
        '<button class="btn btn-primary" id="saveCfg">保存配置</button></div>';

      main.innerHTML = html;

      // 绑定保存按钮
      document.getElementById('saveCfg').onclick = function () {
        var k = document.getElementById('cfgKey').value.trim(), v = document.getElementById('cfgVal').value;
        if (!k) { JM.Toast.warn('请填写配置键'); return; }
        JM.Admin.setConfig(k, v).then(function () { JM.Toast.success('已保存'); renderConfig(); });
      };

      // 绑定每个配置项的编辑/保存
      main.querySelectorAll('[data-cfg-edit]').forEach(function (btn) {
        btn.onclick = function () { editCfgRow(btn.getAttribute('data-cfg-edit'), list); };
      });
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  // 渲染单个配置项行
  function cfgRow(cfg) {
    var meta = CFG_META[cfg.key] || { label: cfg.key, desc: '', type: 'text' };
    var valDisplay = cfg.value;
    if (meta.type === 'switch') {
      valDisplay = Number(cfg.value) === 1 ? '<span class="badge badge-green">已开启</span>' : '<span class="badge badge-gray">已关闭</span>';
    } else if (meta.type === 'password' && cfg.value) {
      valDisplay = '<span class="mono">••••••••</span>';
    } else if (!cfg.value) {
      valDisplay = '<span class="text-muted">未设置</span>';
    }
    return '<div class="cfg-item">' +
      '<div class="cfg-info"><div class="cfg-label">' + u.esc(meta.label) + ' <code class="text-xs text-muted">' + u.esc(cfg.key) + '</code></div>' +
      '<div class="cfg-desc text-sm text-muted">' + u.esc(meta.desc || '') + '</div></div>' +
      '<div class="cfg-value">' + valDisplay + '</div>' +
      '<button class="btn btn-outline btn-sm" data-cfg-edit="' + u.escAttr(cfg.key) + '">修改</button>' +
      '</div>';
  }

  // 编辑配置项弹窗
  function editCfgRow(key, list) {
    var cfg = list.find(function (c) { return c.key === key; });
    if (!cfg) return;
    var meta = CFG_META[key] || { label: key, desc: '', type: 'text' };

    var inputHtml = '';
    if (meta.type === 'switch') {
      inputHtml = '<div class="form-group"><label class="switch"><input type="checkbox" id="cfgEditVal" ' + (Number(cfg.value) === 1 ? 'checked' : '') + '><span class="track"></span><span>开启</span></label></div>';
    } else if (meta.type === 'textarea') {
      inputHtml = '<div class="form-group"><label class="form-label">' + u.esc(meta.label) + '</label><textarea class="form-control" id="cfgEditVal" rows="4">' + u.esc(cfg.value || '') + '</textarea></div>';
    } else if (meta.type === 'number') {
      inputHtml = '<div class="form-group"><label class="form-label">' + u.esc(meta.label) + '</label><input class="form-control" type="number" id="cfgEditVal" value="' + u.escAttr(cfg.value || '0') + '"></div>';
    } else if (meta.type === 'password') {
      inputHtml = '<div class="form-group"><label class="form-label">' + u.esc(meta.label) + '</label><input class="form-control" type="password" id="cfgEditVal" value="' + u.escAttr(cfg.value || '') + '"></div>';
    } else {
      inputHtml = '<div class="form-group"><label class="form-label">' + u.esc(meta.label) + '</label><input class="form-control" id="cfgEditVal" value="' + u.escAttr(cfg.value || '') + '"></div>';
    }

    JM.Modal.open({
      title: '修改: ' + meta.label,
      body: '<p class="form-hint">' + u.esc(meta.desc || '') + '</p>' + inputHtml,
      buttons: [
        { text: '取消', cls: 'btn-outline' },
        { text: '保存', cls: 'btn-primary', onClick: function (ov) {
          var v = ov.querySelector('#cfgEditVal');
          var val;
          if (meta.type === 'switch') {
            val = v.checked ? '1' : '0';
          } else {
            val = v.value;
          }
          JM.Admin.setConfig(key, val).then(function () { ov.remove(); JM.Toast.success('已保存'); renderConfig(); });
        } }
      ]
    });
  }

  /* ==================== 更新公告 ==================== */
  function renderUpdate() {
    main.innerHTML = head('更新公告') + '<div class="spinner"></div>';
    JM.Admin.getUpdate().then(function (res) {
      var d = res.data || {};
      main.innerHTML = head('更新公告') +
        '<div class="card"><div class="form-group"><label class="form-label">版本号 <span class="req">*</span></label><input class="form-control" id="up_edition" value="' + u.escAttr(d.edition || '') + '"></div>' +
          '<div class="form-group"><label class="form-label">下载链接</label><input class="form-control" id="up_link" value="' + u.escAttr(d.link || '') + '"></div>' +
          '<div class="form-group"><label class="form-label">更新内容 <span class="req">*</span></label><textarea class="form-control" id="up_content">' + u.esc(d.content || '') + '</textarea></div>' +
          '<button class="btn btn-primary" id="saveUpdate">发布公告</button></div>';
      document.getElementById('saveUpdate').onclick = function () {
        var p = { edition: document.getElementById('up_edition').value.trim(), link: document.getElementById('up_link').value.trim(), content: document.getElementById('up_content').value.trim() };
        if (!p.edition || !p.content) { JM.Toast.warn('请填写版本号和更新内容'); return; }
        JM.Admin.setUpdate(p).then(function () { JM.Toast.success('公告已发布'); });
      };
    }).catch(function () { main.innerHTML = '<div class="alert alert-danger">加载失败</div>'; });
  }

  init();
})();
