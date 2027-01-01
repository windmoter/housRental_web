<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
//DB접속


include("/hosting/windmoter/html/housRental/include/header.php"); 
?>   
<script type="text/javascript">
<!--
 
var appBainding = "N"; // 앱에서 호출 여부 체크
$(function(){
    try{
      window.HybridApp.requestData();
    }catch(e){
    }
    var broswerInfo = navigator.userAgent;

    //alert(broswerInfo);
 
    setTimeout(function() {
      if( appBainding =="N"  && broswerInfo.indexOf("Version/")>-1){
        
        getAndroidData(0);
      }
    }, 1000);
});
 
 
// app에서 버전 정보 보냄 
function getAndroidData(data){   
    appBainding ="Y";
 } 
 
//-->
</script>  
<!-- content -->
    <div class="ui-content jqm-content dashboard-container">
        
        <div class="ad-banner">
             <?php include($mainRoot  ."/housRental/include/ad_banner_320x50.php");?>            
        </div>

        <!-- 과태료 D-Day 보드 슬림 요약: 저장 전에는 안내 1줄, 저장 후에는 가장 임박한 일정 1건 + 등록 물건 수 (js/dday.js가 갱신) -->
        <div class="dday-mini" id="ddayMini">
            <a href="/housRental/dday.php" data-ajax="false" id="ddayMiniLink">
                <span class="dday-mini-text" id="ddayMiniText">🚨 내 물건 과태료 D-Day 보드 — 계약·변경신고·보증보험 만료일 체크 →</span>
            </a>
        </div>

        <div class="card-grid">
            <!-- Rental Calculator Card -->
            <div class="dashboard-card">
                <h3>
                    <span><img src="/housRental/img/new.png" width="20" height="20"> 임대 계산기</span>
                    <a href="#popupCloseRight2" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                <div data-role="popup" id="popupCloseRight2" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 임대 계산기</strong><br>임대 수익률, 임대료 상한, 전월세 전환율, 임대보증금 보증 수수료를 계산해 보세요.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/revenue.php" data-ajax="false">💰 임대 수익률</a></p>
                    <p><a href="/housRental/culucrease.php" data-ajax="false">📈 임대료 상한 계산기</a></p>
                    <p><a href="/housRental/conversion_calc.php" data-ajax="false">🔁 전월세 전환율 역산 계산기</a></p>
                    <p><a href="/housRental/insurance_fee.php" data-ajax="false">🛡️ 임대보증금 보증 수수료 계산기</a></p>
                </div>
            </div>

            <!-- Rental Business Guide Card -->
            <div class="dashboard-card">
                <h3>
                    <span>📘 임대사업자 안내</span>
                    <a href="#popupCloseRight3" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                <div data-role="popup" id="popupCloseRight3" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 임대사업자란?</strong><br>임대사업자 등록 자격·절차·혜택·의무사항과 렌트홈 법정서식·FAQ를 안내합니다.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/rentalWhy.php" data-ajax="false">❓ 임대사업자란?</a></p>
                    <p><a href="/housRental/rentalPut.php" data-ajax="false">📋 등록절차 안내</a></p>
                    <p><a href="/housRental/rentalPlus.php" data-ajax="false">🎁 등록혜택 안내</a></p>
                    <p><a href="/housRental/rentalDuty.php" data-ajax="false">⚠️ 의무사항 안내</a></p>
                    <p><a href="/housRental/contacts.php" data-ajax="false">📍 내 지역 담당기관 검색</a></p>
                    <p><a href="/housRental/forms.php" data-ajax="false">📄 법정서식 검색</a></p>
                    <p><a href="/housRental/faq.php" data-ajax="false">💬 자주 묻는 질문(FAQ)</a></p>
                </div>
            </div>
        </div>

        <!-- 본문 중간 반응형 애드센스 -->
        <?php include __DIR__ . '/include/ad_body_mid.php'; ?>

        <div class="card-grid">
            <!-- Notification Card -->
            <div class="dashboard-card">
                <h3>
                    <span>🔔 알리미</span>
                    <a href="#popupCloseRight2_dup" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                 <div data-role="popup" id="popupCloseRight2_dup" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 알리미</strong><br>과태료 D-Day 보드에서 계약 만료·변경신고·보증보험 만료일을 자동으로 세어 드립니다. 새 물건을 등록하면 가장 임박한 기한을 메인에 보여 드려요.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/dday.php" data-ajax="false">🚨 과태료 D-Day 보드</a></p>
                    <p><a href="/housRental/dday.php#ddayFormCard" data-ajax="false">➕ 새 물건 D-Day 등록</a></p>
                </div>
            </div>
        </div>
   </div>          
<?php 
include($mainRoot  ."/housRental/include/menu_left.php");?>
 <!-- footer -->
<?php 
include($mainRoot  ."/housRental/include/footer.php");?>

<!-- search panel -->    
<?php 
include($mainRoot  ."/housRental/include/menu_search.php");?> 
             

   

   
<?php 
//공지사항
//include($mainRoot  ."/stock/include/notic.php"); 

?> 
</div> 
 


<!--   <iframe src="http://m.sej.woobi.co.kr/stock/sej_epsInsert/epsInsert.php" style="visibility:hidden;display:none"></iframe>  -->
<script src="/housRental/js/dday.js?v=20261220e"></script>
</body>
</html>
