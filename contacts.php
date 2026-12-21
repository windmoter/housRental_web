<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 

/*
 * 내 지역 담당기관 검색 (2026.12.21 렌트홈 원문 조회 기준)
 * - 지자체 담당부서 267건: data/local_gov_contacts.json (전화 + FAX 결합, FAX 누락 18건)
 * - 세무서 131건: data/tax_offices.json
 * - DB·로그인 없이 클라이언트에서 즉시 필터한다.
 */
$gov_file = __DIR__ . "/data/local_gov_contacts.json";
$tax_file = __DIR__ . "/data/tax_offices.json";
$gov_list = is_readable($gov_file) ? json_decode(file_get_contents($gov_file), true) : array();
$tax_list = is_readable($tax_file) ? json_decode(file_get_contents($tax_file), true) : array();
if (!is_array($gov_list)) { $gov_list = array(); }
if (!is_array($tax_list)) { $tax_list = array(); }
$json_flags = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>   


<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
    /* 내 지역 담당기관 검색 */
    body .ct-consult { position: sticky; top: 0; z-index: 60; display: flex; gap: 6px; margin: 0 -12px 10px !important; padding: 8px 12px; background: #FFFFFF; border-bottom: 1px solid #E2E8F0; box-shadow: 0 4px 14px rgba(15,23,42,.08); box-sizing: border-box; }
    body .ct-consult a { flex: 1 1 0; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1px; min-height: 48px; padding: 6px 6px !important; background: #EFF4FF !important; border: 1px solid #BFDBFE !important; border-radius: 12px !important; color: #1E3A8A !important; text-decoration: none !important; line-height: 1.25; text-align: center; box-sizing: border-box; }
    body .ct-consult a b { font-size: 14px; font-weight: 800; letter-spacing: -.01em; white-space: nowrap; }
    body .ct-consult a span { font-size: 11px; font-weight: 700; color: #475569; white-space: nowrap; }
    body .ct-consult a:active { background: #DBEAFE !important; }

    body .ct-tabs { display: flex; gap: 6px; margin: 0 0 10px !important; }
    body .ct-tab { flex: 1 1 0; min-width: 0; min-height: 46px; margin: 0 !important; padding: 7px 6px !important; border: 1.5px solid #CBD5E1; border-radius: 12px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 13px; font-weight: 800; line-height: 1.3; text-align: center; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .ct-tab small { display: block; font-size: 11px; font-weight: 700; color: #64748B; }
    body .ct-tab.is-on { background: #2563EB; border-color: #2563EB; color: #FFFFFF; box-shadow: 0 4px 12px rgba(37,99,235,.25); }
    body .ct-tab.is-on small { color: #DBEAFE; }

    body .ct-search-wrap { position: relative; margin: 0 0 8px !important; }
    body .ct-search-wrap input#ctSearch { width: 100% !important; height: 48px !important; min-height: 48px !important; margin: 0 !important; padding: 10px 44px 10px 14px !important; background: #FFFFFF !important; border: 1.5px solid #CBD5E1 !important; border-radius: 12px !important; box-shadow: 0 2px 8px rgba(15,23,42,.05) !important; font-family: inherit !important; font-size: 15px !important; font-weight: 700 !important; color: #0F172A !important; box-sizing: border-box !important; -webkit-appearance: none; appearance: none; }
    body .ct-search-wrap input#ctSearch:focus { outline: none !important; border-color: #2563EB !important; box-shadow: 0 0 0 3px rgba(37,99,235,.18) !important; }
    body .ct-search-wrap input#ctSearch::placeholder { color: #94A3B8; font-weight: 600; }
    body .ct-search-wrap input#ctSearch::-webkit-search-cancel-button { -webkit-appearance: none; appearance: none; }
    body .ct-search-clear { position: absolute; top: 50%; right: 8px; width: 34px; height: 34px; margin: 0 !important; padding: 0 !important; transform: translateY(-50%); border: none; border-radius: 50%; background: #E2E8F0; color: #475569; font-size: 18px; font-weight: 800; line-height: 1; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .ct-search-clear[hidden] { display: none !important; }

    body .ct-chips { display: flex; gap: 6px; margin: 0 0 8px !important; padding: 1px 1px 4px !important; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    body .ct-chips::-webkit-scrollbar { display: none; }
    body .ct-chips[hidden] { display: none !important; }
    body .ct-chip { flex: 0 0 auto; min-height: 36px; margin: 0 !important; padding: 6px 11px !important; border: 1px solid #CBD5E1; border-radius: 999px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 12.5px; font-weight: 800; line-height: 1.3; white-space: nowrap; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .ct-chip small { font-size: 11px; font-weight: 700; color: #94A3B8; margin-left: 2px; }
    body .ct-chip.is-on { background: #0F172A; border-color: #0F172A; color: #FFFFFF; }
    body .ct-chip.is-on small { color: #CBD5E1; }

    body .ct-count { margin: 0 0 8px !important; font-size: 12px; font-weight: 700; color: #64748B; }
    body .ct-count b { color: #1E3A8A; }

    body .ct-list { display: flex; flex-direction: column; gap: 9px; }
    body .ct-card { padding: 12px 13px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; box-shadow: 0 4px 16px rgba(30,58,138,.06); box-sizing: border-box; }
    body .ct-top { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; margin: 0 0 5px; }
    body .ct-sido { display: inline-block; padding: 2px 8px; border-radius: 999px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1E3A8A; font-size: 11px; font-weight: 800; line-height: 1.45; }
    body .ct-badge { display: inline-block; padding: 2px 7px; border-radius: 999px; background: #F1F5F9; border: 1px solid #E2E8F0; color: #475569; font-size: 11px; font-weight: 700; line-height: 1.45; }
    body .ct-badge.warn { background: #FFF7ED; border-color: #FED7AA; color: #C2410C; }
    body .ct-name { margin: 0 0 3px !important; padding: 0 !important; border: none !important; font-size: 16px; font-weight: 800; line-height: 1.35; color: #0F172A; letter-spacing: -.02em; word-break: keep-all; }
    body .ct-name small { margin-left: 3px; font-size: 12px; font-weight: 700; color: #64748B; }
    body .ct-dept { margin: 0 0 6px !important; font-size: 13px; line-height: 1.5; color: #334155; font-weight: 700; word-break: keep-all; }
    body .ct-dept span { display: inline-block; margin-right: 4px; padding: 1px 6px; border-radius: 6px; background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; }
    body .ct-addr { margin: 0 0 6px !important; font-size: 12.5px; line-height: 1.55; color: #475569; word-break: keep-all; }
    body .ct-area { margin: 0 0 8px !important; font-size: 12.5px; line-height: 1.6; color: #334155; word-break: keep-all; }
    body .ct-area span { display: inline-block; margin-right: 4px; padding: 1px 6px; border-radius: 6px; background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; }
    body .ct-tel { display: flex; align-items: center; justify-content: center; gap: 6px; min-height: 46px; margin: 0 0 6px !important; padding: 9px 10px !important; background: #2563EB !important; border-radius: 11px !important; color: #FFFFFF !important; font-size: 15px; font-weight: 800; letter-spacing: .01em; text-decoration: none !important; box-shadow: 0 4px 12px rgba(37,99,235,.24); box-sizing: border-box; }
    body .ct-tel:active { background: #1D4ED8 !important; }
    body .ct-raw { margin: 0 0 6px !important; font-size: 11.5px; line-height: 1.5; color: #64748B; word-break: break-all; }
    body .ct-fax-row { display: flex; align-items: center; gap: 6px; min-height: 40px; padding: 5px 7px 5px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; box-sizing: border-box; }
    body .ct-fax-label { flex: 0 0 auto; font-size: 11px; font-weight: 800; color: #64748B; letter-spacing: .02em; }
    body .ct-fax-num { flex: 1 1 auto; min-width: 0; font-size: 13.5px; font-weight: 800; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    body .ct-fax-note { flex: 0 0 auto; padding: 1px 5px; border-radius: 6px; background: #FFF7ED; border: 1px solid #FED7AA; color: #C2410C; font-size: 10.5px; font-weight: 700; white-space: nowrap; }
    body .ct-copy { flex: 0 0 auto; min-height: 32px; margin: 0 !important; padding: 5px 10px !important; border: 1px solid #BFDBFE; border-radius: 8px; background: #EFF4FF; color: #1D4ED8; font-family: inherit; font-size: 12px; font-weight: 800; line-height: 1.3; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .ct-copy.is-done { background: #DCFCE7; border-color: #86EFAC; color: #166534; }
    body .ct-fax-none { flex: 1 1 auto; font-size: 12px; font-weight: 700; color: #94A3B8; line-height: 1.45; word-break: keep-all; }

    body .ct-empty { margin: 4px 0 0 !important; padding: 22px 12px; background: #FFFFFF; border: 1px dashed #CBD5E1; border-radius: 14px; text-align: center; color: #64748B; font-size: 13px; font-weight: 700; line-height: 1.6; word-break: keep-all; }
    body .ct-more { display: block; width: 100%; min-height: 46px; margin: 10px 0 0 !important; padding: 10px 12px !important; border: 1.5px solid #BFDBFE; border-radius: 12px; background: #FFFFFF; color: #1D4ED8; font-family: inherit; font-size: 13px; font-weight: 800; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .ct-more[hidden] { display: none !important; }
    body .ct-src { margin: 12px 0 0 !important; padding: 11px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 11.5px; line-height: 1.7; color: #475569; word-break: keep-all; }
    body .ct-src p { margin: 0 0 4px !important; }
    body .ct-src p:last-child { margin-bottom: 0 !important; }
    body .ct-src a { color: #2563EB; font-weight: 700; }
</style>

        <h3>내 지역 담당기관 검색</h3>

        <div class="ct-consult" role="group" aria-label="전화 상담">
            <a href="tel:16708004" data-ajax="false"><span>임대사업자 제도 상담</span><b>1670-8004</b></a>
            <a href="tel:0317190511" data-ajax="false"><span>렌트홈 시스템 문의</span><b>031-719-0511</b></a>
        </div>

        <div class="ct-tabs" role="tablist" aria-label="담당기관 종류">
            <button type="button" class="ct-tab is-on" id="ctTabGov" data-tab="gov" data-role="none" role="tab" aria-selected="true">지자체 담당부서<small><?php echo count($gov_list); ?>곳</small></button>
            <button type="button" class="ct-tab" id="ctTabTax" data-tab="tax" data-role="none" role="tab" aria-selected="false">세무서<small><?php echo count($tax_list); ?>곳</small></button>
        </div>

        <div class="ct-search-wrap">
            <input type="search" id="ctSearch" data-role="none" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="시·도, 시·군·구, 부서명 검색 (예: 부천)" aria-label="담당기관 검색">
            <button type="button" class="ct-search-clear" id="ctClear" data-role="none" aria-label="검색어 지우기" hidden>×</button>
        </div>

        <div class="ct-chips" id="ctChips" role="group" aria-label="시·도 선택"></div>

        <p class="ct-count" id="ctCount" aria-live="polite">불러오는 중…</p>

        <div class="ct-list" id="ctList"></div>
        <button type="button" class="ct-more" id="ctMore" data-role="none" hidden>더 보기</button>

        <div class="ct-src">
            <p>※ <b>2026.12.21</b> 렌트홈 원문(지자체 문의·세무서 안내) 조회값 그대로입니다. 전화번호가 바뀌었거나 담당 부서가 다르면 해당 기관 대표번호로 확인하세요.</p>
            <p>※ FAX가 없는 <b>18곳</b>은 렌트홈 FAX 목록이 행정구역 개편을 반영하지 못해 ‘FAX 미기재 · 전화 후 확인’으로 표시했습니다. ‘구 행정구역 기준’ 표시는 개편 전 목록에서 이어 붙인 FAX 번호입니다.</p>
            <p>원문: <a href="https://www.renthome.go.kr/webportal/main/selectSfrndInqryPopup.open" target="_blank" rel="noopener">지자체 문의</a> · <a href="https://www.renthome.go.kr/webportal/cont/selectSfrndFaxPopup.open" target="_blank" rel="noopener">지자체 FAX</a> · <a href="https://www.renthome.go.kr/webportal/main/selectTaxOfficePopup.open" target="_blank" rel="noopener">세무서 안내</a></p>
        </div>

<script type="application/json" id="ctGovData"><?php echo json_encode($gov_list, $json_flags); ?></script>
<script type="application/json" id="ctTaxData"><?php echo json_encode($tax_list, $json_flags); ?></script>
<script>
(function () {
    'use strict';

    var PAGE_SIZE = 30;
    var gov = [];
    var tax = [];
    try { gov = JSON.parse(document.getElementById('ctGovData').textContent) || []; } catch (e) { gov = []; }
    try { tax = JSON.parse(document.getElementById('ctTaxData').textContent) || []; } catch (e) { tax = []; }

    var SIDO_ORDER = ['서울특별시', '경기도', '인천광역시', '부산광역시', '대구광역시', '대전광역시', '울산광역시', '세종특별자치시', '강원특별자치도', '충청북도', '충청남도', '전북특별자치도', '전남광주통합특별시', '경상북도', '경상남도', '제주특별자치도'];

    var state = { tab: 'gov', q: '', sido: '', limit: PAGE_SIZE };

    var elSearch = document.getElementById('ctSearch');
    var elClear = document.getElementById('ctClear');
    var elChips = document.getElementById('ctChips');
    var elCount = document.getElementById('ctCount');
    var elList = document.getElementById('ctList');
    var elMore = document.getElementById('ctMore');
    var tabGov = document.getElementById('ctTabGov');
    var tabTax = document.getElementById('ctTabTax');

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    function norm(v) {
        return String(v == null ? '' : v).toLowerCase().replace(/\s+/g, ' ').trim();
    }
    function firstTel(tel) {
        var s = String(tel || '').trim();
        if (!s) return '';
        return s.split(/[,~\/\s]/)[0];
    }
    function telHref(tel) {
        return 'tel:' + firstTel(tel).replace(/[^0-9+]/g, '');
    }
    function isMultiTel(tel) {
        var s = String(tel || '').trim();
        return /[,~\/]/.test(s);
    }
    function displayGovName(x) {
        if (x.sigungu === '시청' || x.sigungu === '도청') return x.sido + '청';
        return x.sigungu;
    }

    /* ---------- 데이터 준비 ---------- */
    var govItems = gov.map(function (x) {
        var name = displayGovName(x);
        return {
            raw: x,
            name: name,
            sido: x.sido || '',
            dept: x.dept || '',
            tel: x.tel || '',
            fax: x.fax || '',
            faxFallback: !!x.fax_fallback,
            hay: norm([x.sido, x.sigungu, x.dept, name, x.tel, x.fax].join(' '))
        };
    });
    var taxItems = tax.map(function (x) {
        var isOffice = /청$/.test(x.name || '');
        return {
            raw: x,
            name: x.name || '',
            kind: isOffice ? '지방국세청' : '세무서',
            addr: x.addr || '',
            zip: x.zip || '',
            tel: x.tel || '',
            fax: x.fax || '',
            area: x.area || '',
            hay: norm([x.name, isOffice ? '지방국세청' : '세무서', x.addr, x.zip, x.area, x.tel, x.fax].join(' '))
        };
    });

    /* ---------- 시도 칩 ---------- */
    var sidoCounts = {};
    govItems.forEach(function (it) { sidoCounts[it.sido] = (sidoCounts[it.sido] || 0) + 1; });
    var sidoList = SIDO_ORDER.filter(function (s) { return sidoCounts[s]; });
    Object.keys(sidoCounts).forEach(function (s) { if (sidoList.indexOf(s) < 0) sidoList.push(s); });

    function buildChips() {
        var html = '<button type="button" class="ct-chip is-on" data-sido="" data-role="none" aria-pressed="true">전체 <small>' + govItems.length + '</small></button>';
        sidoList.forEach(function (s) {
            html += '<button type="button" class="ct-chip" data-sido="' + esc(s) + '" data-role="none" aria-pressed="false">' + esc(s) + ' <small>' + sidoCounts[s] + '</small></button>';
        });
        elChips.innerHTML = html;
    }

    /* ---------- 카드 ---------- */
    function faxRow(fax, fallback) {
        if (!fax) {
            return '<div class="ct-fax-row"><span class="ct-fax-none">FAX 미기재 · 전화 후 확인</span></div>';
        }
        return '<div class="ct-fax-row">' +
            '<span class="ct-fax-label">FAX</span>' +
            '<span class="ct-fax-num">' + esc(fax) + '</span>' +
            (fallback ? '<span class="ct-fax-note">구 행정구역 기준</span>' : '') +
            '<button type="button" class="ct-copy" data-fax="' + esc(fax) + '" data-role="none" aria-label="FAX 번호 복사">복사</button>' +
            '</div>';
    }

    function govCard(it) {
        var x = it.raw;
        var html = '<article class="ct-card">';
        html += '<div class="ct-top"><span class="ct-sido">' + esc(it.sido) + '</span>' +
            (x.merged ? '<span class="ct-badge">부서명 통합 표기</span>' : '') + '</div>';
        html += '<h4 class="ct-name">' + esc(it.name) + '</h4>';
        if (it.dept) {
            html += '<p class="ct-dept"><span>담당부서</span>' + esc(it.dept) + '</p>';
        }
        if (it.tel) {
            html += '<a class="ct-tel" href="' + esc(telHref(it.tel)) + '" data-ajax="false">📞 ' + esc(firstTel(it.tel)) + '</a>';
            if (isMultiTel(it.tel)) {
                html += '<p class="ct-raw">연락처: ' + esc(it.tel) + '</p>';
            }
        }
        html += faxRow(it.fax, it.faxFallback);
        html += '</article>';
        return html;
    }

    function taxCard(it) {
        var html = '<article class="ct-card">';
        html += '<div class="ct-top"><span class="ct-sido">' + esc(it.kind) + '</span></div>';
        html += '<h4 class="ct-name">' + esc(it.name) + (it.kind === '세무서' ? '<small>세무서</small>' : '') + '</h4>';
        if (it.addr) {
            html += '<p class="ct-addr">' + (it.zip ? '(' + esc(it.zip) + ') ' : '') + esc(it.addr) + '</p>';
        }
        if (it.area) {
            html += '<p class="ct-area"><span>관할구역</span>' + esc(it.area) + '</p>';
        }
        if (it.tel) {
            html += '<a class="ct-tel" href="' + esc(telHref(it.tel)) + '" data-ajax="false">📞 ' + esc(firstTel(it.tel)) + '</a>';
        }
        html += faxRow(it.fax, false);
        html += '</article>';
        return html;
    }

    /* ---------- 필터 ---------- */
    function currentMatches() {
        var tokens = norm(state.q).split(' ').filter(function (t) { return t.length > 0; });
        var src = state.tab === 'gov' ? govItems : taxItems;
        return src.filter(function (it) {
            if (state.tab === 'gov' && state.sido && it.sido !== state.sido) return false;
            for (var i = 0; i < tokens.length; i++) {
                if (it.hay.indexOf(tokens[i]) < 0) return false;
            }
            return true;
        });
    }

    function render() {
        var matches = currentMatches();
        var shown = matches.slice(0, state.limit);
        var isGov = state.tab === 'gov';

        elList.innerHTML = shown.map(isGov ? govCard : taxCard).join('');
        if (!matches.length) {
            elList.innerHTML = '<div class="ct-empty">검색 결과가 없습니다.<br>시·군·구 이름이나 기관명을 줄여서 검색해 보세요. (예: 부천, 종로, 수도권)</div>';
        }

        var label = state.q.trim() ? '‘' + esc(state.q.trim()) + '’ 검색 결과' : (isGov ? (state.sido ? esc(state.sido) : '지자체 담당부서 전체') : '세무서 전체');
        if (matches.length) {
            elCount.innerHTML = label + ' · <b>' + matches.length + '</b>곳' + (matches.length > shown.length ? ' (지금 ' + shown.length + '곳 표시)' : '');
        } else {
            elCount.innerHTML = label + ' · <b>0</b>곳';
        }

        if (matches.length > shown.length) {
            elMore.hidden = false;
            elMore.textContent = '더 보기 (' + matches.length + '곳 중 ' + shown.length + '곳 표시 · 남은 ' + (matches.length - shown.length) + '곳)';
        } else {
            elMore.hidden = true;
        }
    }

    function resetAndRender() {
        state.limit = PAGE_SIZE;
        render();
    }

    /* ---------- 탭 ---------- */
    function setTab(tab) {
        state.tab = tab;
        var isGov = tab === 'gov';
        tabGov.classList.toggle('is-on', isGov);
        tabTax.classList.toggle('is-on', !isGov);
        tabGov.setAttribute('aria-selected', isGov ? 'true' : 'false');
        tabTax.setAttribute('aria-selected', !isGov ? 'true' : 'false');
        elChips.hidden = !isGov;
        elSearch.placeholder = isGov
            ? '시·도, 시·군·구, 부서명 검색 (예: 부천)'
            : '세무서명, 주소, 관할구역 검색 (예: 부천, 강남)';
        resetAndRender();
    }
    tabGov.addEventListener('click', function () { if (state.tab !== 'gov') setTab('gov'); });
    tabTax.addEventListener('click', function () { if (state.tab !== 'tax') setTab('tax'); });

    /* ---------- 검색 ---------- */
    function onSearchInput() {
        state.q = elSearch.value || '';
        elClear.hidden = state.q.length === 0;
        resetAndRender();
    }
    elSearch.addEventListener('input', onSearchInput);
    elSearch.addEventListener('search', onSearchInput);
    elSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); onSearchInput(); }
    });
    elClear.addEventListener('click', function () {
        elSearch.value = '';
        state.q = '';
        elClear.hidden = true;
        resetAndRender();
        elSearch.focus();
    });

    /* ---------- 시도 칩 ---------- */
    elChips.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.ct-chip') : null;
        if (!btn) return;
        state.sido = btn.getAttribute('data-sido') || '';
        var all = elChips.querySelectorAll('.ct-chip');
        for (var i = 0; i < all.length; i++) {
            var on = all[i] === btn;
            all[i].classList.toggle('is-on', on);
            all[i].setAttribute('aria-pressed', on ? 'true' : 'false');
        }
        resetAndRender();
    });

    /* ---------- 더 보기 ---------- */
    elMore.addEventListener('click', function () {
        state.limit += PAGE_SIZE;
        render();
    });

    /* ---------- FAX 복사 ---------- */
    function markCopied(btn) {
        var prev = btn.getAttribute('data-label') || btn.textContent;
        btn.setAttribute('data-label', prev);
        btn.textContent = '복사됨 ✓';
        btn.classList.add('is-done');
        setTimeout(function () {
            btn.textContent = prev;
            btn.classList.remove('is-done');
        }, 1600);
    }
    function legacyCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '0';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        try { ta.setSelectionRange(0, text.length); } catch (e) {}
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
    }
    elList.addEventListener('click', function (e) {
        var btn = e.target.closest ? e.target.closest('.ct-copy') : null;
        if (!btn) return;
        var fax = btn.getAttribute('data-fax') || '';
        if (!fax) return;
        var done = function (ok) {
            if (ok) { markCopied(btn); }
            else {
                btn.textContent = '직접 복사';
                setTimeout(function () { btn.textContent = '복사'; }, 1600);
            }
        };
        try {
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(fax).then(function () { done(true); }, function () { done(legacyCopy(fax)); });
                return;
            }
        } catch (err) {}
        done(legacyCopy(fax));
    });

    buildChips();
    setTab('gov');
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
