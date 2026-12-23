<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 

/*
 * 2026.12.21 렌트홈 원문 기준 의무 16종 (전면 교체)
 * 출처: https://www.renthome.go.kr/webportal/cont/ilgActStmntView.open (등록임대 불법행위 신고센터 16항목·과태료 표)
 *       https://www.renthome.go.kr/webportal/cont/dutyMttrGdncView.open (의무사항 안내)
 */
$renthome_duty_url = "https://www.renthome.go.kr/webportal/cont/dutyMttrGdncView.open";
$renthome_ilg_url  = "https://www.renthome.go.kr/webportal/cont/ilgActStmntView.open";

$duties = array(
    1 => array(
        'stage' => 'before',
        'title' => '부기등기',
        'desc'  => '임대사업자 등록을 한 주택의 소유권등기부에 임대사업자 등록 사실(부기등기)을 기재해야 합니다. (2020.12.10 이후)',
        'pen'   => '500만원 이하 과태료',
        'tiers' => array('200', '400', '500'),
        'law'   => '민간임대주택에 관한 특별법 제5조의2',
    ),
    2 => array(
        'stage' => 'before',
        'title' => '임대차계약 시 권리관계 등 설명',
        'desc'  => '임대차계약을 체결할 때 임대의무기간, 5% 증액 제한, 권리관계·선순위 보증금 등을 설명하고 임차인의 확인을 받아야 합니다. (2020.12.10 이후)',
        'pen'   => '500만원 이하 과태료',
        'tiers' => array('500', '500', '500'),
        'law'   => '민간임대주택에 관한 특별법 제48조',
    ),
    3 => array(
        'stage' => 'before',
        'title' => '표준임대차계약서 사용',
        'desc'  => '시행규칙 별지 제24호 표준임대차계약서 양식을 사용해야 합니다. (개정 2025.10.31)',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제47조',
    ),
    4 => array(
        'stage' => 'before',
        'title' => '임대차계약 신고',
        'desc'  => '계약 체결·변경일부터 3개월 이내에 지자체 방문 또는 렌트홈 온라인으로 신고해야 합니다. 재계약·묵시적 갱신도 포함됩니다. (100세대 이상 공동주택단지 대규모 사업자는 변경 체결일 1개월 전 사전신고)',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제46조',
    ),
    5 => array(
        'stage' => 'before',
        'title' => '임대주택 공급 신고',
        'desc'  => '30호 이상의 임대주택을 최초로 공급하려는 경우 임차인 모집 10일 전까지 신고해야 합니다.',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제42조',
    ),
    6 => array(
        'stage' => 'during',
        'title' => '임대료 증액 제한',
        'desc'  => '임대료(임대보증금·월 임대료)를 5% 초과하여 증액할 수 없고, 계약 또는 증액 후 1년 이내에는 증액할 수 없습니다. 보증금↔월세 전환 시에는 전환율(2026.11.26 기준 5.25% = 기준금리 3.25% + 2%)을 지켜야 합니다.',
        'pen'   => '3,000만원 이하 과태료',
        'tiers' => null,
        'tierNote' => '1·2·3차 구분 없음 (법정 상한 3,000만원)',
        'law'   => '민간임대주택에 관한 특별법 제44조',
    ),
    7 => array(
        'stage' => 'during',
        'title' => '임대의무기간 준수',
        'desc'  => '임대의무기간(6년 또는 10년 — 단기민간임대주택 6년, 장기일반·공공지원민간임대주택 10년) 중에 등록임대주택을 임대하지 않거나(본인 거주 포함) 무단으로 양도할 수 없습니다.',
        'pen'   => '임대주택당 3,000만원 이하 과태료',
        'tiers' => null,
        'tierNote' => '의무기간 중 미임대 — 주택당 3,000만원',
        'law'   => '민간임대주택에 관한 특별법 제43조',
    ),
    8 => array(
        'stage' => 'during',
        'title' => '임대차계약 유지',
        'desc'  => '임차인에게 귀책사유가 없는 한 임대차계약을 해제·해지하거나 재계약을 거절할 수 없습니다. (거절 사유 예: 월 임대료 3개월 이상 연체, 부대시설 고의 파손·멸실)',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제45조',
    ),
    9 => array(
        'stage' => 'during',
        'title' => '임대사업 목적 유지',
        'desc'  => '오피스텔 등 준주택을 등록한 경우 주거 용도로만 사용해야 합니다.',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제50조',
    ),
    10 => array(
        'stage' => 'during',
        'title' => '임대보증금 보증 가입',
        'desc'  => '등록임대주택의 임대보증금에 대한 보증에 가입해야 합니다. 기한은 등록 말소일, 임대 중이면 계약 종료일까지이며 원칙은 보증금 전액(일부 예외 있음)입니다.',
        'pen'   => '보증금의 10% 이하 과태료 (상한 3,000만원)',
        'tiers' => null,
        'tierNote' => '미가입 기간: 3개월 이하 보증금의 5% · 3개월 초과~6개월 7% · 6개월 초과 10% (총액 3,000만원 이하)',
        'law'   => '민간임대주택에 관한 특별법 제49조',
    ),
    11 => array(
        'stage' => 'during',
        'title' => '민간임대주택 관리',
        'desc'  => '300세대 이상 등 대통령령으로 정하는 규모의 임대주택단지는 관리업무를 위탁하거나 시·도지사의 인가를 받아 자체 관리해야 합니다.',
        'pen'   => '1년 이하 징역 또는 1,000만원 이하 벌금 (벌칙)',
        'tiers' => null,
        'tierNote' => '과태료가 아닌 벌칙 조항입니다.',
        'law'   => '민간임대주택에 관한 특별법 제51조',
    ),
    12 => array(
        'stage' => 'during',
        'title' => '보고·검사 요청 시 협조',
        'desc'  => '관리관청이 임대사업자에게 필요한 자료 제출을 요청하거나 관련 검사를 실시할 때 적극 협조해야 합니다.',
        'pen'   => '500만원 이하 과태료',
        'tiers' => array('100', '200', '300'),
        'law'   => '민간임대주택에 관한 특별법 제50조·제60조·제61조',
    ),
    13 => array(
        'stage' => 'during',
        'title' => '임차인대표회의 구성 통지',
        'desc'  => '임차인대표회의를 구성할 수 있다는 사실을 입주예정자의 과반이 입주한 날부터 30일 이내에 통지해야 합니다.',
        'pen'   => '100만원 이하 과태료',
        'tiers' => array('50', '70', '100'),
        'law'   => '민간임대주택에 관한 특별법 제52조',
    ),
    14 => array(
        'stage' => 'during',
        'title' => '임차인대표회의와 협의',
        'desc'  => '임차인대표회의가 구성된 경우 임대주택의 관리 등에 관하여 임차인대표회의와 협의해야 합니다.',
        'pen'   => '500만원 이하 과태료',
        'tiers' => array('500', '500', '500'),
        'law'   => '민간임대주택에 관한 특별법 제52조',
    ),
    15 => array(
        'stage' => 'during',
        'title' => '특별수선충당금 적립·인도',
        'desc'  => '장기수선계획에 따라 특별수선충당금을 적립하고 정해진 절차에 따라 인도해야 합니다.',
        'pen'   => '1,000만원 이하 과태료',
        'tiers' => array('500', '700', '1,000'),
        'law'   => '민간임대주택에 관한 특별법 제53조',
    ),
    16 => array(
        'stage' => 'after',
        'title' => '민간임대주택 양도 신고',
        'desc'  => '임대의무기간이 끝난 뒤 임대주택을 양도할 때(매매·증여·상속 등) 양도 신고를 해야 합니다.',
        'pen'   => '임대주택당 100만원 이하 과태료',
        'tiers' => null,
        'tierNote' => '양도신고 없이 양도 — 주택당 100만원',
        'law'   => '민간임대주택에 관한 특별법 제43조',
    ),
);

$stage_labels = array('before' => '계약 전', 'during' => '임대 중', 'after' => '종료 후');

function duty_h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>   


<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
    /* 의무·과태료 카드 (2026.12.21 렌트홈 기준) */
    body .duty-head-line { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin: -6px 0 10px !important; }
    body .duty-basis { display: inline-block; padding: 3px 9px; border-radius: 999px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1D4ED8; font-size: 11.5px; font-weight: 800; line-height: 1.45; }
    body .duty-sum { margin: 0 0 10px !important; padding: 10px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-left: 4px solid #2563EB; border-radius: 10px; font-size: 12.5px; line-height: 1.65; color: #334155; word-break: keep-all; }
    body .duty-sum b { color: #1E3A8A; font-weight: 800; }
    body .duty-open { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 46px; margin: 0 0 10px !important; padding: 8px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,.06); text-decoration: none !important; color: #0F172A !important; font-size: 13px; font-weight: 800; box-sizing: border-box; }
    body .duty-open span.ico { flex: 0 0 auto; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: #EFF4FF; font-size: 18px; }
    body .duty-open em { font-style: normal; color: #2563EB; font-size: 12px; font-weight: 800; white-space: nowrap; }
    body .duty-stage-bar { display: flex; gap: 6px; margin: 0 0 8px !important; padding: 0 !important; }
    body .duty-stage-btn { flex: 1 1 0; min-width: 0; min-height: 42px; margin: 0 !important; padding: 6px 4px !important; border: 1.5px solid #CBD5E1; border-radius: 11px; background: #FFFFFF; color: #334155; font-family: inherit; font-size: 12.5px; font-weight: 800; line-height: 1.25; text-align: center; box-shadow: none; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    body .duty-stage-btn small { display: block; font-size: 11px; font-weight: 700; color: #64748B; }
    body .duty-stage-btn.is-on { background: #2563EB; border-color: #2563EB; color: #FFFFFF; box-shadow: 0 4px 12px rgba(37,99,235,.25); }
    body .duty-stage-btn.is-on small { color: #DBEAFE; }
    body .duty-count { margin: 0 0 8px !important; font-size: 12px; font-weight: 700; color: #64748B; }
    body .duty-count b { color: #1E3A8A; }
    body .duty-card { margin: 0 0 10px !important; padding: 12px 13px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; box-shadow: 0 4px 16px rgba(30,58,138,.06); box-sizing: border-box; }
    body .duty-card[hidden] { display: none !important; }
    body .duty-card-top { display: flex; align-items: center; gap: 8px; margin: 0 0 7px; }
    body .duty-no { flex: 0 0 30px; width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9px; background: #EFF4FF; color: #1E3A8A; font-size: 14px; font-weight: 800; }
    body .duty-card h4 { flex: 1 1 auto; min-width: 0; margin: 0 !important; padding: 0 !important; font-size: 15.5px; font-weight: 800; line-height: 1.35; color: #0F172A; letter-spacing: -.02em; word-break: keep-all; }
    body .duty-tag { flex: 0 0 auto; padding: 2px 7px; border-radius: 999px; font-size: 11px; font-weight: 800; line-height: 1.45; white-space: nowrap; }
    body .duty-tag.st-before { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
    body .duty-tag.st-during { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
    body .duty-tag.st-after { background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; }
    body .duty-desc { margin: 0 0 9px !important; font-size: 13px; line-height: 1.68; color: #334155; word-break: keep-all; }
    body .duty-pen { padding: 9px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; }
    body .duty-pen-top { display: flex; flex-wrap: wrap; align-items: baseline; gap: 5px; margin: 0 0 4px; font-size: 12px; color: #64748B; font-weight: 700; }
    body .duty-pen-top strong { color: #B91C1C; font-size: 13.5px; font-weight: 800; }
    body .duty-tiers { display: flex; gap: 5px; margin: 6px 0 0; }
    body .duty-tier { flex: 1 1 0; min-width: 0; padding: 4px 3px; border-radius: 8px; background: #FFFFFF; border: 1px solid #E2E8F0; text-align: center; line-height: 1.3; }
    body .duty-tier i { display: block; font-style: normal; font-size: 10.5px; font-weight: 700; color: #64748B; }
    body .duty-tier b { display: block; font-size: 12.5px; font-weight: 800; color: #0F172A; white-space: nowrap; }
    body .duty-tier-note { margin: 4px 0 0 !important; font-size: 12px; line-height: 1.55; font-weight: 700; color: #334155; word-break: keep-all; }
    body .duty-law { margin: 7px 0 0 !important; font-size: 11.5px; line-height: 1.5; color: #64748B; }
    body .duty-notes { margin: 12px 0 0 !important; padding: 11px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; font-size: 12px; line-height: 1.68; color: #475569; word-break: keep-all; }
    body .duty-notes p { margin: 0 0 5px !important; }
    body .duty-notes p:last-child { margin-bottom: 0 !important; }
    body .duty-notes b { color: #1E3A8A; }
    body .duty-links { display: flex; flex-direction: column; gap: 7px; margin: 12px 0 0 !important; }
    body .duty-link { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 46px; padding: 9px 12px !important; background: #FFFFFF !important; border: 1px solid #E2E8F0 !important; border-radius: 12px !important; color: #1E3A8A !important; font-size: 13px; font-weight: 800; line-height: 1.4; text-decoration: none !important; box-shadow: 0 2px 8px rgba(15,23,42,.05); box-sizing: border-box; word-break: keep-all; }
    body .duty-link:after { content: "›"; flex: 0 0 auto; color: #94A3B8; font-size: 18px; font-weight: 800; }
    body .duty-tel { display: flex; align-items: center; justify-content: center; gap: 6px; min-height: 48px; margin: 7px 0 0 !important; padding: 10px 12px; background: #2563EB !important; border-radius: 12px !important; color: #FFFFFF !important; font-size: 14px; font-weight: 800; text-decoration: none !important; box-shadow: 0 4px 14px rgba(37,99,235,.28); box-sizing: border-box; }
    body .duty-src { margin: 10px 0 0 !important; font-size: 11.5px; line-height: 1.6; color: #64748B; word-break: keep-all; }
    body .duty-src a { color: #2563EB; font-weight: 700; }
</style>

        <h3>임대사업자 의무·과태료</h3>

        <div class="ad-banner">
            <?php include($mainRoot . "/housRental/include/ad_banner_320x50.php"); ?>
        </div>

        <div class="duty-head-line">
            <span class="duty-basis">기준일 2026.12.21 · 렌트홈 원문 확인</span>
        </div>

        <p class="duty-sum">
            렌트홈 <b>의무사항 안내</b>와 <b>불법행위 신고센터</b>에 흩어진 의무 <b>16종</b>을 한 화면에 모았습니다.
            단계를 눌러 계약 전·임대 중·종료 후 의무만 골라 볼 수 있고, 카드마다 <b>1·2·3차 과태료</b>와 <b>근거 조문</b>을 함께 적었습니다.
        </p>

        <a class="duty-open" href="tel:1670-8004" data-ajax="false">
            <span class="ico" aria-hidden="true">📞</span>
            <span style="flex:1 1 auto;min-width:0;">임대사업자 제도 상담 <b>1670-8004</b></span>
            <em>전화 걸기 ›</em>
        </a>

        <div class="duty-stage-bar" role="group" aria-label="의무 단계별 보기">
            <button type="button" class="duty-stage-btn is-on" data-stage="all" data-role="none" aria-pressed="true">전체<small>16종</small></button>
            <button type="button" class="duty-stage-btn" data-stage="before" data-role="none" aria-pressed="false">계약 전<small>5종</small></button>
            <button type="button" class="duty-stage-btn" data-stage="during" data-role="none" aria-pressed="false">임대 중<small>10종</small></button>
            <button type="button" class="duty-stage-btn" data-stage="after" data-role="none" aria-pressed="false">종료 후<small>1종</small></button>
        </div>
        <p class="duty-count" id="dutyCount">전체 <b>16</b>종 표시 중</p>

        <div id="dutyList">
<?php foreach ($duties as $no => $d) {
    $st = $d['stage'];
?>
            <section class="duty-card" data-stage="<?php echo duty_h($st); ?>" id="duty<?php echo (int)$no; ?>">
                <div class="duty-card-top">
                    <span class="duty-no"><?php echo (int)$no; ?></span>
                    <h4><?php echo duty_h($d['title']); ?></h4>
                    <span class="duty-tag st-<?php echo duty_h($st); ?>"><?php echo duty_h($stage_labels[$st]); ?></span>
                </div>
                <p class="duty-desc"><?php echo duty_h($d['desc']); ?></p>
                <div class="duty-pen">
                    <div class="duty-pen-top"><span>위반 시</span> <strong><?php echo duty_h($d['pen']); ?></strong></div>
<?php if (!empty($d['tiers'])) { ?>
                    <div class="duty-tiers">
                        <div class="duty-tier"><i>1차</i><b><?php echo duty_h($d['tiers'][0]); ?>만원</b></div>
                        <div class="duty-tier"><i>2차</i><b><?php echo duty_h($d['tiers'][1]); ?>만원</b></div>
                        <div class="duty-tier"><i>3차 이상</i><b><?php echo duty_h($d['tiers'][2]); ?>만원</b></div>
                    </div>
<?php } else { ?>
                    <p class="duty-tier-note"><?php echo duty_h($d['tierNote']); ?></p>
<?php } ?>
                </div>
                <p class="duty-law">근거: <?php echo duty_h($d['law']); ?></p>
            </section>
<?php } ?>
        </div>

        <div class="duty-notes">
            <p><b>참고</b> · 등록면허세: 임대사업자 등록증을 신규·양수·변경 발급받을 때 발급 전에 신고·납부해야 합니다.</p>
            <p>· 공공지원민간임대주택의 최초 임대료 기준 위반·증액 초과는 호수(1건 / 2~9건 / 10건 이상)에 따라 1차 500~2,000만원, 2차 1,000~3,000만원, 3차 이상 2,000~3,000만원으로 차등 부과됩니다.</p>
            <p>· 등록 신청 당시 계약이 없는 경우 산정한 임대보증금 상한을 넘기면 200 / 400 / 500만원(1·2·3차)의 과태료가 부과됩니다.</p>
            <p>· 과태료 금액과 부과 기준은 법령 개정에 따라 달라질 수 있으니, 처분 전에 반드시 렌트홈 원문과 관할 지자체 확인을 받으세요.</p>
        </div>

        <div class="duty-links">
            <a class="duty-link" href="<?php echo duty_h($renthome_duty_url); ?>" target="_blank" rel="noopener">렌트홈 의무사항 안내 원문 보기</a>
            <a class="duty-link" href="<?php echo duty_h($renthome_ilg_url); ?>" target="_blank" rel="noopener">렌트홈 불법행위 신고센터 (16종·과태료 표)</a>
            <a class="duty-tel" href="tel:1670-8004">📞 제도 상담 1670-8004 전화 걸기</a>
        </div>

        <p class="duty-src">출처: <a href="<?php echo duty_h($renthome_ilg_url); ?>" target="_blank" rel="noopener">렌트홈</a> (2026.12.21 원문 확인)</p>

<script>
(function () {
    var buttons = document.querySelectorAll('.duty-stage-btn');
    var cards = document.querySelectorAll('.duty-card');
    var countEl = document.getElementById('dutyCount');
    function apply(stage) {
        var shown = 0;
        for (var i = 0; i < cards.length; i++) {
            var ok = (stage === 'all') || (cards[i].getAttribute('data-stage') === stage);
            cards[i].hidden = !ok;
            if (ok) shown++;
        }
        for (var j = 0; j < buttons.length; j++) {
            var on = buttons[j].getAttribute('data-stage') === stage;
            buttons[j].classList.toggle('is-on', on);
            buttons[j].setAttribute('aria-pressed', on ? 'true' : 'false');
        }
        if (countEl) {
            var label = stage === 'all' ? '전체' : (stage === 'before' ? '계약 전' : (stage === 'during' ? '임대 중' : '종료 후'));
            countEl.innerHTML = label + ' <b>' + shown + '</b>종 표시 중';
        }
    }
    for (var k = 0; k < buttons.length; k++) {
        buttons[k].addEventListener('click', function () {
            apply(this.getAttribute('data-stage'));
        });
    }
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
