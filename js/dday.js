/* ==========================================================================
   임대사업자 — 내 물건 과태료 D-Day 보드 (dday.php / main.php 공용)
   - dday.php : 물건 등록·수정·삭제, 자동 D-Day 계산, 완료 토글, JSON 백업/복원
   - main.php : 슬림 요약 위젯(#ddayMiniText) 갱신
   - 저장 위치: 브라우저 localStorage 'housRental_contracts_v1' (서버·로그인 없음)
   - 의존성 없음(바닐라 JS)
   ========================================================================== */
(function () {
  'use strict';

  var STORE_KEY = 'housRental_contracts_v1';
  var DAY = 86400000;

  function $(id) { return document.getElementById(id); }

  /* ---------- 저장소 ---------- */
  function emptyState() {
    return { version: 1, properties: [], globalDone: {} };
  }

  function newId() {
    return 'p' + Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
  }

  function digits(v) {
    if (v === null || v === undefined) return '';
    return String(v).replace(/[^0-9]/g, '');
  }

  function cleanDate(s) {
    if (typeof s !== 'string') return '';
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s.trim());
    if (!m) return '';
    var y = +m[1], mo = +m[2], d = +m[3];
    var dt = new Date(y, mo - 1, d);
    if (dt.getFullYear() !== y || dt.getMonth() !== mo - 1 || dt.getDate() !== d) return '';
    return m[1] + '-' + m[2] + '-' + m[3];
  }

  function normalizeProp(p) {
    if (!p || typeof p !== 'object') return null;
    var name = typeof p.name === 'string' ? p.name.trim() : '';
    var expiryDate = cleanDate(p.expiryDate);
    if (!name && !expiryDate) return null;
    return {
      id: (typeof p.id === 'string' && p.id) ? p.id : newId(),
      name: name || '내 물건',
      contractDate: cleanDate(p.contractDate),
      expiryDate: expiryDate,
      insuranceDate: cleanDate(p.insuranceDate),
      deposit: digits(p.deposit),
      rent: digits(p.rent),
      done: (p.done && typeof p.done === 'object') ? p.done : {}
    };
  }

  function normalizeState(data) {
    var st = emptyState();
    if (Array.isArray(data)) {
      st.properties = data.map(normalizeProp).filter(Boolean);
      return st;
    }
    if (data && typeof data === 'object') {
      if (Array.isArray(data.properties)) {
        st.properties = data.properties.map(normalizeProp).filter(Boolean);
      }
      if (data.globalDone && typeof data.globalDone === 'object') {
        st.globalDone = data.globalDone;
      }
    }
    return st;
  }

  function loadState() {
    try {
      var raw = window.localStorage.getItem(STORE_KEY);
      if (!raw) return emptyState();
      return normalizeState(JSON.parse(raw));
    } catch (e) {
      return emptyState();
    }
  }

  function saveState(st) {
    try {
      window.localStorage.setItem(STORE_KEY, JSON.stringify(st));
    } catch (e) {
      alert('저장 공간을 사용할 수 없어 기록을 저장하지 못했습니다.');
    }
  }

  function findProp(st, id) {
    for (var i = 0; i < st.properties.length; i++) {
      if (st.properties[i].id === id) return st.properties[i];
    }
    return null;
  }

  /* ---------- 날짜 계산 (로컬 자정 기준) ---------- */
  function parseYMD(s) {
    var c = cleanDate(s);
    if (!c) return null;
    var p = c.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2]);
  }

  function todayMid() {
    var n = new Date();
    return new Date(n.getFullYear(), n.getMonth(), n.getDate());
  }

  function addDays(d, n) {
    return new Date(d.getFullYear(), d.getMonth(), d.getDate() + n);
  }

  function pad2(n) { return (n < 10 ? '0' : '') + n; }
  function ymd(d) { return d.getFullYear() + '-' + pad2(d.getMonth() + 1) + '-' + pad2(d.getDate()); }
  function koDate(d) { return d.getFullYear() + '.' + (d.getMonth() + 1) + '.' + d.getDate(); }
  function diffDays(target, base) { return Math.round((target.getTime() - base.getTime()) / DAY); }

  function nextFeb10(today) {
    var y = today.getFullYear();
    var t = new Date(y, 1, 10);
    if (diffDays(t, today) < 0) t = new Date(y + 1, 1, 10);
    return t;
  }

  /* ---------- D-Day 항목 ---------- */
  function isDone(map, key, dateStr) {
    if (!map) return false;
    var v = map[key];
    if (v === true) return true;
    return v === dateStr;
  }

  function levelOf(days) {
    if (days <= 7) return 'red';       /* 지남 · 임박(D-7~0) */
    if (days <= 30) return 'orange';   /* 주의(D-30~8) */
    return 'blue';                     /* 여유 */
  }

  function dayText(days) {
    if (days < 0) return 'D+' + (-days) + ' 지남';
    if (days === 0) return 'D-Day';
    return 'D-' + days;
  }

  function buildTasks(prop, today) {
    var tasks = [];
    var exp = parseYMD(prop.expiryDate);
    if (exp) {
      var renew = addDays(exp, -60);
      tasks.push({
        key: 'renew', label: '재계약 협의',
        desc: '계약 만료 ' + koDate(exp) + ' → 60일 전까지 협의',
        target: renew, dateStr: ymd(renew)
      });
    }
    var con = parseYMD(prop.contractDate);
    if (con) {
      var chg = addDays(con, 30);
      tasks.push({
        key: 'change', label: '임대차 변경신고',
        desc: '계약 체결 ' + koDate(con) + ' → 30일 이내 마감',
        target: chg, dateStr: ymd(chg)
      });
    }
    var ins = parseYMD(prop.insuranceDate);
    if (ins) {
      tasks.push({
        key: 'insurance', label: '보증보험 갱신',
        desc: '보증보험 만료 ' + koDate(ins),
        target: ins, dateStr: ymd(ins)
      });
    }
    tasks.forEach(function (t) {
      t.days = diffDays(t.target, today);
      t.done = isDone(prop.done, t.key, t.dateStr);
      t.propId = prop.id;
      t.propName = prop.name;
    });
    return tasks;
  }

  function febTask(state, today) {
    var target = nextFeb10(today);
    var dateStr = ymd(target);
    return {
      key: 'feb', label: '2월 현황신고',
      desc: '매년 2월 10일까지',
      target: target, dateStr: dateStr,
      days: diffDays(target, today),
      done: isDone(state.globalDone, 'feb', dateStr),
      propId: '__global__',
      propName: '전체 물건 공통'
    };
  }

  /* ---------- 렌더링 ---------- */
  function esc(s) {
    return String(s === null || s === undefined ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function numberComma(n) {
    return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  function commaFromDigits(d) {
    var s = digits(d);
    return s ? numberComma(parseInt(s, 10)) : '';
  }

  function propMeta(prop) {
    var parts = [];
    var exp = parseYMD(prop.expiryDate);
    if (exp) parts.push('계약 만료 ' + koDate(exp));
    if (prop.deposit) parts.push('보증금 ' + numberComma(parseInt(prop.deposit, 10)) + '원');
    if (prop.rent) parts.push('월세 ' + numberComma(parseInt(prop.rent, 10)) + '원');
    return parts.join(' · ');
  }

  function taskItemHtml(t) {
    var lv = levelOf(t.days);
    var cls = 'dday-task lv-' + lv + (t.done ? ' is-done' : '');
    return '' +
      '<li class="' + cls + '">' +
        '<div class="dday-task-info">' +
          '<span class="dday-task-name">' + esc(t.label) + '</span>' +
          '<span class="dday-task-desc">' + esc(t.desc) + ' · 목표일 ' + koDate(t.target) + '</span>' +
        '</div>' +
        '<span class="dday-badge lv-' + lv + '">' + esc(dayText(t.days)) + '</span>' +
        '<label class="dday-done">' +
          '<input type="checkbox" class="dday-check" data-id="' + esc(t.propId) + '" data-task="' + esc(t.key) + '" data-date="' + esc(t.dateStr) + '"' + (t.done ? ' checked' : '') + '>' +
          '<span>완료</span>' +
        '</label>' +
      '</li>';
  }

  function propCardHtml(prop, today) {
    var tasks = buildTasks(prop, today);
    var meta = propMeta(prop);
    var body = tasks.length
      ? '<ul class="dday-tasks">' + tasks.map(taskItemHtml).join('') + '</ul>'
      : '<p class="dday-prop-nodate">계약 체결일·보증보험 만료일도 넣으면 더 많은 기한을 알려 드려요.</p>';
    return '' +
      '<section class="dday-prop" data-prop="' + esc(prop.id) + '">' +
        '<header class="dday-prop-head">' +
          '<div class="dday-prop-title">' +
            '<h4>' + esc(prop.name) + '</h4>' +
            (meta ? '<p class="dday-prop-meta">' + esc(meta) + '</p>' : '') +
          '</div>' +
          '<div class="dday-prop-btns">' +
            '<button type="button" class="dday-mini-btn" data-role="none" data-act="edit" data-id="' + esc(prop.id) + '">수정</button>' +
            '<button type="button" class="dday-mini-btn dday-del" data-role="none" data-act="del" data-id="' + esc(prop.id) + '">삭제</button>' +
          '</div>' +
        '</header>' +
        body +
      '</section>';
  }

  function febCardHtml(state, today) {
    var t = febTask(state, today);
    return '' +
      '<section class="dday-global">' +
        '<header class="dday-prop-head">' +
          '<div class="dday-prop-title">' +
            '<h4>2월 현황신고 · 전체 물건 공통</h4>' +
            '<p class="dday-prop-meta">매년 2월 10일 기준 · 가장 가까운 ' + koDate(t.target) + '</p>' +
          '</div>' +
        '</header>' +
        '<ul class="dday-tasks">' + taskItemHtml(t) + '</ul>' +
      '</section>';
  }

  function renderBoard(st) {
    var list = $('ddayList');
    if (!list) return;
    var today = todayMid();
    var empty = $('ddayEmpty');
    if (!st.properties.length) {
      list.innerHTML = '';
      if (empty) empty.hidden = false;
      return;
    }
    if (empty) empty.hidden = true;
    var html = febCardHtml(st, today);
    st.properties.forEach(function (p) { html += propCardHtml(p, today); });
    list.innerHTML = html;
  }

  /* ---------- 보드 동작 ---------- */
  var editingId = null;

  function showFormError(msg) {
    var err = $('ddayFormError');
    if (!err) return;
    if (msg) { err.textContent = msg; err.hidden = false; }
    else { err.textContent = ''; err.hidden = true; }
  }

  function resetForm() {
    editingId = null;
    var form = $('ddayForm');
    if (form) form.reset();
    var title = $('ddayFormTitle'); if (title) title.textContent = '＋ 새 물건 등록';
    var btn = $('ddaySubmitBtn'); if (btn) btn.textContent = '저장';
    var cancel = $('ddayCancelBtn'); if (cancel) cancel.hidden = true;
    var hint = $('ddayPrefillHint'); if (hint) hint.hidden = true;
    showFormError('');
  }

  function startEdit(id) {
    var st = loadState();
    var p = findProp(st, id);
    if (!p) return;
    editingId = id;
    $('ddName').value = p.name;
    $('ddContractDate').value = p.contractDate || '';
    $('ddExpiryDate').value = p.expiryDate || '';
    $('ddInsuranceDate').value = p.insuranceDate || '';
    $('ddDeposit').value = commaFromDigits(p.deposit);
    $('ddRent').value = commaFromDigits(p.rent);
    var title = $('ddayFormTitle'); if (title) title.textContent = '물건 수정 — ' + p.name;
    var btn = $('ddaySubmitBtn'); if (btn) btn.textContent = '수정 저장';
    var cancel = $('ddayCancelBtn'); if (cancel) cancel.hidden = false;
    showFormError('');
    var card = $('ddayFormCard');
    if (card && card.scrollIntoView) {
      try { card.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch (e) { card.scrollIntoView(); }
    }
  }

  function deleteProp(id) {
    var st = loadState();
    var p = findProp(st, id);
    if (!p) return;
    if (!window.confirm('"' + p.name + '" 물건을 삭제할까요? 완료 표시도 함께 지워집니다.')) return;
    st.properties = st.properties.filter(function (x) { return x.id !== id; });
    saveState(st);
    if (editingId === id) resetForm();
    renderBoard(st);
  }

  function bindForm() {
    var form = $('ddayForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = ($('ddName').value || '').trim();
      var contractDate = cleanDate($('ddContractDate').value);
      var expiryDate = cleanDate($('ddExpiryDate').value);
      var insuranceDate = cleanDate($('ddInsuranceDate').value);
      var deposit = digits($('ddDeposit').value);
      var rent = digits($('ddRent').value);

      if (!name) { showFormError('별명을 입력해 주세요. (예: 역삼동 301호)'); $('ddName').focus(); return; }
      if (!expiryDate) { showFormError('계약 만료일은 꼭 입력해 주세요.'); $('ddExpiryDate').focus(); return; }
      if (contractDate && expiryDate && contractDate >= expiryDate) {
        showFormError('계약 체결일은 계약 만료일보다 빨라야 합니다.');
        $('ddContractDate').focus();
        return;
      }
      showFormError('');

      var st = loadState();
      if (editingId) {
        var p = findProp(st, editingId);
        if (p) {
          p.name = name;
          p.contractDate = contractDate;
          p.expiryDate = expiryDate;
          p.insuranceDate = insuranceDate;
          p.deposit = deposit;
          p.rent = rent;
        }
      } else {
        st.properties.push({
          id: newId(), name: name,
          contractDate: contractDate, expiryDate: expiryDate, insuranceDate: insuranceDate,
          deposit: deposit, rent: rent, done: {}
        });
      }
      saveState(st);
      var wasEditing = !!editingId;
      resetForm();
      renderBoard(st);
      if (!wasEditing) {
        var list = $('ddayList');
        if (list && list.scrollIntoView) {
          try { list.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch (err) { list.scrollIntoView(); }
        }
      }
    });

    var cancel = $('ddayCancelBtn');
    if (cancel) cancel.addEventListener('click', function () { resetForm(); });
  }

  function onListChange(e) {
    var cb = e.target;
    if (!cb || !cb.classList || !cb.classList.contains('dday-check')) return;
    var st = loadState();
    var id = cb.getAttribute('data-id');
    var key = cb.getAttribute('data-task');
    var dateStr = cb.getAttribute('data-date');
    if (id === '__global__') {
      if (!st.globalDone || typeof st.globalDone !== 'object') st.globalDone = {};
      if (cb.checked) st.globalDone[key] = dateStr; else delete st.globalDone[key];
    } else {
      var p = findProp(st, id);
      if (!p) return;
      if (!p.done || typeof p.done !== 'object') p.done = {};
      if (cb.checked) p.done[key] = dateStr; else delete p.done[key];
    }
    saveState(st);
    renderBoard(st);
  }

  function bindList() {
    var list = $('ddayList');
    if (!list) return;
    list.addEventListener('click', function (e) {
      var btn = e.target && e.target.closest ? e.target.closest('[data-act]') : null;
      if (!btn) return;
      var act = btn.getAttribute('data-act');
      var id = btn.getAttribute('data-id');
      if (act === 'edit') startEdit(id);
      else if (act === 'del') deleteProp(id);
    });
    list.addEventListener('change', onListChange);
  }

  function addSamples() {
    var today = todayMid();
    var st = loadState();
    st.properties.push({
      id: newId(), name: '역삼동 301호',
      contractDate: ymd(addDays(today, -50)),
      expiryDate: ymd(addDays(today, 100)),
      insuranceDate: ymd(addDays(today, 5)),
      deposit: '200000000', rent: '600000', done: {}
    });
    st.properties.push({
      id: newId(), name: '분당 서현동 502호',
      contractDate: ymd(addDays(today, -5)),
      expiryDate: ymd(addDays(today, 75)),
      insuranceDate: ymd(addDays(today, 200)),
      deposit: '150000000', rent: '450000', done: {}
    });
    saveState(st);
    renderBoard(st);
  }

  /* ---------- JSON 백업 / 복원 ---------- */
  function downloadBackup() {
    var st = loadState();
    var blob = new Blob([JSON.stringify(st, null, 2)], { type: 'application/json' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = 'housRental_contracts_' + ymd(todayMid()).replace(/-/g, '') + '.json';
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1500);
  }

  function bindBackup() {
    var bBtn = $('ddayBackupBtn');
    var rBtn = $('ddayRestoreBtn');
    var rFile = $('ddayRestoreFile');
    if (bBtn) bBtn.addEventListener('click', downloadBackup);
    if (rBtn && rFile) {
      rBtn.addEventListener('click', function () { rFile.value = ''; rFile.click(); });
      rFile.addEventListener('change', function () {
        var f = rFile.files && rFile.files[0];
        if (!f) return;
        var reader = new FileReader();
        reader.onload = function () {
          try {
            var parsed = JSON.parse(String(reader.result || ''));
            var st = normalizeState(parsed);
            if (!st.properties.length) {
              alert('복원할 물건이 들어 있지 않은 파일입니다.');
              return;
            }
            if (!window.confirm('백업 파일의 물건 ' + st.properties.length + '건으로 현재 보드를 바꿀까요?')) return;
            saveState(st);
            resetForm();
            renderBoard(st);
          } catch (err) {
            alert('JSON 파일을 읽지 못했습니다. 이 보드에서 내려받은 백업 파일인지 확인해 주세요.');
          }
        };
        reader.readAsText(f);
      });
    }
  }

  function initBoard() {
    if (!$('ddayList')) return;
    bindForm();
    bindList();
    bindBackup();

    var sampleBtn = $('ddaySampleBtn');
    if (sampleBtn) sampleBtn.addEventListener('click', addSamples);

    ['ddDeposit', 'ddRent'].forEach(function (id) {
      var inp = $(id);
      if (!inp) return;
      inp.addEventListener('input', function () {
        var pos = inp.value.length - (inp.selectionStart || inp.value.length);
        var before = digits(inp.value);
        inp.value = commaFromDigits(before);
        try {
          var newPos = Math.max(0, inp.value.length - pos);
          inp.setSelectionRange(newPos, newPos);
        } catch (e) { /* number 등에서는 무시 */ }
      });
    });

    /* 3안 비교표에서 넘어온 ?deposit=&rent= 미리 채우기 */
    var params = null;
    try { params = new URLSearchParams(window.location.search); } catch (e) { params = null; }
    var qd = params ? digits(params.get('deposit')) : '';
    var qr = params ? digits(params.get('rent')) : '';
    if (qd || qr) {
      if ($('ddDeposit')) $('ddDeposit').value = commaFromDigits(qd);
      if ($('ddRent')) $('ddRent').value = commaFromDigits(qr);
      var hint = $('ddayPrefillHint');
      if (hint) hint.hidden = false;
    }

    renderBoard(loadState());

    if (qd || qr) {
      var card = $('ddayFormCard');
      if (card && card.scrollIntoView) {
        try { card.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch (e2) { card.scrollIntoView(); }
      }
      if ($('ddName')) { try { $('ddName').focus(); } catch (e3) {} }
    }
  }

  /* ---------- main.php 요약 위젯 ----------
     저장된 물건이 없으면 감춰 두고(알리미 카드와 중복 방지),
     저장된 물건이 있으면 가장 임박한 일정 1건과 등록 건수만 보여 준다. */
  function initMini() {
    var text = $('ddayMiniText');
    if (!text) return;
    var box = $('ddayMini');
    var st = loadState();
    if (!st.properties.length) { if (box) box.hidden = true; return; }
    if (box) box.hidden = false;

    var today = todayMid();
    var items = [];
    st.properties.forEach(function (p) {
      buildTasks(p, today).forEach(function (t) { if (!t.done) items.push(t); });
    });
    var ft = febTask(st, today);
    if (!ft.done) items.push(ft);

    var html;
    if (!items.length) {
      html = '<b>등록 ' + st.properties.length + '건</b> · 예정된 일정 없음';
    } else {
      items.sort(function (a, b) {
        var au = a.days >= 0, bu = b.days >= 0;
        if (au && bu) return a.days - b.days;
        if (au) return -1;
        if (bu) return 1;
        return b.days - a.days;   /* 둘 다 지난 일정이면 최근 지난 것부터 */
      });
      var t = items[0];
      html = '<b class="dday-mini-badge lv-' + levelOf(t.days) + '">' + esc(dayText(t.days)) + '</b> ' +
        esc(t.label) + ' · ' + esc(t.propName) +
        ' <span class="dday-mini-count">· 등록 ' + st.properties.length + '건</span>';
    }
    text.innerHTML = html;
  }

  function boot() {
    if ($('ddayList')) initBoard();
    initMini();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  window.addEventListener('storage', function (e) {
    if (e && e.key === STORE_KEY && $('ddayMiniText')) initMini();
  });
})();
