<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 

/*
 * 민원법정서식 검색 (렌트홈 '알림마당 > 민원법정서식' 16건, 2026.12.27 원문 조회 기준)
 * 출처: https://www.renthome.go.kr/webportal/bbs/frmtDownload/frmtDownloadList.open
 *       (각 서식 상세: frmtDownloadDetail.open?lglFrmtNo=...&atchFilNo=...)
 * - DB·로그인 없이 클라이언트에서 즉시 검색·분류 필터한다.
 * - 서식 파일(HWP/PDF) 다운로드는 렌트홈 공식 상세페이지에서 진행한다.
 */
$renthome_root = "https://www.renthome.go.kr";
$renthome_forms_list = $renthome_root . "/webportal/bbs/frmtDownload/frmtDownloadList.open";
$renthome_minwon_guide = $renthome_root . "/webportal/cont/cvplInfGdncView.open";
$renthome_main = $renthome_root . "/webportal/main/portalMainList.open";
$renthome_minwon_base = $renthome_root . "/webportal/minwon/rqs/";

$fm_cats = array(
    'all'  => '전체',
    'reg'  => '등록',
    'chg'  => '변경',
    'cntr' => '임대차신고',
    'ersr' => '말소',
    'trns' => '양도',
    'grt'  => '보증보험',
);

/* 렌트홈 목록(rnum) 순서가 아니라 상황별 묶음 순서로 정리했다. date 는 렌트홈 서식명에 표기된 개정일. */
$fm_forms = array(
    // ---------- 등록 ----------
    array(
        'cat'   => 'reg',
        'name'  => '임대사업자 등록신청서',
        'date'  => '2025.06.04',
        'biji'  => '별지 제1호서식',
        'use'   => '임대사업자 등록을 신청할 때 내는 기본 신청서입니다. 등록하려는 민간임대주택·사업자 정보와 첨부서류를 함께 제출합니다.',
        'to'    => '임대사업자 주소지 관할 시·군·구청(임대주택 소재지 관할 지자체에서도 접수) 또는 렌트홈 온라인 민원신청',
        'when'  => '임대 개시 전 신청(등록일이 임대개시일). 이미 임대 중인 주택은 등록 후 3개월 내 임대차계약 신고',
        'kw'    => '신규 신청 시작 최초 등록증 발급',
        'lgl'   => 19,
        'atch'  => 10855,
        'minwon' => 'rtsRegist/insertRtsRegistView.do',
        'minwon_label' => '등록신청 민원',
    ),
    array(
        'cat'   => 'reg',
        'name'  => '임대사업자 등록대장',
        'date'  => '2022.01.14',
        'biji'  => '별지 제2호서식',
        'use'   => '시·군·구청이 임대사업자 등록 내용을 관리하는 「임대사업자 등록대장」 서식입니다. 민원인이 제출하는 서식이 아닙니다.',
        'to'    => '시·군·구청 보관(행정 관리용)',
        'when'  => '등록 처리 시',
        'kw'    => '대장 관리 행정',
        'lgl'   => 18,
        'atch'  => 10854,
        'minwon' => '',
        'minwon_label' => '',
    ),
    array(
        'cat'   => 'reg',
        'name'  => '임대사업자 등록증',
        'date'  => '2023.11.20',
        'biji'  => '별지 제3호서식',
        'use'   => '등록 심사를 마친 시·군·구청장이 임대사업자에게 발급하는 「임대사업자 등록증」입니다.',
        'to'    => '시·군·구청 발급 → 임대사업자 교부',
        'when'  => '등록 처리 완료 시. 별도 등록증 발급신청 시 등록면허세 신고·납부 후 발급',
        'kw'    => '등록증 발급신청 면허세',
        'lgl'   => 17,
        'atch'  => 10853,
        'minwon' => 'rgstcrfnissu/openRgstCrfnIssuInsert.do',
        'minwon_label' => '등록증 발급신청 민원',
    ),
    // ---------- 변경 ----------
    array(
        'cat'   => 'chg',
        'name'  => '임대사업자 등록사항 변경신고서',
        'date'  => '2025.06.04',
        'biji'  => '별지 제4호서식',
        'use'   => '주소·명칭·임대주택 등 등록사항이 바뀌었을 때 변경 내용을 신고하는 서식입니다. 변경사항을 증명할 수 있는 서류를 첨부합니다.',
        'to'    => '임대사업자 주소지 관할 시·군·구청(주소 변경은 전입지 관할) 또는 임대주택 소재지 관할 시·군·구청 · 렌트홈 온라인',
        'when'  => '변경 사유가 발생한 날부터 30일 이내 (시행령 제4조제7항)',
        'kw'    => '변경신고 주소 명칭 30일',
        'lgl'   => 16,
        'atch'  => 10852,
        'minwon' => 'rtsRegistChange/rtsRegistChangeInsert.do',
        'minwon_label' => '변경신고 민원',
    ),
    // ---------- 임대차신고 ----------
    array(
        'cat'   => 'cntr',
        'name'  => '표준임대차계약서',
        'date'  => '2025.10.31',
        'biji'  => '별지 제24호서식',
        'use'   => '등록임대주택의 임대차계약에 반드시 사용해야 하는 표준 계약서입니다. 사용하지 않으면 1,000만원 이하 과태료입니다.',
        'to'    => '임차인과 계약 작성 → 임대차계약 신고 시 첨부(시·군·구청 또는 렌트홈)',
        'when'  => '임대차계약 체결 시마다 (2025.10.31 개정 서식)',
        'kw'    => '계약서 표준 계약 작성 과태료',
        'lgl'   => 1,
        'atch'  => 11787,
        'minwon' => 'rntcntrctstmnt/openRntCntrctStmntInsert.do',
        'minwon_label' => '계약신고 민원',
    ),
    array(
        'cat'   => 'cntr',
        'name'  => '임대차계약 신고서(신고증명서)·변경신고서(변경신고증명서)',
        'date'  => '2020.12.10',
        'biji'  => '별지 제21호서식',
        'use'   => '임대차계약 체결(최초) 또는 계약 변경 내용을 신고하는 서식입니다. 신고증명서·변경신고증명서를 함께 씁니다.',
        'to'    => '임대주택 소재지 관할 시·군·구청 방문 또는 렌트홈 온라인 (표준임대차계약서 사본 첨부)',
        'when'  => '계약 체결·변경일부터 3개월 이내. 100세대 이상 단지 대규모 사업자는 변경 체결일 1개월 전 사전신고',
        'kw'    => '계약 신고 최초 변경 3개월 묵시적 갱신 재계약',
        'lgl'   => 8,
        'atch'  => 11021,
        'minwon' => 'rntcntrctstmnt/openRntCntrctStmntInsert.do',
        'minwon_label' => '계약신고 민원',
    ),
    array(
        'cat'   => 'cntr',
        'name'  => '임대차계약 신고대장',
        'date'  => '2020.12.10',
        'biji'  => '별지 제22호서식',
        'use'   => '시·군·구청이 임대차계약 신고 내용을 관리하는 「임대차계약 신고대장」 서식입니다. 민원인이 제출하는 서식이 아닙니다.',
        'to'    => '시·군·구청 보관(행정 관리용)',
        'when'  => '계약 신고 처리 시',
        'kw'    => '대장 관리 행정',
        'lgl'   => 7,
        'atch'  => 11022,
        'minwon' => '',
        'minwon_label' => '',
    ),
    array(
        'cat'   => 'cntr',
        'name'  => '임대차계약 신고이력 확인서 발급신청서',
        'date'  => '2019.03.20',
        'biji'  => '별지 제23호서식',
        'use'   => '그동안의 임대차계약 신고 이력 확인서를 발급받기 위해 내는 신청서입니다.',
        'to'    => '관할 시·군·구청 또는 렌트홈 온라인',
        'when'  => '필요할 때 수시 신청(발급 신청 시)',
        'kw'    => '이력 확인서 발급 신청',
        'lgl'   => 6,
        'atch'  => 11023,
        'minwon' => 'rntCntrctStmntHist/rntCntrctStmntHistRgstView.do',
        'minwon_label' => '확인서 발급 민원',
    ),
    array(
        'cat'   => 'cntr',
        'name'  => '임대차계약 신고이력 확인서',
        'date'  => '2022.01.14',
        'biji'  => '별지 제23호의2서식',
        'use'   => '임대차계약 신고 이력이 확인되었음을 시·군·구청이 발급하는 확인서입니다.',
        'to'    => '시·군·구청 발급',
        'when'  => '발급신청 후',
        'kw'    => '이력 확인서 발급 증명',
        'lgl'   => 5,
        'atch'  => 11024,
        'minwon' => '',
        'minwon_label' => '',
    ),
    array(
        'cat'   => 'cntr',
        'name'  => '행정정보 공동이용 사전동의서(준주택·오피스텔 임차인 실제 거주여부 확인용)',
        'date'  => '2026.02.09',
        'biji'  => '별지 제12호서식',
        'use'   => '오피스텔 등 준주택의 임대차계약 신고 시 임차인의 실제 거주 여부를 확인하기 위해 받는 행정정보 공동이용 동의서입니다(임차인 서명).',
        'to'    => '임대차계약 신고 시 관할 시·군·구청에 첨부(오피스텔·준주택)',
        'when'  => '계약 신고 시(계약 체결·변경일부터 3개월 이내)',
        'kw'    => '오피스텔 준주택 거주 확인 주민등록초본 계약신고',
        'lgl'   => 0,
        'atch'  => 11026,
        'minwon' => 'rntcntrctstmnt/openRntCntrctStmntInsert.do',
        'minwon_label' => '계약신고 민원',
    ),
    // ---------- 말소 ----------
    array(
        'cat'   => 'ersr',
        'name'  => '임대사업자 등록(전부·일부) 말소 신청서',
        'date'  => '2020.12.10',
        'biji'  => '별지 제6호의7서식',
        'use'   => '등록한 임대주택 전부 또는 일부를 임대사업자 등록에서 말소 신청할 때 쓰는 서식입니다.',
        'to'    => '관할 시·군·구청 · 렌트홈 온라인',
        'when'  => '등록 후 3개월 이내(임대차계약이 있으면 임차인 동의 필요). 임대의무기간 중에는 경제적 사정 등 법정 사유가 있을 때',
        'kw'    => '말소 전부 일부 해제',
        'lgl'   => 15,
        'atch'  => 10851,
        'minwon' => 'rntbizmnrgstersr/selectRntBizmnRgstErsrView.do',
        'minwon_label' => '말소신청 민원',
    ),
    array(
        'cat'   => 'ersr',
        'name'  => '임대사업자의 등록 말소 신청에 관한 임차인 동의서',
        'date'  => '2020.12.10',
        'biji'  => '별지 제6호의8서식',
        'use'   => '임대차계약이 있는 상태에서 등록 말소를 신청할 때 임차인의 동의를 받는 서식입니다.',
        'to'    => '관할 시·군·구청(말소 신청서에 첨부)',
        'when'  => '임대 중 말소 신청 시',
        'kw'    => '말소 임차인 동의',
        'lgl'   => 13,
        'atch'  => 10850,
        'minwon' => '',
        'minwon_label' => '',
    ),
    // ---------- 양도 ----------
    array(
        'cat'   => 'trns',
        'name'  => '민간임대주택 양도신고서',
        'date'  => '2019.03.20',
        'biji'  => '별지 제19호서식',
        'use'   => '등록임대주택을 양도(매각)할 때 시·군·구청에 신고하는 서식입니다.',
        'to'    => '관할 시·군·구청 · 렌트홈 온라인',
        'when'  => '등기접수일 전까지 신고 (미신고 시 임대주택당 100만원 이하 과태료)',
        'kw'    => '양도 매매 매각 신고',
        'lgl'   => 11,
        'atch'  => 10849,
        'minwon' => 'trnsfrStmnt/selectTrnsfrStmnt.do',
        'minwon_label' => '양도신고 민원',
    ),
    array(
        'cat'   => 'trns',
        'name'  => '민간임대주택 양도허가 신청서',
        'date'  => '2020.12.10',
        'biji'  => '별지 제20호서식',
        'use'   => '임대의무기간 중 임대사업자가 아닌 자에게 양도하려고 시·군·구청장의 허가를 받을 때 쓰는 서식입니다.',
        'to'    => '관할 시·군·구청 · 렌트홈 온라인',
        'when'  => '양도 전 사전 허가 (허가 없이 비사업자에게 양도 시 주택당 3,000만원 과태료)',
        'kw'    => '양도 허가 비사업자 매매 매각',
        'lgl'   => 10,
        'atch'  => 10848,
        'minwon' => 'trnsfrPrmisn/selectTrnsfrPrmisn.do',
        'minwon_label' => '양도허가 민원',
    ),
    // ---------- 보증보험 ----------
    array(
        'cat'   => 'grt',
        'name'  => '임대보증금 일부보증에 대한 임차인 동의서',
        'date'  => '2022.01.14',
        'biji'  => '별지 제25호서식',
        'use'   => '담보권 설정금액과 임대보증금을 합한 금액에서 주택가격의 60%를 뺀 금액을 보증대상으로 하는 ‘일부보증’에 임차인이 동의할 때 쓰는 서식입니다.',
        'to'    => '임대보증금 보증 가입 신청 시 임차인이 서명·날인 (시행규칙 제20조의2제1항)',
        'when'  => '보증 가입 신청 시',
        'kw'    => '일부보증 보증보험 동의 HUG 임차인',
        'lgl'   => 21,
        'atch'  => 10857,
        'minwon' => '',
        'minwon_label' => '',
    ),
    array(
        'cat'   => 'grt',
        'name'  => '임대보증금 보증 미가입에 대한 임차인 동의서(보증금이 우선변제금 이하인 경우)',
        'date'  => '2023.11.20',
        'biji'  => '별지 제25호의2서식',
        'use'   => '임대보증금이 주택임대차보호법상 우선변제금 이하이어서 보증 가입 의무가 면제되는 경우, 임차인의 미가입 동의를 받는 서식입니다.',
        'to'    => '임대사업자가 임차인의 동의를 받아 보관(보증 가입 면제 대상임을 확인할 때 제출)',
        'when'  => '보증 가입 면제 대상 확인 시(시행규칙 제20조의2제2항)',
        'kw'    => '보증 미가입 우선변제금 면제 동의 임차인',
        'lgl'   => 20,
        'atch'  => 11786,
        'minwon' => '',
        'minwon_label' => '',
    ),
);

function fm_e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$fm_cat_counts = array();
foreach ($fm_forms as $f) {
    $k = $f['cat'];
    if (!isset($fm_cat_counts[$k])) { $fm_cat_counts[$k] = 0; }
    $fm_cat_counts[$k]++;
}
$fm_total = count($fm_forms);
$fm_today = "2026.12.27";
?>   

<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
    /* 법정서식 검색 */
    body .fm-basis { display: inline-block; margin: 0 0 8px !important; padding: 3px 9px; border-radius: 999px; background: #EFF4FF; border: 1px solid #BFDBFE; color: #1E3A8A; font-size: 11.5px; font-weight: 800; line-height: 1.45; }
    body .fm-sum { margin: 0 0 10px !important; padding: 11px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 12.5px; line-height: 1.65; color: #334155; word-break: keep-all; box-shadow: 0 2px 8px rgba(15,23,42,.04); }
    body .fm-sum b { color: #1E3A8A; }

    body .fm-tools { position: sticky; top: 0; z-index: 60; margin: 0 -12px 8px !important; padding: 8px 12px 2px; background: #F4F6FA; border-bottom: 1px solid #E2E8F0; }
    body .fm-search-wrap { position: relative; margin: 0 0 8px !important; }
    body .fm-search-wrap input#fmSearch { width: 100% !important; height: 48px !important; min-height: 48px !important; margin: 0 !important; padding: 10px 44px 10px 14px !important; background: #FFFFFF !important; border: 1.5px solid #CBD5E1 !important; border-radius: 12px !important; box-shadow: 0 2px 8px rgba(15,23,42,.05) !important; font-family: inherit !important; font-size: 15px !important; font-weight: 700 !important; color: #0F172A !important; box-sizing: border-box !important; -webkit-appearance: none; appearance: none; }
    body .fm-search-wrap input#fmSearch:focus { outline: none !important; border-color: #2563EB !important; box-shadow: 0 0 0 3px rgba(37,99,235,.18) !important; }
    body .fm-search-wrap input#fmSearch::placeholder { color: #94A3B8; font-weight: 600; }
    body .fm-search-wrap input#fmSearch::-webkit-search-cancel-button { -webkit-appearance: none; appearance: none; }
    body .fm-search-clear { position: absolute; top: 50%; right: 8px; width: 34px; height: 34px; margin: 0 !important; padding: 0 !important; transform: translateY(-50%); border: none; border-radius: 50%; background: #E2E8F0; color: #475569; font-size: 18px; font-weight: 800; line-height: 1; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .fm-search-clear[hidden] { display: none !important; }

    body .fm-chips { display: flex; gap: 6px; margin: 0 0 6px !important; padding: 1px 1px 4px !important; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    body .fm-chips::-webkit-scrollbar { display: none; }
    body .fm-chip { flex: 0 0 auto; min-height: 36px; margin: 0 !important; padding: 6px 11px !important; border: 1px solid #CBD5E1; border-radius: 999px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 12.5px; font-weight: 800; line-height: 1.3; white-space: nowrap; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .fm-chip small { font-size: 11px; font-weight: 700; color: #94A3B8; margin-left: 2px; }
    body .fm-chip.is-on { background: #0F172A; border-color: #0F172A; color: #FFFFFF; }
    body .fm-chip.is-on small { color: #CBD5E1; }

    body .fm-count { margin: 0 0 8px !important; font-size: 12px; font-weight: 700; color: #64748B; }
    body .fm-count b { color: #1E3A8A; }

    body .fm-list { display: flex; flex-direction: column; gap: 9px; }
    body .fm-card { padding: 13px 13px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; box-shadow: 0 4px 16px rgba(30,58,138,.06); box-sizing: border-box; }
    body .fm-card[hidden] { display: none !important; }
    body .fm-top { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; margin: 0 0 6px; }
    body .fm-cat { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; line-height: 1.45; border: 1px solid transparent; }
    body .fm-cat-reg { background: #EFF4FF; border-color: #BFDBFE; color: #1E3A8A; }
    body .fm-cat-chg { background: #EEF2FF; border-color: #C7D2FE; color: #3730A3; }
    body .fm-cat-cntr { background: #ECFDF5; border-color: #A7F3D0; color: #047857; }
    body .fm-cat-ersr { background: #FFF7ED; border-color: #FED7AA; color: #C2410C; }
    body .fm-cat-trns { background: #F5F3FF; border-color: #DDD6FE; color: #6D28D9; }
    body .fm-cat-grt { background: #ECFEFF; border-color: #A5F3FC; color: #0E7490; }
    body .fm-date { display: inline-block; padding: 2px 7px; border-radius: 999px; background: #F1F5F9; border: 1px solid #E2E8F0; color: #475569; font-size: 11px; font-weight: 700; line-height: 1.45; }
    body .fm-biji { margin-left: auto; font-size: 11px; font-weight: 700; color: #64748B; white-space: nowrap; }
    body .fm-name { margin: 0 0 5px !important; padding: 0 !important; border: none !important; font-size: 16px; font-weight: 800; line-height: 1.4; color: #0F172A; letter-spacing: -.02em; word-break: keep-all; }
    body .fm-use { margin: 0 0 9px !important; font-size: 13px; line-height: 1.58; color: #334155; font-weight: 600; word-break: keep-all; }
    body .fm-meta { display: flex; flex-direction: column; gap: 6px; margin: 0 0 10px !important; padding: 8px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; }
    body .fm-meta div { display: flex; gap: 8px; align-items: flex-start; }
    body .fm-meta dt { flex: 0 0 42px; margin: 0 !important; padding: 0 !important; font-size: 11.5px; font-weight: 800; color: #1E3A8A; line-height: 1.55; }
    body .fm-meta dd { flex: 1 1 auto; min-width: 0; margin: 0 !important; font-size: 12.5px; line-height: 1.58; color: #0F172A; font-weight: 700; word-break: keep-all; }
    body .fm-actions { display: flex; flex-direction: column; gap: 6px; }
    body .fm-btn { display: flex; align-items: center; justify-content: center; gap: 5px; min-height: 44px; margin: 0 !important; padding: 8px 10px !important; border: 1.5px solid #CBD5E1; border-radius: 11px; background: #FFFFFF; color: #1E3A8A !important; font-size: 13px; font-weight: 800; line-height: 1.3; text-align: center; text-decoration: none !important; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    body .fm-btn em { font-style: normal; font-size: 11px; font-weight: 700; color: #64748B; }
    body .fm-btn-primary { background: #2563EB !important; border-color: #2563EB !important; color: #FFFFFF !important; box-shadow: 0 4px 12px rgba(37,99,235,.24); }
    body .fm-btn-primary em { color: #DBEAFE; }
    body .fm-btn:active { opacity: .85; }

    body .fm-empty { margin: 4px 0 0 !important; padding: 22px 12px; background: #FFFFFF; border: 1px dashed #CBD5E1; border-radius: 14px; text-align: center; color: #64748B; font-size: 13px; font-weight: 700; line-height: 1.6; word-break: keep-all; }
    body .fm-empty[hidden] { display: none !important; }

    body .fm-related { display: flex; flex-direction: column; gap: 6px; margin: 12px 0 0 !important; }
    body .fm-rel { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 44px; padding: 8px 12px !important; background: #FFFFFF !important; border: 1px solid #E2E8F0 !important; border-radius: 12px !important; color: #1E3A8A !important; font-size: 13px; font-weight: 800; line-height: 1.4; text-decoration: none !important; box-sizing: border-box; }
    body .fm-rel:after { content: "›"; flex: 0 0 auto; color: #94A3B8; font-size: 18px; font-weight: 800; }

    body .fm-src { margin: 12px 0 0 !important; padding: 11px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 11.5px; line-height: 1.7; color: #475569; word-break: keep-all; }
    body .fm-src p { margin: 0 0 4px !important; }
    body .fm-src p:last-child { margin-bottom: 0 !important; }
    body .fm-src a { color: #2563EB; font-weight: 700; }
</style>

        <h3>법정서식 검색</h3>

        <div class="ad-banner">
            <?php include($mainRoot . "/housRental/include/ad_banner_320x50.php"); ?>
        </div>

        <span class="fm-basis">기준일 <?php echo fm_e($fm_today); ?> · 렌트홈 민원법정서식 <?php echo (int)$fm_total; ?>건</span>

        <p class="fm-sum">
            렌트홈 <b>알림마당 &gt; 민원법정서식</b> <b><?php echo (int)$fm_total; ?>건</b>을 상황별로 묶고, 어떤 서식을 언제 어디에 내는지 한 줄씩 정리했습니다.
            검색창에 <b>서식명·상황</b>을 입력하거나 분류 칩을 눌러 바로 찾아보세요. 공식 서식 파일(HWP·PDF)은 카드의 <b>공식 서식 보기</b>에서 내려받습니다.
        </p>

        <div class="fm-tools">
            <div class="fm-search-wrap">
                <input type="search" id="fmSearch" data-role="none" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="서식명·상황 검색 (예: 등록, 계약신고, 말소)" aria-label="법정서식 검색">
                <button type="button" class="fm-search-clear" id="fmClear" data-role="none" aria-label="검색어 지우기" hidden>×</button>
            </div>

            <div class="fm-chips" id="fmChips" role="group" aria-label="서식 분류">
                <button type="button" class="fm-chip is-on" data-cat="all" data-role="none" aria-pressed="true">전체 <small><?php echo (int)$fm_total; ?></small></button>
<?php foreach ($fm_cats as $ck => $clabel) { if ($ck === 'all') { continue; } $cnt = isset($fm_cat_counts[$ck]) ? $fm_cat_counts[$ck] : 0; ?>
                <button type="button" class="fm-chip" data-cat="<?php echo fm_e($ck); ?>" data-role="none" aria-pressed="false"><?php echo fm_e($clabel); ?> <small><?php echo (int)$cnt; ?></small></button>
<?php } ?>
            </div>
        </div>

        <p class="fm-count" id="fmCount" aria-live="polite">전체 <b><?php echo (int)$fm_total; ?></b>건 표시 중</p>

        <div class="fm-list" id="fmList">
<?php foreach ($fm_forms as $f) {
    $cat_key = $f['cat'];
    $cat_label = isset($fm_cats[$cat_key]) ? $fm_cats[$cat_key] : '';
    $detail_url = $renthome_root . "/webportal/bbs/frmtDownload/frmtDownloadDetail.open?lglFrmtNo=" . (int)$f['lgl'] . "&atchFilNo=" . (int)$f['atch'];
    $minwon_url = $f['minwon'] !== '' ? ($renthome_minwon_base . $f['minwon']) : '';
?>
            <article class="fm-card" data-cat="<?php echo fm_e($cat_key); ?>">
                <div class="fm-top">
                    <span class="fm-cat fm-cat-<?php echo fm_e($cat_key); ?>"><?php echo fm_e($cat_label); ?></span>
                    <span class="fm-date">개정 <?php echo fm_e($f['date']); ?></span>
                    <span class="fm-biji"><?php echo fm_e($f['biji']); ?></span>
                </div>
                <h4 class="fm-name"><?php echo fm_e($f['name']); ?></h4>
                <p class="fm-use"><?php echo fm_e($f['use']); ?></p>
                <dl class="fm-meta">
                    <div><dt>제출처</dt><dd><?php echo fm_e($f['to']); ?></dd></div>
                    <div><dt>기한</dt><dd><?php echo fm_e($f['when']); ?></dd></div>
                </dl>
                <div class="fm-actions">
                    <a class="fm-btn fm-btn-primary" href="<?php echo fm_e($detail_url); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">공식 서식 보기 · 다운로드 <em>(HWP·PDF)</em> →</a>
<?php if ($minwon_url !== '') { ?>
                    <a class="fm-btn" href="<?php echo fm_e($minwon_url); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">렌트홈 <?php echo fm_e($f['minwon_label']); ?> →</a>
<?php } ?>
                </div>
            </article>
<?php } ?>
        </div>

        <p class="fm-empty" id="fmEmpty" hidden>검색 조건에 맞는 서식이 없습니다.<br>검색어를 줄이거나 다른 분류 칩을 눌러 보세요.</p>

        <div class="fm-related" aria-label="관련 페이지">
            <a class="fm-rel" href="/housRental/rentalDuty.php" data-ajax="false">⚠️ 임대사업자 의무·과태료 16종</a>
            <a class="fm-rel" href="/housRental/faq.php" data-ajax="false">💬 자주 묻는 질문(FAQ) 검색</a>
            <a class="fm-rel" href="/housRental/contacts.php" data-ajax="false">📍 내 지역 담당기관 검색</a>
        </div>

        <div class="fm-src">
            <p>※ <b><?php echo fm_e($fm_today); ?></b> 렌트홈 ‘알림마당 &gt; 민원법정서식’ 목록 <b><?php echo (int)$fm_total; ?>건</b> 조회값 기준입니다. 개정일은 렌트홈 서식명에 표기된 날짜이며, 별지 번호는 렌트홈 서식 상세의 공식 파일명 기준입니다.</p>
            <p>※ 서식 파일(HWP·PDF) 다운로드와 온라인 민원신청은 렌트홈 공식 페이지에서 진행됩니다. <b>온라인 민원신청은 PC에서만 가능</b>하며 로그인(공동인증서·금융인증서 등)이 필요합니다.</p>
            <p>원문: <a href="<?php echo fm_e($renthome_forms_list); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">민원법정서식 목록</a> · <a href="<?php echo fm_e($renthome_minwon_guide); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">민원신청 안내</a> · <a href="<?php echo fm_e($renthome_main); ?>" target="_blank" rel="noopener noreferrer" data-ajax="false">렌트홈 홈</a></p>
        </div>

<script>
(function () {
    'use strict';

    var state = { q: '', cat: 'all' };
    var elSearch = document.getElementById('fmSearch');
    var elClear = document.getElementById('fmClear');
    var elChips = document.getElementById('fmChips');
    var elCount = document.getElementById('fmCount');
    var elEmpty = document.getElementById('fmEmpty');
    var cards = Array.prototype.slice.call(document.querySelectorAll('#fmList .fm-card'));
    var chips = Array.prototype.slice.call(elChips.querySelectorAll('.fm-chip'));
    var TOTAL = cards.length;

    function norm(v) {
        return String(v == null ? '' : v).toLowerCase().replace(/\s+/g, ' ').trim();
    }
    cards.forEach(function (c) { c._hay = norm(c.textContent); });

    function catLabel(cat) {
        for (var i = 0; i < chips.length; i++) {
            if (chips[i].getAttribute('data-cat') === cat) {
                return chips[i].childNodes[0].textContent.replace(/\s+$/, '');
            }
        }
        return '';
    }

    function apply() {
        var tokens = norm(state.q).split(' ').filter(function (t) { return t; });
        var shown = 0;
        cards.forEach(function (c) {
            var okCat = state.cat === 'all' || c.getAttribute('data-cat') === state.cat;
            var okQ = true;
            for (var i = 0; i < tokens.length; i++) {
                if (c._hay.indexOf(tokens[i]) < 0) { okQ = false; break; }
            }
            var show = okCat && okQ;
            if (show) { c.removeAttribute('hidden'); shown++; }
            else { c.setAttribute('hidden', 'hidden'); }
        });
        var scope = state.cat === 'all' ? '전체' : catLabel(state.cat);
        if (tokens.length || state.cat !== 'all') {
            elCount.innerHTML = scope + (tokens.length ? ' · 검색 결과 ' : ' ') + '<b>' + shown + '</b>건 / 전체 ' + TOTAL + '건';
        } else {
            elCount.innerHTML = '전체 <b>' + TOTAL + '</b>건 표시 중';
        }
        if (shown === 0) { elEmpty.removeAttribute('hidden'); }
        else { elEmpty.setAttribute('hidden', 'hidden'); }
        if (elClear) {
            if (state.q.length) { elClear.removeAttribute('hidden'); }
            else { elClear.setAttribute('hidden', 'hidden'); }
        }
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
        var btn = e.target.closest ? e.target.closest('.fm-chip') : null;
        if (!btn) { return; }
        state.cat = btn.getAttribute('data-cat') || 'all';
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
