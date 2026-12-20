<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 
?>   

<!-- content -->
<div role="main" class="ui-content jqm-content" id="ddayApp">

	<h3>🚨 내 물건 과태료 D-Day 보드</h3>

	<div class="dday-intro">
		<p>물건 별명과 <b>계약 만료일</b>만 넣어 두면 <b>재계약 협의</b>·<b>임대차 변경신고</b>·<b>보증보험 갱신</b>·<b>2월 현황신고</b> 기한을 자동으로 세어 드립니다.</p>
		<p class="dday-warn">※ 기한은 참고용이며 실제 신고 마감일은 렌트홈·관할 지자체 안내를 확인하세요.</p>
	</div>

	<!-- 저장된 물건 목록 (JS가 localStorage에서 그려 넣음) -->
	<div id="ddayList" class="dday-list"></div>

	<!-- 저장된 물건이 없을 때 안내 -->
	<div id="ddayEmpty" class="dday-empty">
		<div class="dday-empty-ico" aria-hidden="true">📋</div>
		<p class="dday-empty-title">아직 등록된 물건이 없어요</p>
		<p class="dday-empty-desc">아래 <b>새 물건 등록</b>에 별명과 계약 만료일만 넣고 저장해 보세요.<br>과태료 D-Day를 매번 따로 계산하지 않아도 됩니다.</p>
		<button type="button" id="ddaySampleBtn" class="dday-btn-ghost" data-role="none">샘플 체험하기</button>
	</div>

	<!-- 물건 등록 / 수정 폼 -->
	<section class="dday-form-card" id="ddayFormCard" aria-labelledby="ddayFormTitle">
		<h4 id="ddayFormTitle">＋ 새 물건 등록</h4>
		<p id="ddayPrefillHint" class="dday-prefill" hidden>3안 비교에서 넘어온 보증금·월세를 채워 두었어요. 별명과 계약 만료일을 넣고 저장하세요.</p>
		<form id="ddayForm" novalidate autocomplete="off">
			<div class="dday-field">
				<label for="ddName">별명 <span class="dday-req">필수</span></label>
				<input type="text" id="ddName" name="name" placeholder="예: 역삼동 301호" maxlength="40" data-role="none">
			</div>
			<div class="dday-field-row">
				<div class="dday-field">
					<label for="ddContractDate">계약 체결일 <span class="dday-opt">선택</span></label>
					<input type="date" id="ddContractDate" name="contractDate" data-role="none">
				</div>
				<div class="dday-field">
					<label for="ddExpiryDate">계약 만료일 <span class="dday-req">필수</span></label>
					<input type="date" id="ddExpiryDate" name="expiryDate" data-role="none">
				</div>
			</div>
			<div class="dday-field">
				<label for="ddInsuranceDate">보증보험 만료일 <span class="dday-opt">선택</span></label>
				<input type="date" id="ddInsuranceDate" name="insuranceDate" data-role="none">
			</div>
			<div class="dday-field-row">
				<div class="dday-field">
					<label for="ddDeposit">보증금(원) <span class="dday-opt">선택</span></label>
					<input type="text" id="ddDeposit" name="deposit" inputmode="numeric" placeholder="예: 200,000,000" data-role="none">
				</div>
				<div class="dday-field">
					<label for="ddRent">월세(원) <span class="dday-opt">선택</span></label>
					<input type="text" id="ddRent" name="rent" inputmode="numeric" placeholder="예: 600,000" data-role="none">
				</div>
			</div>
			<p class="dday-form-error" id="ddayFormError" hidden></p>
			<div class="dday-form-actions">
				<button type="submit" id="ddaySubmitBtn" class="dday-btn-primary" data-role="none">저장</button>
				<button type="button" id="ddayCancelBtn" class="dday-btn-ghost" data-role="none" hidden>수정 취소</button>
			</div>
		</form>
	</section>

	<!-- 기기 변경 대비 백업 -->
	<section class="dday-backup" aria-label="백업과 복원">
		<p class="dday-backup-title">💾 기기 변경 대비 백업</p>
		<div class="dday-backup-btns">
			<button type="button" id="ddayBackupBtn" class="dday-btn-ghost" data-role="none">JSON 백업 다운로드</button>
			<button type="button" id="ddayRestoreBtn" class="dday-btn-ghost" data-role="none">JSON 복원</button>
			<input type="file" id="ddayRestoreFile" accept=".json,application/json" hidden>
		</div>
		<p class="dday-backup-desc">저장된 물건은 로그인 없이 이 브라우저(기기)에만 보관됩니다. 다른 기기로 옮기려면 백업 파일을 내려받아 복원하세요.</p>
	</section>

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

<script src="/housRental/js/dday.js?v=20261220d"></script>

</div> 
</body>
</html>
