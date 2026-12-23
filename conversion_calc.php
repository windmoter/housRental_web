<?php
header('Content-Type: text/html;charset=utf-8'); //header() 


include("/hosting/windmoter/html/housRental/include/header.php"); 
?>   

<!-- content -->
<div role="main" class="ui-content jqm-content" id="convCalc">
<style>
    /* 전월세 전환율 역산 계산기 */
    body .cv-guide { margin: 0 0 10px; padding: 13px 14px; background: #EFF4FF; border: 1px solid #BFDBFE; border-radius: 14px; box-sizing: border-box; }
    body .cv-guide-title { margin: 0 0 1px !important; font-size: 12.5px; font-weight: 800; color: #1E3A8A; letter-spacing: -.01em; }
    body .cv-guide-em { margin: 0 0 6px !important; font-size: 24px; font-weight: 800; color: #1D4ED8; line-height: 1.2; letter-spacing: -.02em; }
    body .cv-guide-em span { margin-left: 4px; font-size: 12.5px; font-weight: 700; color: #475569; letter-spacing: -.01em; }
    body .cv-guide-desc { margin: 0 0 6px !important; font-size: 12.5px; line-height: 1.6; color: #334155; word-break: keep-all; }
    body .cv-guide-desc b { color: #1E3A8A; font-weight: 800; }
    body .cv-guide-note { margin: 0 !important; font-size: 11.5px; line-height: 1.55; color: #64748B; word-break: keep-all; }
    body .cv-example { display: inline-block; margin: 8px 0 0 !important; padding: 6px 11px !important; background: #FFFFFF !important; border: 1px solid #BFDBFE !important; border-radius: 9px !important; color: #1D4ED8 !important; font-family: inherit; font-size: 12px; font-weight: 800; line-height: 1.3; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }

    body .cv-tabs { display: flex; gap: 8px; margin: 0 0 10px; }
    body .cv-tab { flex: 1 1 0; min-width: 0; min-height: 60px; margin: 0 !important; padding: 8px 6px !important; border: 1.5px solid #CBD5E1; border-radius: 12px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 13.5px; font-weight: 800; line-height: 1.3; text-align: center; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .cv-tab b { font-weight: 800; color: #2563EB; }
    body .cv-tab small { display: block; margin-top: 2px; font-size: 11px; font-weight: 700; color: #64748B; line-height: 1.35; word-break: keep-all; }
    body .cv-tab.is-on { background: #2563EB; border-color: #2563EB; color: #FFFFFF; box-shadow: 0 4px 12px rgba(37,99,235,.25); }
    body .cv-tab.is-on b { color: #FFFFFF; }
    body .cv-tab.is-on small { color: #DBEAFE; }

    body .cv-card { margin: 0 0 10px; padding: 14px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: var(--hr-shadow); box-sizing: border-box; }
    body .cv-field { margin: 0 0 12px; }
    body .cv-field:last-child { margin-bottom: 0; }
    body .cv-field label { display: block; margin: 0 0 5px; font-size: 12.5px; font-weight: 800; color: #475569; }
    body .cv-field label small { margin-left: 4px; font-size: 11px; font-weight: 700; color: #94A3B8; }
    body .cv-unit { position: relative; }
    body .cv-unit input { width: 100% !important; height: 50px !important; min-height: 50px !important; margin: 0 !important; padding: 0 34px 0 14px !important; background: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 12px !important; box-shadow: none !important; font-family: inherit !important; font-size: 18px !important; font-weight: 800 !important; color: #0F172A !important; text-align: right !important; box-sizing: border-box !important; text-shadow: none !important; -webkit-appearance: none; appearance: none; }
    body .cv-unit input:focus { outline: none !important; border-color: #2563EB !important; background: #FFFFFF !important; box-shadow: 0 0 0 3px rgba(37,99,235,.16) !important; }
    body .cv-unit input::placeholder { color: #94A3B8; font-weight: 600; font-size: 15px; }
    body .cv-unit > span { position: absolute; top: 50%; right: 13px; transform: translateY(-50%); font-size: 13px; font-weight: 800; color: #64748B; pointer-events: none; }
    body .cv-unit-rate { max-width: 170px; }
    body .cv-hint { margin: 4px 2px 0 !important; font-size: 12px; font-weight: 700; color: #64748B; text-align: right; min-height: 18px; }

    body .cv-quick { display: flex; gap: 6px; margin: 8px 0 0; }
    body .cv-quick-btn { flex: 1 1 0; min-width: 0; min-height: 38px; margin: 0 !important; padding: 6px 2px !important; border: 1.5px solid #BFDBFE; border-radius: 10px; background: #EFF4FF; color: #1D4ED8; font-family: inherit; font-size: 12.5px; font-weight: 800; line-height: 1.2; white-space: nowrap; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .cv-quick-btn:active { background: #DBEAFE; }

    body .cv-result { margin: 0 0 10px; padding: 14px; background: #FFFFFF; border: 1px solid #BFDBFE; border-radius: 16px; box-shadow: 0 6px 20px rgba(37,99,235,.10); box-sizing: border-box; }
    body .cv-result-title { margin: 0 0 10px !important; font-size: 13px; font-weight: 800; color: #1E3A8A; letter-spacing: -.01em; }
    body .cv-res-line { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 0 0 8px; border-bottom: 1px dashed #E2E8F0; }
    body .cv-res-line span { flex: 0 0 auto; font-size: 12.5px; font-weight: 700; color: #475569; }
    body .cv-res-line b { min-width: 0; font-size: 19px; font-weight: 800; color: #0F172A; letter-spacing: -.02em; text-align: right; overflow-wrap: anywhere; }
    body .cv-res-kor { margin: 5px 0 0 !important; min-height: 18px; font-size: 12px; font-weight: 700; color: #64748B; text-align: right; }
    body .cv-res-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin: 8px 0 0; }
    body .cv-res-box { min-width: 0; padding: 11px 8px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; text-align: center; box-sizing: border-box; }
    body .cv-res-box span { display: block; margin-bottom: 3px; font-size: 12px; font-weight: 800; color: #475569; }
    body .cv-res-box strong { display: block; font-size: 18px; font-weight: 800; letter-spacing: -.03em; color: #0F172A; overflow-wrap: anywhere; }
    body .cv-res-box.is-delta strong { color: #2563EB; }
    body .cv-res-box.is-main { background: #EFF4FF; border-color: #BFDBFE; }
    body .cv-res-box.is-main strong { color: #1D4ED8; }
    body .cv-formula { margin: 10px 0 0 !important; padding: 8px 10px; background: #F8FAFC; border-radius: 10px; font-size: 11.5px; line-height: 1.55; color: #475569; text-align: center; word-break: keep-all; }
    body .cv-warn { margin: 8px 0 0 !important; font-size: 12px; font-weight: 700; color: #B45309; text-align: center; word-break: keep-all; }
    body .cv-warn[hidden] { display: none !important; }

    body .cv-next { display: flex; align-items: center; justify-content: center; min-height: 50px; margin: 0 0 10px; padding: 10px 12px; background: #FFFFFF; border: 1.5px solid #BFDBFE; border-radius: 14px; color: #1D4ED8 !important; font-size: 13.5px; font-weight: 800; text-align: center; text-decoration: none !important; text-shadow: none !important; box-shadow: 0 2px 8px rgba(15,23,42,.05); box-sizing: border-box; word-break: keep-all; }
    body .cv-next:active { background: #EFF4FF; }
    body .cv-src { margin: 10px 0 0 !important; font-size: 11.5px; line-height: 1.6; color: #64748B; word-break: keep-all; }
</style>

        <h3>전월세 전환율 역산 계산기</h3>

        <section class="cv-guide" aria-label="법정 전환율 기준 안내">
            <p class="cv-guide-title">법정 전월세 전환율 상한 기준</p>
            <p class="cv-guide-em">5.25% <span>= 기준금리 3.25% + 2.0%</span></p>
            <p class="cv-guide-desc">보증금을 <b>올리고 월세를 내리거나</b>, 반대로 <b>월세를 올리고 보증금을 내릴 때</b> 월세가 얼마나 달라지는지 바로 계산합니다. 전환율은 직접 고칠 수 있어요.</p>
            <p class="cv-guide-note">※ 2026-11-26 한국은행 기준금리 기준입니다. 기준금리가 바뀌면 법정 상한 전환율도 달라지니 최신 기준을 확인하세요.</p>
            <button type="button" class="cv-example" id="cvExample" data-role="none">예시로 채워보기 (보증금 1억 · 월세 50만 · +2,000만)</button>
        </section>

        <div class="cv-tabs" role="tablist" aria-label="계산 방향">
            <button type="button" class="cv-tab is-on" id="cvTabUp" role="tab" aria-selected="true" data-mode="up" data-role="none">보증금 <b>↑</b> 월세 내리기<small>추가 보증금만큼 월세가 줄어요</small></button>
            <button type="button" class="cv-tab" id="cvTabDown" role="tab" aria-selected="false" data-mode="down" data-role="none">보증금 <b>↓</b> 월세 올리기<small>줄인 보증금만큼 월세가 늘어요</small></button>
        </div>

        <section class="cv-card" aria-label="조건 입력">
            <div class="cv-field">
                <label for="cvDeposit">기존 보증금</label>
                <div class="cv-unit"><input type="text" id="cvDeposit" inputmode="numeric" autocomplete="off" placeholder="예: 100,000,000" data-role="none"><span>원</span></div>
                <p class="cv-hint" id="cvDepositKor"></p>
            </div>
            <div class="cv-field">
                <label for="cvRent">기존 월세</label>
                <div class="cv-unit"><input type="text" id="cvRent" inputmode="numeric" autocomplete="off" placeholder="예: 500,000" data-role="none"><span>원</span></div>
            </div>
            <div class="cv-field">
                <label for="cvChange" id="cvChangeLabel">추가할 보증금</label>
                <div class="cv-unit"><input type="text" id="cvChange" inputmode="numeric" autocomplete="off" placeholder="예: 20,000,000" data-role="none"><span>원</span></div>
                <div class="cv-quick" role="group" aria-label="빠른 금액">
                    <button type="button" class="cv-quick-btn" data-amount="5000000" data-label="500만" data-role="none">+500만</button>
                    <button type="button" class="cv-quick-btn" data-amount="10000000" data-label="1,000만" data-role="none">+1,000만</button>
                    <button type="button" class="cv-quick-btn" data-amount="20000000" data-label="2,000만" data-role="none">+2,000만</button>
                    <button type="button" class="cv-quick-btn" data-amount="50000000" data-label="5,000만" data-role="none">+5,000만</button>
                </div>
            </div>
            <div class="cv-field">
                <label for="cvRate">전환율 <small>법정 상한 기본값 5.25%</small></label>
                <div class="cv-unit cv-unit-rate"><input type="text" id="cvRate" inputmode="decimal" autocomplete="off" value="5.25" data-role="none"><span>%</span></div>
            </div>
        </section>

        <section class="cv-result" id="cvResultCard" aria-live="polite" aria-label="계산 결과">
            <p class="cv-result-title">계산 결과</p>
            <div class="cv-res-line">
                <span>변경 후 보증금</span>
                <b id="cvAfterDeposit">–</b>
            </div>
            <p class="cv-res-kor" id="cvAfterDepositKor"></p>
            <div class="cv-res-grid">
                <div class="cv-res-box is-delta">
                    <span id="cvDeltaLabel">줄어드는 월세</span>
                    <strong id="cvDelta">–</strong>
                </div>
                <div class="cv-res-box is-main">
                    <span>변경 후 월세</span>
                    <strong id="cvAfterRent">–</strong>
                </div>
            </div>
            <p class="cv-formula" id="cvFormula">보증금·월세·변동 금액을 입력하면 바로 계산됩니다.</p>
            <p class="cv-warn" id="cvWarn" hidden></p>
        </section>

        <a class="cv-next" href="/housRental/culucrease.php" data-ajax="false" data-role="none">임대료 5% 상한 계산기도 이어서 확인하기 →</a>

        <div class="ad-banner">
            <?php include($mainRoot . "/housRental/include/ad_banner_320x50.php"); ?>
        </div>

        <p class="cv-src">※ 계산식: 월세 증감액 = (보증금 증감액 × 전환율) ÷ 12, 10원 단위 반올림. 실제 계약 시에는 임대인·임차인 합의와 「주택임대차보호법」 제7조의2(월차임 전환 시 산정률)를 확인하세요.</p>

<script>
(function () {
    'use strict';
    function $(id) { return document.getElementById(id); }
    var elDeposit = $('cvDeposit'), elRent = $('cvRent'), elRate = $('cvRate'), elChange = $('cvChange');
    var elDepositKor = $('cvDepositKor'), elChangeLabel = $('cvChangeLabel');
    var elAfterDeposit = $('cvAfterDeposit'), elAfterDepositKor = $('cvAfterDepositKor');
    var elDeltaLabel = $('cvDeltaLabel'), elDelta = $('cvDelta'), elAfterRent = $('cvAfterRent');
    var elFormula = $('cvFormula'), elWarn = $('cvWarn');
    var tabs = [$('cvTabUp'), $('cvTabDown')];
    var quickBtns = Array.prototype.slice.call(document.querySelectorAll('.cv-quick-btn'));
    var elExample = $('cvExample');
    var mode = 'up';
    var PLACEHOLDER = '보증금·월세·변동 금액을 입력하면 바로 계산됩니다.';

    function digits(v) { return String(v == null ? '' : v).replace(/[^0-9]/g, ''); }
    function fmt(n) { return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
    function won(n) { return fmt(n) + '원'; }
    function kor(n) { return (typeof window.numberToKorean === 'function') ? window.numberToKorean(Math.round(n)) : ''; }
    function parseNum(el) { var s = digits(el.value); return s === '' ? NaN : Number(s); }
    function parseRate() {
        var s = String(elRate.value == null ? '' : elRate.value).replace(/[^0-9.]/g, '');
        var m = s.match(/^\d*(\.\d*)?$/);
        s = m ? m[0] : '';
        var n = Number(s);
        return (s === '' || s === '.') ? NaN : (isNaN(n) ? NaN : n);
    }
    function commaInput(el) {
        var raw = digits(el.value);
        if (raw === '') { el.value = ''; return; }
        raw = raw.replace(/^0+(?=\d)/, '');
        el.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
    function trimRate(r) { return String(Math.round(r * 1000) / 1000); }
    function resetResult(label) {
        elAfterDeposit.textContent = '–';
        elAfterDepositKor.textContent = '';
        elDeltaLabel.textContent = label;
        elDelta.textContent = '–';
        elAfterRent.textContent = '–';
        elFormula.textContent = PLACEHOLDER;
    }

    function render() {
        var up = (mode === 'up');
        var deltaLabel = up ? '줄어드는 월세' : '늘어나는 월세';
        var dep = parseNum(elDeposit), rent = parseNum(elRent), chg = parseNum(elChange), rate = parseRate();

        elDepositKor.textContent = (isFinite(dep) && dep > 0) ? ('= ' + kor(dep) + '원') : '';
        elWarn.hidden = true;

        if (!isFinite(dep) || !isFinite(rent) || !isFinite(chg) || !isFinite(rate) || dep <= 0 || rent <= 0 || chg <= 0 || rate <= 0) {
            resetResult(deltaLabel);
            return;
        }
        if (rate > 100) {
            resetResult(deltaLabel);
            elWarn.textContent = '전환율은 100%를 넘을 수 없습니다.';
            elWarn.hidden = false;
            return;
        }
        if (!up && chg > dep) {
            resetResult(deltaLabel);
            elWarn.textContent = '줄일 보증금은 기존 보증금보다 클 수 없습니다.';
            elWarn.hidden = false;
            return;
        }

        var afterDeposit = up ? (dep + chg) : (dep - chg);
        var deltaRaw = (chg * rate / 100) / 12;
        var delta = Math.round(deltaRaw / 10) * 10;   // 10원 단위 반올림
        var afterRent = up ? (rent - delta) : (rent + delta);
        if (afterRent < 0) {
            afterRent = 0;
            elWarn.textContent = '줄어드는 월세가 기존 월세보다 커서 변경 후 월세를 0원으로 표시했습니다.';
            elWarn.hidden = false;
        }

        elAfterDeposit.textContent = won(afterDeposit);
        elAfterDepositKor.textContent = '= ' + kor(afterDeposit) + '원';
        elDeltaLabel.textContent = deltaLabel;
        elDelta.textContent = (up ? '\u2212' : '+') + won(delta);
        elAfterRent.textContent = won(afterRent);
        elFormula.textContent = '(' + won(chg) + ' × ' + trimRate(rate) + '%) ÷ 12 = ' + won(delta) + (up ? ' 감소' : ' 증가');
    }

    function setMode(m) {
        mode = (m === 'down') ? 'down' : 'up';
        var up = (mode === 'up');
        tabs.forEach(function (t) {
            var on = (t.getAttribute('data-mode') === mode);
            t.classList.toggle('is-on', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        elChangeLabel.textContent = up ? '추가할 보증금' : '줄일 보증금';
        quickBtns.forEach(function (b) {
            b.textContent = (up ? '+' : '\u2212') + b.getAttribute('data-label');
        });
        render();
    }

    [elDeposit, elRent, elChange].forEach(function (el) {
        el.addEventListener('input', function () { commaInput(el); render(); });
    });
    elRate.addEventListener('input', function () {
        elRate.value = String(elRate.value).replace(/[^0-9.]/g, '');
        render();
    });
    tabs.forEach(function (t) {
        t.addEventListener('click', function () { setMode(t.getAttribute('data-mode')); });
    });
    quickBtns.forEach(function (b) {
        b.addEventListener('click', function () {
            elChange.value = fmt(Number(b.getAttribute('data-amount')));
            render();
        });
    });
    elExample.addEventListener('click', function () {
        setMode('up');
        elDeposit.value = fmt(100000000);
        elRent.value = fmt(500000);
        elChange.value = fmt(20000000);
        elRate.value = '5.25';
        render();
    });

    setMode('up');
    render();
})();
</script>

</div>
 
 <!-- menu_left --> 
<?php 
include($mainRoot  ."/housRental/include/menu_left.php");?>
 <!-- footer -->
<?php 
include($mainRoot  ."/housRental/include/footer.php");?>

<!-- search panel -->    
<?php 
include($mainRoot  ."/housRental/include/menu_search.php");?> 

                
</div> 
</body>
</html>
