<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 
 //https://www.renthome.go.kr/webportal/minwon/common/popup/rncrgAtmcCalcPopup.open
 	/**
	
	총 수입: 50만원X12개월 = 600만원
	총 지출: 1억원 - 1000만원(보증금받은것) = 9000만원
	600만원/9000만원 = 0.666 *100 = 6.6%
	
	총 수입: 50만원X12개월 = 600만원 - 이자비용(7000만원X0.04=280만원) = 320만원.
	총 지출: 3000만원 -1000만원(보증금받은것) = 2000만원
	320만원/2000만원 = 약 0.16 *100 = 16%
	
	- 그래서 금리가 저렴하고, 부동산 가치가 올라가는 시기에는 대출금을 이용한 투자를 많이 하게 되는 것입니다.
	수익률이 차이가 많이나기 때문이죠.
	- 그렇지만, 대출금 비율이 너무 많을경우, 공실기간이 길어진다거나 할 경우,  위기가 닥칠수도 있습니다. 
	장단점이 있으니, 잘 생각하셔서 안전투자하는것이 좋겠지요. ^^
	**/
?>    

<!-- content -->
<div role="main" class="ui-content jqm-content">
 
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/common.css"> 
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/reset.css"> 
  
 
 

<script type="text/javascript">
 /**
 * 숫자를 한국 통화 형식으로 변환합니다. (예: 123,456,789)
 * @param {number} number
 * @returns {string} 포맷된 문자열
 */
function formatCurrency(number) {
    if (isNaN(number)) return '0원';
    // Math.round로 반올림하여 소수점 아래를 제거
    return Math.round(number).toLocaleString('ko-KR') + '원';
}

/**
 * 숫자를 한국 통화 형식으로 변환합니다. (예: 123,456,789)
 * @param {number} number
 * @returns {string} 포맷된 문자열
 */
function formatNumber(number) {
    if (isNaN(number)) return '0';
    return Math.round(number).toLocaleString('ko-KR');
}

/**
 * 숫자를 한글 금액으로 변환합니다.
 * @param {number} number
 * @returns {string} 한글 금액 문자열
 */
function numberToKorean(number) {
    if (isNaN(number) || number === 0) return '영원';
    
    const units = ['', '만', '억', '조', '경'];
    const digits = ['영', '일', '이', '삼', '사', '오', '육', '칠', '팔', '구'];
    
    let result = '';
    let unitIndex = 0;
    
    while (number > 0) {
        const remainder = number % 10000;
        if (remainder !== 0) {
            let unitStr = '';
            const thousands = Math.floor(remainder / 1000);
            const hundreds = Math.floor((remainder % 1000) / 100);
            const tens = Math.floor((remainder % 100) / 10);
            const ones = remainder % 10;
            
            if (thousands > 0) unitStr += digits[thousands] + '천';
            if (hundreds > 0) unitStr += digits[hundreds] + '백';
            if (tens > 0) unitStr += digits[tens] + '십';
            if (ones > 0) unitStr += digits[ones];
            
            result = unitStr + units[unitIndex] + result;
        }
        number = Math.floor(number / 10000);
        unitIndex++;
    }
    
    return result + '원';
}

/**
 * 입력 필드에 콤마 포맷팅을 적용합니다.
 */
function formatInput(input) {
    const value = input.value.replace(/,/g, '');
    const number = parseInt(value);
    
    if (!isNaN(number)) {
        input.value = formatNumber(number);
        // 한글 금액 표시 업데이트
        const koreanAmount = document.getElementById('koreanAmount');
        if (koreanAmount) {
            koreanAmount.textContent = numberToKorean(number);
        }
    }
}

/**
 * 임대보증금 보증 수수료를 계산하고 결과를 표시합니다.
 */
function calculateFee() {
    // 1. 입력 값 가져오기
    const depositInput = document.getElementById('deposit').value;
    const periodInput = document.getElementById('period').value;
    const rateInput = document.getElementById('rate').value;

    const deposit = parseFloat(depositInput.replace(/,/g, ''));
    const period = parseFloat(periodInput);
    // 연간 요율을 백분율에서 소수로 변환 (예: 0.128% -> 0.00128)
    const annualRate = parseFloat(rateInput) / 100; 

    // 2. 유효성 검사
    if (isNaN(deposit) || deposit <= 0) {
        alert('유효한 임대보증금액을 입력해 주세요.');
        document.getElementById('deposit').focus();
        return;
    }
    if (isNaN(period) || period <= 0) {
        alert('유효한 계약 기간을 입력해 주세요.');
        document.getElementById('period').focus();
        return;
    }

    // 3. 계산 로직
    // 총 보증 수수료 = 보증금 * 연간 요율 * 계약 기간 (년)
    const totalFee = deposit * annualRate * period;

    // 임대인(75%), 임차인(25%) 분담
    const lessorShare = totalFee * 0.75;
    const lesseeShare = totalFee * 0.25;

    // 4. 결과 표시
    document.getElementById('totalFee').textContent = formatCurrency(totalFee);
    document.getElementById('lessorFee').textContent = formatCurrency(lessorShare);
    document.getElementById('lesseeFee').textContent = formatCurrency(lesseeShare);
}
	
</script>
<style>
/* 임대보증금 보증 수수료 계산기 - 모바일 리뉴얼 스타일 */
.calculator-container {
    background-color: #FFFFFF;
    padding: 18px 16px 16px;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(30, 58, 138, .06);
    width: 100%;
    max-width: 520px;
    margin: 10px auto 16px;
    box-sizing: border-box;
    color: #0F172A;
}

.calculator-container h1 {
    color: #1E3A8A;
    text-align: center;
    margin: 0 0 8px;
    font-size: 1.32rem;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -.02em;
}

.calculator-container .note {
    color: #64748B;
    text-align: center;
    font-size: 12px;
    line-height: 1.6;
    margin: 0 0 22px;
    word-break: keep-all;
}

/* 입력 그룹 */
.calculator-container .input-group { margin-bottom: 18px; }

.calculator-container .input-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

.calculator-container .input-group input {
    width: 100%;
    min-height: 48px;
    padding: 12px 14px;
    background: #F8FAFC;
    border: 1.5px solid #CBD5E1;
    border-radius: 12px;
    box-sizing: border-box;
    font-size: 17px;
    font-weight: 700;
    color: #0F172A;
    max-width: 100%;
    -webkit-tap-highlight-color: transparent;
}

.calculator-container .input-group input:focus {
    border-color: #2563EB;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .18);
    outline: none;
}

.calculator-container .input-group input[readonly] {
    background: #EEF2F7;
    color: #64748B;
}

.calculator-container .rate-unit {
    display: block;
    margin-top: 6px;
    font-size: 12.5px;
    color: #64748B;
    font-weight: 600;
}

/* 계산 버튼 (jQuery Mobile .ui-btn 덮어쓰기 포함) */
.calculator-container button,
.calculator-container button.ui-btn {
    display: block !important;
    width: 100% !important;
    min-height: 52px !important;
    height: auto !important;
    margin: 0 !important;
    padding: 14px !important;
    background: #2563EB !important;
    background-image: none !important;
    color: #FFFFFF !important;
    border: none !important;
    border-radius: 14px !important;
    font-family: inherit !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    letter-spacing: -.01em;
    line-height: 1.2 !important;
    text-shadow: none !important;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(37, 99, 235, .28) !important;
    -webkit-tap-highlight-color: transparent;
}

.calculator-container button:active,
.calculator-container button.ui-btn:active {
    background: #1D4ED8 !important;
    transform: translateY(1px);
}

/* 결과 표시 영역 */
.calculator-container .results-container {
    margin-top: 26px;
    padding-top: 20px;
    border-top: 1px solid #E2E8F0;
}

.calculator-container .results-container h2 {
    text-align: center;
    color: #1E3A8A;
    margin: 0 0 16px;
    font-size: 1.15rem;
    font-weight: 800;
}

.calculator-container .result-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 14px 12px;
    border-radius: 14px;
    text-align: center;
    margin-bottom: 10px;
}

.calculator-container .result-box p {
    margin: 0 0 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #64748B;
}

.calculator-container .fee-value {
    font-size: 1.55rem;
    font-weight: 800;
    color: #1E3A8A;
    letter-spacing: -.02em;
}

.calculator-container .result-box.total {
    background: #EFF4FF;
    border: 2px solid #2563EB;
    margin-bottom: 14px;
    padding: 18px 12px;
    box-shadow: 0 6px 20px rgba(30, 58, 138, .12);
}

.calculator-container .result-box.total .fee-value { font-size: 1.8rem; }

.calculator-container .result-box.lessor {
    background: #ECFDF5;
    border-color: #A7F3D0;
}

.calculator-container .result-box.lessee {
    background: #FFFBEB;
    border-color: #FDE68A;
}

.calculator-container .result-box.lessor .fee-value { color: #047857; }
.calculator-container .result-box.lessee .fee-value { color: #B45309; }

/* 안내 섹션 */
.calculator-container .guidance-section {
    margin-top: 26px;
    padding-top: 20px;
    border-top: 2px solid #E2E8F0;
}

.calculator-container .guidance-section h2 {
    color: #1E3A8A;
    text-align: center;
    margin: 0 0 18px;
    font-size: 1.15rem;
    font-weight: 800;
}

.calculator-container .guidance-box {
    background: #F8FAFC;
    padding: 16px 14px;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    margin-bottom: 14px;
    border-left: 4px solid #2563EB;
    text-align: left;
}

.calculator-container .guidance-box.mandatory {
    border-left-color: #059669;
    background: #F0FDF9;
    border-color: #A7F3D0;
    border-left-color: #059669;
}

.calculator-container .guidance-box.exemption {
    border-left-color: #D97706;
    background: #FFFBEB;
    border-color: #FDE68A;
    border-left-color: #D97706;
}

.calculator-container .guidance-box h3 {
    margin: 0 0 10px;
    font-size: 1rem;
    font-weight: 800;
    color: #0F172A;
    border: none;
    padding: 0;
}

.calculator-container .guidance-box p {
    margin: 6px 0;
    font-size: 13.5px;
    line-height: 1.65;
    color: #334155;
}

.calculator-container .guidance-box ol {
    margin: 8px 0;
    padding-left: 20px;
}

.calculator-container .guidance-box li {
    margin: 8px 0;
    font-size: 13.5px;
    line-height: 1.65;
    color: #334155;
}

.calculator-container .guidance-box .note {
    font-size: 12px;
    color: #64748B;
    font-style: normal;
    text-align: left;
    margin: 10px 0 0;
    padding: 8px 10px;
    background-color: rgba(255, 255, 255, .8);
    border-radius: 8px;
}

/* 결과 박스 가로 배치 */
.calculator-container .result-row {
    display: flex;
    gap: 10px;
}

.calculator-container .result-row .result-box {
    flex: 1;
    margin-bottom: 0;
}

/* 모바일 최적화 */
@media (max-width: 600px) {
    .calculator-container {
        padding: 16px 12px 14px;
        margin: 6px auto 14px;
        border-radius: 14px;
    }

    .calculator-container h1 {
        font-size: 1.2rem;
    }

    .calculator-container .input-group { margin-bottom: 15px; }

    .calculator-container .input-group input {
        font-size: 16px;
    }

    .calculator-container .result-row {
        flex-direction: column;
        gap: 10px;
    }

    .calculator-container .fee-value { font-size: 1.35rem; }
    .calculator-container .result-box.total .fee-value { font-size: 1.55rem; }
    .calculator-container .guidance-box { padding: 14px 12px; }
}
</style>
    <div class="calculator-container">
        <h1>임대보증금 보증 수수료 계산기 🛡️</h1>
        <p class="note">* 실제 보증료율은 위 요소들을 종합하여 연 0.099%에서 최고 0.876% (개인 임대사업자 기준, HUG 상품별 상이) 등 넓은 범위 내에서 결정.</p>

        <div class="input-group">
            <label for="deposit">임대보증금 (원)</label>
            <input type="text" id="deposit" placeholder="보증금액 입력 (예: 100,000,000)" oninput="formatInput(this)" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            <div id="koreanAmount" style="margin-top: 5px; font-size: 0.9rem; color: #666; font-weight: bold;">영원</div>
        </div>

        <div class="input-group">
            <label for="period">계약 기간 (년)</label>
            <input type="number" id="period" value="2" min="1" max="10">
        </div>

        <div class="input-group">
            <label for="rate">연간 보증료율 (%)</label>
            <input type="number" id="rate" value="0.128" step="0.001" readonly title="예시 요율입니다.">
            <span class="rate-unit">% (예시 요율)</span>
        </div>

        <button onclick="calculateFee()">수수료 계산하기</button>

        <div id="results" class="results-container">
            <h2>💰 계산 결과</h2>
            <div class="result-box total">
                <p>총 보증 수수료 (2년간)</p>
                <div id="totalFee" class="fee-value">0원</div>
            </div>
            
            <div class="result-row">
                <div class="result-box lessor">
                    <p>임대인 부담금 (75%)</p>
                    <div id="lessorFee" class="fee-value">0원</div>
                </div>
                <div class="result-box lessee">
                    <p>임차인 부담금 (25%)</p>
                    <div id="lesseeFee" class="fee-value">0원</div>
                </div>
            </div>
        </div>

        <div class="guidance-section">
            <h2>필수 안내 및 면제 조건</h2>
            
            <div class="guidance-box mandatory">
                <h3>가입 의무 및 수수료 분담</h3>
                <p><strong>✅ 의무 대상:</strong> 2020년 8월 18일 이후 등록한 모든 민간임대주택</p>
                <p><strong>💰 수수료 분담:</strong> 임대인 75% / 임차인 25% (수수료는 보증금 수준 및 요율에 따라 달라짐)</p>
            </div>
            
            <div class="guidance-box exemption">
                <h3>가입 의무 면제 조건 (택 1)</h3>
                <ol>
                    <li>임대보증금이 「주택임대차보호법」상 <strong>최우선변제금액 이하</strong>이며, 임차인이 보증 가입을 하지 않는 것에 <strong>서면으로 동의</strong>한 경우.</li>
                    <li>임차인이 <strong>전세금 반환보증</strong>에 가입하고, 임대사업자가 해당 보증의 <strong>수수료 전액을 부담</strong>한 경우.</li>
                </ol>
                <p class="note">※ 최우선변제금액은 지역별, 선순위 담보권 설정 시점에 따라 달라집니다.</p>
            </div>
        </div>
    </div>
 
    <!-- <a href="#" title="닫기" class="pop-close"><i class="sp-ico ico-close"><em class="hide">x</em></i></a> -->

    출처 : <a href="https://www.renthome.go.kr/webportal/cont/rgstProcssGdncView.open">렌트홈 </a>
                            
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

