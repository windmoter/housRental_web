/* ==========================================================================
   culucrease.php — 보증금↑ vs 월세↑ 5% 상한 3안 비교
   - 기존 계산기 입력값(변경 전 보증금 #bfChgRntGtn, 월세 #bfMnrnt)과
     전월세 전환율(#hrCnvRsRt)을 읽어 3가지 조합을 계산한다.
   - 기존 계산 로직·필드는 읽기만 하고 건드리지 않는다.
   - 환산보증금 = 보증금 + (월세 × 12) ÷ 전환율  (기존 culucrease.php 공식과 동일)
   - 5% 상한 인상분(환산보증금 기준 5%)을 보증금/월세에 나눠 반영한다.
   ========================================================================== */
(function () {
  'use strict';

  var selectedIdx = 0;
  var lastOptions = [];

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

  /* 전환율 기본값: 페이지의 한국은행 기준금리 + 월차임 전환 산정률 (없으면 5.0) */
  function initRateInput() {
    var rateEl = el('hrCnvRsRt');
    if (!rateEl || rateEl.getAttribute('data-init') === '1') return;
    rateEl.setAttribute('data-init', '1');
    var k = toNum(el('kBankStdRate') ? el('kBankStdRate').value : '');
    var c = toNum(el('cNvrsCalcRt') ? el('cNvrsCalcRt').value : '');
    var sum = k + c;
    if (sum > 0 && sum <= 20) rateEl.value = String(Math.round(sum * 100) / 100);
    else rateEl.value = '5.0';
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

  function render(data, d0, r0, rate) {
    var out = el('hr3Result');
    if (!out) return;
    lastOptions = data.options;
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
    out.querySelectorAll('.hr3-opt').forEach(function (btn) {
      btn.addEventListener('click', function () {
        selectedIdx = parseInt(btn.getAttribute('data-idx'), 10) || 0;
        out.querySelectorAll('.hr3-opt').forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-selected', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        updateDdayLink();
      });
    });
  }

  window.fn_compare3 = function () {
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

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { setTimeout(initRateInput, 0); });
  } else {
    setTimeout(initRateInput, 0);
  }
})();
