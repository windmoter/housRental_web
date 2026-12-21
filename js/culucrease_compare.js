/* ==========================================================================
   culucrease.php — 보증금↑ vs 월세↑ 5% 상한 3안 비교 + 세입자 재계약 안내 문자 복사
   - 기존 계산기 입력값(변경 전 보증금 #bfChgRntGtn, 월세 #bfMnrnt)과
     전월세 전환율(#hrCnvRsRt)을 읽어 3가지 조합을 계산한다.
   - 기존 계산 로직·필드는 읽기만 하고 건드리지 않는다.
   - 환산보증금 = 보증금 + (월세 × 12) ÷ 전환율  (기존 culucrease.php 공식과 동일)
   - 5% 상한 인상분(환산보증금 기준 5%)을 보증금/월세에 나눠 반영한다.
   - 3안 카드를 누르면 D-Day 링크와 함께 재계약 안내 문자(정중/간단) 숫자도 즉시 갱신된다.
   ========================================================================== */
(function () {
  'use strict';

  var selectedIdx = 0;
  var lastOptions = [];
  var lastCtx = null;
  var smsTone = 'polite';

  function el(id) { return document.getElementById(id); }

  function toNum(v) {
    if (v === null || v === undefined) return 0;
    var n = parseFloat(String(v).replace(/[^0-9.\-]/g, ''));
    return isFinite(n) ? n : 0;
  }

  function numberComma(n) {
    return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  function won(n) { return numberComma(n) + '원'; }

  function rateText(rate) {
    return String(Math.round(rate * 100) / 100) + '%';
  }

  /* 전환율 기본값: 페이지의 한국은행 기준금리 + 월차임 전환 산정률 (없으면 5.25) */
  function initRateInput() {
    var rateEl = el('hrCnvRsRt');
    if (!rateEl || rateEl.getAttribute('data-init') === '1') return;
    rateEl.setAttribute('data-init', '1');
    var k = toNum(el('kBankStdRate') ? el('kBankStdRate').value : '');
    var c = toNum(el('cNvrsCalcRt') ? el('cNvrsCalcRt').value : '');
    var sum = k + c;
    if (sum > 0 && sum <= 20) rateEl.value = String(Math.round(sum * 100) / 100);
    else rateEl.value = '5.25';
  }

  function buildOptions(d0, r0, rate) {
    var r = rate / 100;
    var total0 = d0 + (r0 * 12) / r;   /* 기존 환산보증금 */
    var delta = total0 * 0.05;         /* 5% 상한 인상분(환산보증금 기준) */
    return {
      total0: total0,
      total1: total0 + delta,
      delta: delta,
      options: [
        {
          key: 'deposit',
          title: '1. 전액 보증금형',
          desc: '월세는 그대로, 5% 인상분을 보증금에 전액 반영',
          deposit: d0 + delta,
          rent: r0,
          addDeposit: delta,
          addRent: 0
        },
        {
          key: 'rent',
          title: '2. 전액 월세형',
          desc: '보증금은 그대로, 5% 인상분을 전환율로 월세에 전액 반영',
          deposit: d0,
          rent: r0 + (delta * r) / 12,
          addDeposit: 0,
          addRent: (delta * r) / 12
        },
        {
          key: 'half',
          title: '3. 반전세 절충형 (50:50)',
          desc: '인상분의 절반은 보증금, 절반은 월세로 반영',
          deposit: d0 + delta / 2,
          rent: r0 + ((delta / 2) * r) / 12,
          addDeposit: delta / 2,
          addRent: ((delta / 2) * r) / 12
        }
      ]
    };
  }

  function optionHtml(o, idx) {
    var sel = idx === selectedIdx;
    var addRent = o.addRent;
    var addRentText = addRent > 0 ? '+' + won(addRent) + '/월' : '0원/월';
    var annualText = addRent > 0 ? '연 +' + won(addRent * 12) : '연 +0원';
    return '' +
      '<button type="button" class="hr3-opt' + (sel ? ' is-selected' : '') + '" data-role="none" data-idx="' + idx + '" aria-pressed="' + (sel ? 'true' : 'false') + '">' +
        '<span class="hr3-opt-top"><b>' + o.title + '</b><span class="hr3-check">선택</span></span>' +
        '<span class="hr3-opt-desc">' + o.desc + '</span>' +
        '<span class="hr3-grid">' +
          '<span class="hr3-cell"><em>변경 후 보증금</em><strong>' + won(o.deposit) + '</strong></span>' +
          '<span class="hr3-cell"><em>변경 후 월세</em><strong>' + won(o.rent) + '</strong></span>' +
          '<span class="hr3-cell hr3-hl"><em>추가 보증금</em><strong>' + (o.addDeposit > 0 ? '+' + won(o.addDeposit) : '0원') + '</strong></span>' +
          '<span class="hr3-cell hr3-hl"><em>월세 증가 (연간 추가 현금수입)</em><strong>' + addRentText + '<small>' + annualText + '</small></strong></span>' +
        '</span>' +
      '</button>';
  }

  function updateDdayLink() {
    var a = el('hr3DdayLink');
    if (!a || !lastOptions.length) return;
    var o = lastOptions[selectedIdx] || lastOptions[0];
    a.href = '/housRental/dday.php?deposit=' + Math.round(o.deposit) + '&rent=' + Math.round(o.rent);
  }

  /* ---------- 세입자 재계약 안내 문자 (정중 / 간단) ---------- */
  function changeLine(label, before, after) {
    if (Math.round(before) === Math.round(after)) return label + ' ' + won(after) + ' (그대로)';
    return label + ' ' + won(before) + ' → ' + won(after);
  }

  function buildSms(o, ctx, tone) {
    var depositLine = changeLine('보증금', ctx.d0, o.deposit);
    var rentLine = changeLine('월세', ctx.r0, o.rent);
    if (tone === 'simple') {
      return [
        '재계약 조건 안내드립니다.',
        depositLine,
        rentLine,
        '5% 상한 내 조건입니다. 확인 부탁드려요.'
      ].join('\n');
    }
    return [
      '안녕하세요, 임대인입니다.',
      '다가오는 재계약 조건을 아래와 같이 안내드립니다.',
      '',
      '· ' + depositLine,
      '· ' + rentLine,
      '',
      '법에서 정한 5% 상한 범위 안에서 조정한 조건입니다.',
      '편하게 검토하시고 의견 주시면 감사하겠습니다.'
    ].join('\n');
  }

  function hideSmsMsg() {
    var msg = el('hr3SmsMsg');
    if (!msg) return;
    msg.hidden = true;
    msg.textContent = '';
    msg.classList.remove('is-ok', 'is-err');
  }

  function updateSms() {
    var box = el('hr3SmsBox');
    var out = el('hr3SmsText');
    if (!box || !out || !lastCtx || !lastOptions.length) return;
    var o = lastOptions[selectedIdx] || lastOptions[0];
    out.textContent = buildSms(o, lastCtx, smsTone);
    box.hidden = false;
    hideSmsMsg();
  }

  function showSmsMsg(ok) {
    var msg = el('hr3SmsMsg');
    if (!msg) return;
    msg.classList.toggle('is-ok', !!ok);
    msg.classList.toggle('is-err', !ok);
    msg.textContent = ok
      ? '복사됐어요! 카톡·문자에 붙여넣으세요'
      : '복사가 안 됐어요. 위 문자를 길게 눌러 직접 복사해 주세요.';
    msg.hidden = false;
    if (!ok) {
      /* 실패하면 문자 본문을 선택해 두어 길게 눌러 복사하기 쉽게 한다 */
      try {
        var body = el('hr3SmsText');
        var range = document.createRange();
        range.selectNodeContents(body);
        var sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
      } catch (e) {}
    }
  }

  /* 안드로이드 WebView 호환 fallback: 숨긴 textarea + execCommand('copy') */
  function legacyCopy(text) {
    var ta = el('hr3SmsCopyArea');
    if (!ta) {
      ta = document.createElement('textarea');
      ta.id = 'hr3SmsCopyArea';
      ta.setAttribute('readonly', '');
      ta.setAttribute('aria-hidden', 'true');
      ta.setAttribute('tabindex', '-1');
      ta.style.position = 'fixed';
      ta.style.top = '0';
      ta.style.left = '-9999px';
      ta.style.width = '1px';
      ta.style.height = '1px';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
    }
    ta.value = text;
    ta.focus();
    ta.select();
    try { ta.setSelectionRange(0, text.length); } catch (e) {}
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    try { ta.blur(); } catch (e) {}
    return ok;
  }

  function copySms() {
    var out = el('hr3SmsText');
    if (!out) return;
    var text = out.textContent || '';
    if (!text) return;
    var done = function (ok) { showSmsMsg(ok); };
    try {
      if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(legacyCopy(text)); });
        return;
      }
    } catch (e) {}
    done(legacyCopy(text));
  }

  function bindSmsUi() {
    var box = el('hr3SmsBox');
    if (!box || box.getAttribute('data-bound') === '1') return;
    box.setAttribute('data-bound', '1');
    box.querySelectorAll('.hr3-sms-tone').forEach(function (btn) {
      btn.addEventListener('click', function () {
        smsTone = btn.getAttribute('data-tone') === 'simple' ? 'simple' : 'polite';
        box.querySelectorAll('.hr3-sms-tone').forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-on', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        updateSms();
      });
    });
    var copyBtn = el('hr3SmsCopy');
    if (copyBtn) copyBtn.addEventListener('click', copySms);
  }

  function render(data, d0, r0, rate) {
    var out = el('hr3Result');
    if (!out) return;
    lastOptions = data.options;
    lastCtx = { d0: d0, r0: r0, rate: rate };
    if (selectedIdx >= lastOptions.length) selectedIdx = 0;
    var html = '' +
      '<div class="hr3-summary">' +
        '<div>기존 조건: 보증금 <b>' + won(d0) + '</b> · 월세 <b>' + won(r0) + '</b> · 전환율 <b>' + rateText(rate) + '</b></div>' +
        '<div class="hr3-sum">5% 상한 환산보증금 <b>' + won(data.total1) + '</b> <span>(인상분 +' + won(data.delta) + ')</span></div>' +
      '</div>' +
      '<div class="hr3-opts" role="group" aria-label="3안 비교">' +
        data.options.map(function (o, i) { return optionHtml(o, i); }).join('') +
      '</div>' +
      '<div class="hr3-actions">' +
        '<a class="hr3-dday-link" id="hr3DdayLink" data-role="none" data-ajax="false" href="/housRental/dday.php">이 조건으로 내 물건 D-Day 등록 →</a>' +
      '</div>' +
      '<p class="hr3-note2">※ 원 단위 반올림 · 환산보증금 = 보증금 + (월세 × 12) ÷ 전환율 · 안을 누르면 선택한 조건으로 D-Day 등록 폼에 채워집니다.</p>';
    out.innerHTML = html;
    out.hidden = false;
    updateDdayLink();
    updateSms();
    out.querySelectorAll('.hr3-opt').forEach(function (btn) {
      btn.addEventListener('click', function () {
        selectedIdx = parseInt(btn.getAttribute('data-idx'), 10) || 0;
        out.querySelectorAll('.hr3-opt').forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-selected', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        updateDdayLink();
        updateSms();
      });
    });
  }

  window.fn_compare3 = function () {
    bindSmsUi();
    initRateInput();
    var d0 = toNum(el('bfChgRntGtn') ? el('bfChgRntGtn').value : '');
    var r0 = toNum(el('bfMnrnt') ? el('bfMnrnt').value : '');
    var rateEl = el('hrCnvRsRt');
    var rate = toNum(rateEl ? rateEl.value : '');

    if (rate <= 0 || rate > 20) {
      alert('전월세 전환율(%)을 0보다 크고 20 이하로 입력해 주세요.');
      if (rateEl) rateEl.focus();
      return;
    }
    if (d0 <= 0 && r0 <= 0) {
      alert('위 표의 변경 전 임대보증금 또는 월 임대료를 먼저 입력해 주세요.');
      var first = el('bfChgRntGtn');
      if (first) first.focus();
      return;
    }

    selectedIdx = 0;
    render(buildOptions(d0, r0, rate), d0, r0, rate);

    var res = el('hr3Result');
    if (res && res.scrollIntoView) {
      try { res.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      catch (e) { res.scrollIntoView(); }
    }
  };

  function boot() {
    bindSmsUi();
    setTimeout(initRateInput, 0);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
