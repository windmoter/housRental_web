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
:root {
    --main-color: #007bff;
    --secondary-color: #f8f9fa;
    --lessor-color: #28a745;
    --lessee-color: #ffc107;
}

body {
    font-family: 'Malgun Gothic', '맑은 고딕', sans-serif;
    background-color: var(--secondary-color);
    margin: 0;
    padding: 10px;
    min-height: 100vh;
}

.calculator-container {
    background-color: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
    margin: 0 auto;
    box-sizing: border-box;
}

h1 {
    color: var(--main-color);
    text-align: center;
    margin-bottom: 20px;
    font-size: 1.8rem;
}

.note {
    color: #6c757d;
    text-align: center;
    font-size: 0.7rem;
    margin-bottom: 30px;
}

/* 입력 그룹 스타일 */
.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 1rem;
    max-width: 100%;
}

.input-group input:focus {
    border-color: var(--main-color);
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    outline: none;
}

.rate-unit {
    display: block;
    margin-top: 5px;
    font-size: 0.85rem;
    color: #888;
}

/* 버튼 스타일 */
button {
    width: 100%;
    padding: 15px;
    background-color: var(--main-color);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #0056b3;
}

/* 결과 표시 영역 */
.results-container {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.results-container h2 {
    text-align: center;
    color: #495057;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.result-box {
    background-color: var(--secondary-color);
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 10px;
}

.result-box p {
    margin: 0 0 5px 0;
    font-size: 0.9rem;
    color: #555;
}

.fee-value {
    font-size: 1.6rem;
    font-weight: 700;
    color: #333;
}

.result-box.total {
    background-color: #e3f2fd; /* Light Blue */
    border: 1px solid var(--main-color);
    margin-bottom: 20px;
}

.result-box.lessor {
    background-color: #d4edda; /* Light Green */
}

.result-box.lessee {
    background-color: #fff3cd; /* Light Yellow */
}

.result-box.lessor .fee-value {
    color: var(--lessor-color);
}

.result-box.lessee .fee-value {
    color: var(--lessee-color);
}

/* 안내 섹션 스타일 */
.guidance-section {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e9ecef;
}

.guidance-section h2 {
    color: var(--main-color);
    text-align: center;
    margin-bottom: 25px;
    font-size: 1.4rem;
}

.guidance-box {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid;
}

.guidance-box.mandatory {
    border-left-color: #28a745;
    background-color: #d4edda;
}

.guidance-box.exemption {
    border-left-color: #ffc107;
    background-color: #fff3cd;
}

.guidance-box h3 {
    margin: 0 0 15px 0;
    font-size: 1.1rem;
    color: #333;
}

.guidance-box p {
    margin: 8px 0;
    line-height: 1.5;
    color: #555;
}

.guidance-box ol {
    margin: 10px 0;
    padding-left: 20px;
}

.guidance-box li {
    margin: 8px 0;
    line-height: 1.5;
    color: #555;
}

.guidance-box .note {
    font-size: 0.85rem;
    color: #6c757d;
    font-style: italic;
    margin-top: 10px;
    padding: 8px;
    background-color: rgba(255, 255, 255, 0.7);
    border-radius: 5px;
}

/* 결과 박스를 가로로 배열하는 Flexbox */
.result-row {
    display: flex;
    gap: 15px;
}

.result-row .result-box {
    flex: 1; /* 동일 너비 */
    margin-bottom: 0;
}

/* --- 반응형 디자인: 모바일 최적화 --- */
@media (max-width: 768px) {
    body {
        padding: 5px;
    }

    .calculator-container {
        padding: 15px;
        margin: 5px;
        border-radius: 8px;
    }

    h1 {
        font-size: 1.4rem;
        margin-bottom: 15px;
    }

    .input-group {
        margin-bottom: 15px;
    }

    .input-group input {
        padding: 10px;
        font-size: 16px; /* iOS 줌 방지 */
    }

    .result-row {
        flex-direction: column; /* 작은 화면에서 세로로 쌓기 */
        gap: 10px;
    }

    .fee-value {
        font-size: 1.3rem;
    }

    button {
        padding: 12px;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .calculator-container {
        padding: 10px;
        margin: 2px;
    }

    h1 {
        font-size: 1.2rem;
    }

    .input-group input {
        padding: 8px;
    }

    .fee-value {
        font-size: 1.2rem;
    }

    .guidance-section h2 {
        font-size: 1.2rem;
    }

    .guidance-box {
        padding: 15px;
    }

    .guidance-box h3 {
        font-size: 1rem;
    }
} 
				</style>
    <div class="calculator-container">
        <h1>임대보증금 보증 수수료 계산기 🛡️</h1>
        <p class="note">* 실제 보증료율은 위 요소들을 종합하여 연 $0.099%$에서 최고 0.876% (개인 임대사업자 기준, HUG 상품별 상이) 등 넓은 범위 내에서 결정.</p>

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

