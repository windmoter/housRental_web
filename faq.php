<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 

/*
 * 자주 묻는 질문(FAQ) 검색 (렌트홈 '이용안내 > 자주묻는 질문' 77건, 2026.12.27 원문 조회 기준)
 * 출처: https://www.renthome.go.kr/webportal/bbs/faq/selectBbsPbFaqList.open (목록 8페이지)
 *       https://www.renthome.go.kr/webportal/bbs/faq/selectBbsPbFaqDetail.open?faqNo=... (답변)
 * - 데이터: data/faq.json (제목·분류·답변 원문 그대로)
 * - DB·로그인 없이 클라이언트에서 즉시 검색·분류 필터한다.
 */
$renthome_root = "https://www.renthome.go.kr";
$renthome_faq_list = $renthome_root . "/webportal/bbs/faq/selectBbsPbFaqList.open";
$renthome_faq_detail = $renthome_root . "/webportal/bbs/faq/selectBbsPbFaqDetail.open?faqNo=";
$renthome_duty = $renthome_root . "/webportal/cont/dutyMttrGdncView.open";
$renthome_main = $renthome_root . "/webportal/main/portalMainList.open";

$fq_file = __DIR__ . "/data/faq.json";
$fq_list = array();
if (is_readable($fq_file)) {
    $fq_decoded = json_decode(file_get_contents($fq_file), true);
    if (is_array($fq_decoded)) { $fq_list = $fq_decoded; }
}

function fq_e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/* 카테고리는 렌트홈 목록에 처음 나오는 순서를 그대로 쓴다. */
$fq_cats = array();
$fq_cat_counts = array();
foreach ($fq_list as $it) {
    $c = isset($it['cat']) ? (string)$it['cat'] : '';
    if ($c === '') { continue; }
    if (!isset($fq_cat_counts[$c])) {
        $fq_cats[] = $c;
        $fq_cat_counts[$c] = 0;
    }
    $fq_cat_counts[$c]++;
}
$fq_total = count($fq_list);
$fq_today = "2026.12.27";
?>   

<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
    /* 자주 묻는 질문(FAQ) 검색 */
    body .fq-basis { display: inline-block; margin: 0 0 8px !important; padding: 3px 9px; border-radius: 999px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1E3A8A; font-size: 11.5px; font-weight: 800; line-height: 1.45; }
    body .fq-notice { margin: 0 0 10px !important; padding: 11px 12px; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 12px; font-size: 12px; line-height: 1.65; color: #78350F; word-break: keep-all; }
    body .fq-notice p { margin: 0 0 5px !important; }
    body .fq-notice p:last-child { margin-bottom: 0 !important; }
    body .fq-notice b { color: #92400E; }
    body .fq-notice a { color: #B45309; font-weight: 800; }

    body .fq-tools { position: sticky; top: 0; z-index: 60; margin: 0 -12px 8px !important; padding: 8px 12px 2px; background: #F4F6FA; border-bottom: 1px solid #E2E8F0; }
    body .fq-search-wrap { position: relative; margin: 0 0 8px !important; }
    body .fq-search-wrap input#fqSearch { width: 100% !important; height: 48px !important; min-height: 48px !important; margin: 0 !important; padding: 10px 44px 10px 14px !important; background: #FFFFFF !important; border: 1.5px solid #CBD5E1 !important; border-radius: 12px !important; box-shadow: 0 2px 8px rgba(15,23,42,.05) !important; font-family: inherit !important; font-size: 15px !important; font-weight: 700 !important; color: #0F172A !important; box-sizing: border-box !important; -webkit-appearance: none; appearance: none; }
    body .fq-search-wrap input#fqSearch:focus { outline: none !important; border-color: #2563EB !important; box-shadow: 0 0 0 3px rgba(37,99,235,.18) !important; }
    body .fq-search-wrap input#fqSearch::placeholder { color: #94A3B8; font-weight: 600; }
    body .fq-search-wrap input#fqSearch::-webkit-search-cancel-button { -webkit-appearance: none; appearance: none; }
    body .fq-search-clear { position: absolute; top: 50%; right: 8px; width: 34px; height: 34px; margin: 0 !important; padding: 0 !important; transform: translateY(-50%); border: none; border-radius: 50%; background: #E2E8F0; color: #475569; font-size: 18px; font-weight: 800; line-height: 1; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .fq-search-clear[hidden] { display: none !important; }

    body .fq-chips { display: flex; gap: 6px; margin: 0 0 6px !important; padding: 1px 1px 4px !important; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    body .fq-chips::-webkit-scrollbar { display: none; }
    body .fq-chip { flex: 0 0 auto; min-height: 36px; margin: 0 !important; padding: 6px 11px !important; border: 1px solid #CBD5E1; border-radius: 999px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 12.5px; font-weight: 800; line-height: 1.3; white-space: nowrap; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .fq-chip small { font-size: 11px; font-weight: 700; color: #94A3B8; margin-left: 2px; }
    body .fq-chip.is-on { background: #0F172A; border-color: #0F172A; color: #FFFFFF; }
    body .fq-chip.is-on small { color: #CBD5E1; }

    body .fq-count { margin: 0 0 8px !important; font-size: 12px; font-weight: 700; color: #64748B; }
    body .fq-count b { color: #1E3A8A; }

    body .fq-list { display: flex; flex-direction: column; gap: 8px; }
    body .fq-item { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; box-shadow: 0 4px 14px rgba(30,58,138,.05); overflow: hidden; }
    body .fq-item[hidden] { display: none !important; }
    body .fq-item[open] { border-color: #BFDBFE; box-shadow: 0 6px 18px rgba(37,99,235,.12); }
    body .fq-q { display: flex; align-items: flex-start; gap: 8px; margin: 0 !important; padding: 12px 12px !important; cursor: pointer; list-style: none; -webkit-tap-highlight-color: transparent; }
    body .fq-q::-webkit-details-marker { display: none; }
    body .fq-q::marker { content: ""; }
    body .fq-no { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 24px; padding: 0 5px; border-radius: 8px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1E3A8A; font-size: 11.5px; font-weight: 800; line-height: 1; box-sizing: border-box; }
    body .fq-qtext { flex: 1 1 auto; min-width: 0; font-size: 14px; font-weight: 800; line-height: 1.48; color: #0F172A; letter-spacing: -.01em; word-break: keep-all; }
    body .fq-caret { flex: 0 0 auto; color: #94A3B8; font-size: 13px; font-weight: 800; line-height: 1.6; transition: transform .15s; }
    body .fq-item[open] .fq-caret { transform: rotate(180deg); color: #2563EB; }
    body .fq-item[open] .fq-qtext { color: #1E3A8A; }

    body .fq-a { margin: 0 12px 12px !important; padding: 10px 11px 11px !important; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; }
    body .fq-cat { display: inline-block; margin: 0 0 6px; padding: 2px 8px; border-radius: 999px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1E3A8A; font-size: 11px; font-weight: 800; line-height: 1.45; }
    body .fq-atext { margin: 0 !important; font-size: 13px; line-height: 1.68; color: #1E293B; font-weight: 600; word-break: keep-all; }
    body .fq-atext br { display: block; content: ""; margin: 2px 0; }
    body .fq-src-link { display: inline-flex; align-items: center; gap: 4px; min-height: 36px; margin: 9px 0 0 !important; padding: 5px 10px; border-radius: 9px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1D4ED8 !important; font-size: 12px; font-weight: 800; line-height: 1.3; text-decoration: none !important; }
    body .fq-src-link:active { background: #DBEAFE; }

    body .fq-empty { margin: 4px 0 0 !important; padding: 22px 12px; background: #FFFFFF; border: 1px dashed #CBD5E1; border-radius: 14px; text-align: center; color: #64748B; font-size: 13px; font-weight: 700; line-height: 1.6; word-break: keep-all; }
    body .fq-empty[hidden] { display: none !important; }

    body .fq-related { display: flex; flex-direction: column; gap: 6px; margin: 12px 0 0 !important; }
    body .fq-rel { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 44px; padding: 8px 12px !important; background: #FFFFFF !important; border: 1px solid #E2E8F0 !important; border-radius: 12px !important; color: #1E3A8A !important; font-size: 13px; font-weight: 800; line-height: 1.4; text-decoration: none !important; box-sizing: border-box; }
    body .fq-rel:after { content: "›"; flex: 0 0 auto; color: #94A3B8; font-size: 18px; font-weight: 800; }

    body .fq-src { margin: 12px 0 0 !important; padding: 11px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 11.5px; line-height: 1.7; color: #475569; word-break: keep-all; }
    body .fq-src p { margin: 0 0 4px !important; }
    body .fq-src p:last-child { margin-bottom: 0 !important; }
    body .fq-src a { color: #2563EB; font-weight: 700; }
</style>

        <h3>자주 묻는 질문 검색</h3>

        <div class="ad-banner">
            <?php include($mainRoot . "/housRental/include/ad_banner_320x50.php"); ?>
        </div>

        <span class="fq-basis">기준일 <?php echo fq_e($fq_today); ?> · 렌트홈 FAQ <?php echo (int)$fq_total; ?>건 · <?php echo (int)count($fq_cats); ?>개 분류</span>

        <div class="fq-notice">
            <p>※ 렌트홈 <b>이용안내 &gt; 자주묻는 질문</b> <b><?php echo (int)$fq_total; ?>건</b>의 질문과 답변 원문을 그대로 옮겼습니다. 질문을 누르면 답변이 펼쳐집니다.</p>
            <p>※ 렌트홈 고지: <b>“최종 내용 업데이트 2021.5 / 2021.9.14 「민간임대주택에 관한 특별법」 개정 등에 의해 일부 내용에 대한 변경사항이 발생할 수 있습니다. 세부 내용 및 변경 여부는 반드시 담당 지자체로 문의하시기 바랍니다.”</b></p>
            <p>※ 2021년 이후 바뀐 기준(6년 단기민간임대주택, 임대료 전환율 2026.11.26 기준 5.25% 등)은 <a href="/housRental/rentalDuty.php" data-ajax="false">의무·과태료 16종</a>과 <a href="/housRental/contacts.php" data-ajax="false">내 지역 담당기관</a>에서 확인하세요.</p>
        </div>

        <div class="fq-tools">
            <div class="fq-search-wrap">
                <input type="search" id="fqSearch" data-role="none" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="질문·답변 키워드 검색 (예: 5%, 의무기간, 계약신고, 말소, 보증)" aria-label="자주 묻는 질문 검색">
                <button type="button" class="fq-search-clear" id="fqClear" data-role="none" aria-label="검색어 지우기" hidden>×</button>
            </div>

            <div class="fq-chips" id="fqChips" role="group" aria-label="FAQ 분류">
                <button type="button" class="fq-chip is-on" data-cat="" data-role="none" aria-pressed="true">전체 <small><?php echo (int)$fq_total; ?></small></button>
<?php foreach ($fq_cats as $c) { ?>
                <button type="button" class="fq-chip" data-cat="<?php echo fq_e($c); ?>" data-role="none" aria-pressed="false"><?php echo fq_e($c); ?> <small><?php echo (int)$fq_cat_counts[$c]; ?></small></button>
<?php } ?>
            </div>
        </div>

        <p class="fq-count" id="fqCount" aria-live="polite">전체 <b><?php echo (int)$fq_total; ?></b>건 · 질문을 누르면 답변이 펼쳐집니다</p>

        <div class="fq-list" id="fqList">
<?php if ($fq_total === 0) { ?>
            <p class="fq-empty">FAQ 데이터를 불러오지 못했습니다. 렌트홈 원문에서 확인해 주세요.</p>
<?php } ?>
<?php foreach ($fq_list as $it) {
    $no = isset($it['no']) ? $it['no'] : '';
    $cat = isset($it['cat']) ? $it['cat'] : '';
    $title = isset($it['title']) ? $it['title'] : '';
    $faqNo = isset($it['faqNo']) ? (int)$it['faqNo'] : 0;
    $answer = isset($it['answer']) ? $it['answer'] : '';
    $detail_url = $renthome_faq_detail . $faqNo;
?>
            <details class="fq-item" data-cat="<?php echo fq_e($cat); ?>">
                <summary class="fq-q" data-role="none">
                    <span class="fq-no"><?php echo fq_e($no); ?></span>
                    <span class="fq-qtext"><?php echo fq_e($title); ?></span>
                    <span class="fq-caret" aria-hidden="true">▼</span>
                </summary>
                <div class="fq-a">
                    <span class="fq-cat"><?php echo fq_e($cat); ?></span>
                    <p class="fq-atext"><?php echo nl2br(fq_e($answer)); ?></p>
                    <a class="fq-src-link" href="<?php echo fq_e($detail_url); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">렌트홈 원문 보기 →</a>
                </div>
            </details>
<?php } ?>
        </div>

        <p class="fq-empty" id="fqEmpty" hidden>검색 조건에 맞는 질문이 없습니다.<br>검색어를 줄이거나 다른 분류 칩을 눌러 보세요.</p>

        <div class="fq-related" aria-label="관련 페이지">
            <a class="fq-rel" href="/housRental/rentalDuty.php" data-ajax="false">⚠️ 임대사업자 의무·과태료 16종</a>
            <a class="fq-rel" href="/housRental/forms.php" data-ajax="false">📄 렌트홈 법정서식 검색</a>
            <a class="fq-rel" href="/housRental/contacts.php" data-ajax="false">📍 내 지역 담당기관 검색</a>
        </div>

        <div class="fq-src">
            <p>※ <b><?php echo fq_e($fq_today); ?></b> 렌트홈 ‘이용안내 &gt; 자주묻는 질문’ 목록(8페이지) <b><?php echo (int)$fq_total; ?>건</b>과 각 상세페이지의 답변 원문을 조회해 수록했습니다. 표시 번호·분류는 렌트홈 목록 표기 그대로입니다.</p>
            <p>원문: <a href="<?php echo fq_e($renthome_faq_list); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">자주묻는 질문 목록</a> · <a href="<?php echo fq_e($renthome_duty); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">의무사항 안내</a> · <a href="<?php echo fq_e($renthome_main); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">렌트홈 홈</a></p>
        </div>

<script>
(function () {
    'use strict';

    var state = { q: '', cat: '' };
    var elSearch = document.getElementById('fqSearch');
    var elClear = document.getElementById('fqClear');
    var elChips = document.getElementById('fqChips');
    var elCount = document.getElementById('fqCount');
    var elEmpty = document.getElementById('fqEmpty');
    var items = Array.prototype.slice.call(document.querySelectorAll('#fqList .fq-item'));
    var chips = Array.prototype.slice.call(elChips.querySelectorAll('.fq-chip'));
    var TOTAL = items.length;

    function norm(v) {
        return String(v == null ? '' : v).toLowerCase().replace(/\s+/g, ' ').trim();
    }
    items.forEach(function (it) { it._hay = norm(it.textContent); });

    function catLabel(cat) {
        for (var i = 0; i < chips.length; i++) {
            if (chips[i].getAttribute('data-cat') === cat) {
                return chips[i].childNodes[0].textContent.replace(/\s+$/, '');
            }
        }
        return cat;
    }

    function apply() {
        var tokens = norm(state.q).split(' ').filter(function (t) { return t; });
        var qActive = tokens.length > 0;
        var matched = [];

        items.forEach(function (it) {
            var okCat = state.cat === '' || it.getAttribute('data-cat') === state.cat;
            var okQ = true;
            for (var i = 0; i < tokens.length; i++) {
                if (it._hay.indexOf(tokens[i]) < 0) { okQ = false; break; }
            }
            var show = okCat && okQ;
            if (show) {
                it.removeAttribute('hidden');
                matched.push(it);
            } else {
                it.setAttribute('hidden', 'hidden');
                if (it.getAttribute('data-auto') === '1') {
                    it.open = false;
                    it.removeAttribute('data-auto');
                }
            }
        });

        /* 검색 중이고 결과가 적으면(8건 이하) 답변을 자동으로 펼쳐 준다 */
        if (qActive && matched.length > 0 && matched.length <= 8) {
            matched.forEach(function (it) {
                if (!it.open) {
                    it.open = true;
                    it.setAttribute('data-auto', '1');
                }
            });
        } else if (!qActive) {
            items.forEach(function (it) {
                if (it.getAttribute('data-auto') === '1') {
                    it.open = false;
                    it.removeAttribute('data-auto');
                }
            });
        }

        if (qActive || state.cat !== '') {
            var scope = state.cat === '' ? '전체' : catLabel(state.cat);
            elCount.innerHTML = scope + (qActive ? ' · 검색 결과 ' : ' ') + '<b>' + matched.length + '</b>건' + (state.cat === '' && !qActive ? ' 표시 중' : ' / 전체 ' + TOTAL + '건');
        } else {
            elCount.innerHTML = '전체 <b>' + TOTAL + '</b>건 · 질문을 누르면 답변이 펼쳐집니다';
        }
        if (matched.length === 0) { elEmpty.removeAttribute('hidden'); }
        else { elEmpty.setAttribute('hidden', 'hidden'); }
        if (state.q.length) { elClear.removeAttribute('hidden'); }
        else { elClear.setAttribute('hidden', 'hidden'); }
    }

    elSearch.addEventListener('input', function () {
        state.q = elSearch.value || '';
        apply();
    });
    elSearch.addEventListener('search', function () {
        state.q = elSearch.value || '';
        apply();
    });
    elClear.addEventListener('click', function () {
        elSearch.value = '';
        state.q = '';
        apply();
        elSearch.focus();
    });
    elChips.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.fq-chip') : null;
        if (!btn) { return; }
        state.cat = btn.getAttribute('data-cat') || '';
        chips.forEach(function (c) {
            var on = c === btn;
            c.classList.toggle('is-on', on);
            c.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        apply();
    });

    apply();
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
