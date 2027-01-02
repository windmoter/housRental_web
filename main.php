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

        <!-- 다음 기한 요약: 저장된 물건이 있을 때만 js/dday.js가 표시한다(저장 전에는 hidden).
             가장 임박한 일정 1건과 등록 물건 수를 보여 주고, 누르면 과태료 D-Day 보드로 이동. -->
        <div class="dday-mini" id="ddayMini" hidden>
            <a href="/housRental/dday.php" data-ajax="false" id="ddayMiniLink">
                <span class="dday-mini-text" id="ddayMiniText">물건을 등록하면 가장 임박한 기한을 여기에 표시합니다</span>
            </a>
        </div>

        <div class="card-grid">
            <!-- Rental Calculator Card -->
            <div class="dashboard-card">
                <h3>
                    <span>
                        <svg class="dc-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4.5" y="3" width="15" height="18" rx="2.5"/><path d="M8.5 7.5h7"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01M8.5 16h.01M12 16h.01M15.5 16h.01"/></svg>
                        임대 계산기
                    </span>
                    <a href="#popupCloseRight2" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                <p class="dc-desc">수익률·임대료 상한·전환율·보증 수수료</p>
                <div data-role="popup" id="popupCloseRight2" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 임대 계산기</strong><br>임대 수익률, 임대료 상한, 전월세 전환율, 임대보증금 보증 수수료를 계산해 보세요.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/revenue.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 19.5h16"/><path d="M7.5 16.5v-5"/><path d="M12 16.5V7"/><path d="M16.5 16.5v-3"/></svg><span>임대 수익률</span></a></p>
                    <p><a href="/housRental/culucrease.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.5 16a7.5 7.5 0 0 1 15 0"/><path d="M12 16l3.6-4.4"/><path d="M4 19.5h16"/></svg><span>임대료 상한 계산기</span></a></p>
                    <p><a href="/housRental/conversion_calc.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 8.5h14"/><path d="M15 5.5l3 3-3 3"/><path d="M20 15.5H6"/><path d="M9 12.5l-3 3 3 3"/></svg><span>전월세 전환율 역산 계산기</span></a></p>
                    <p><a href="/housRental/insurance_fee.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3.2l7 2.6v5.4c0 4.1-2.9 6.9-7 9-4.1-2.1-7-4.9-7-9V5.8l7-2.6z"/><path d="M9.3 11.8l1.9 1.9 3.5-3.7"/></svg><span>임대보증금 보증 수수료 계산기</span></a></p>
                </div>
                <p class="dc-note">임대료 5% 상한·전월세 전환율은 주택임대차보호법 제7조·제7조의2 기준입니다.</p>
            </div>

            <!-- Rental Business Guide Card -->
            <div class="dashboard-card">
                <h3>
                    <span>
                        <svg class="dc-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 6.5C10.4 5.3 8.2 4.6 4.5 4.6v13c3.7 0 5.9.7 7.5 1.9 1.6-1.2 3.8-1.9 7.5-1.9v-13c-3.7 0-5.9.7-7.5 1.9z"/><path d="M12 6.5v13"/></svg>
                        임대사업자 안내
                    </span>
                    <a href="#popupCloseRight3" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                <p class="dc-desc">등록 절차·혜택·의무사항</p>
                <div data-role="popup" id="popupCloseRight3" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 임대사업자란?</strong><br>임대사업자 등록 자격·절차·혜택·의무사항과 렌트홈 법정서식·FAQ를 안내합니다.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/rentalWhy.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="8.5"/><path d="M9.7 9.5a2.4 2.4 0 1 1 3.4 2.3c-.7.3-1.1.9-1.1 1.7"/><path d="M12 16.8h.01"/></svg><span>임대사업자란?</span></a></p>
                    <p><a href="/housRental/rentalPut.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.5 6.5h11"/><path d="M8.5 12h11"/><path d="M8.5 17.5h11"/><path d="M4.5 6.5h.01"/><path d="M4.5 12h.01"/><path d="M4.5 17.5h.01"/></svg><span>등록절차 안내</span></a></p>
                    <p><a href="/housRental/rentalPlus.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8.5" r="5.2"/><path d="M8.9 12.9L8 21l4-2 4 2-.9-8.1"/></svg><span>등록혜택 안내</span></a></p>
                    <p><a href="/housRental/rentalDuty.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 4.2l8.4 15.1H3.6L12 4.2z"/><path d="M12 10v3.8"/><path d="M12 16.9h.01"/></svg><span>의무사항 안내</span></a></p>
                    <p><a href="/housRental/contacts.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s6.5-5.7 6.5-10.4a6.5 6.5 0 0 0-13 0C5.5 15.3 12 21 12 21z"/><circle cx="12" cy="10.6" r="2.3"/></svg><span>내 지역 담당기관 검색</span></a></p>
                    <p><a href="/housRental/forms.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6.5 3.5h7.6l4.4 4.4v12.6H6.5V3.5z"/><path d="M14 3.5v4.6h4.5"/><path d="M9.5 12.2h5.5"/><path d="M9.5 15.8h5.5"/></svg><span>법정서식 검색</span></a></p>
                    <p><a href="/housRental/faq.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 5h14a1.5 1.5 0 0 1 1.5 1.5v8A1.5 1.5 0 0 1 19 16h-6.4L8.5 19.5V16H5a1.5 1.5 0 0 1-1.5-1.5v-8A1.5 1.5 0 0 1 5 5z"/><path d="M8 9h8"/><path d="M8 12.3h5"/></svg><span>자주 묻는 질문(FAQ)</span></a></p>
                </div>
                <p class="dc-note">렌트홈 법정서식 16건 · 자주 묻는 질문 77건 수록</p>
            </div>
        </div>

        <!-- 본문 중간 반응형 애드센스 -->
        <?php include __DIR__ . '/include/ad_body_mid.php'; ?>

        <div class="card-grid">
            <!-- Notification Card -->
            <div class="dashboard-card">
                <h3>
                    <span>
                        <svg class="dc-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 9a6 6 0 0 0-12 0c0 4-1.5 5.5-2 6h16c-.5-.5-2-2-2-6z"/><path d="M10.2 19a2 2 0 0 0 3.6 0"/></svg>
                        알리미
                    </span>
                    <a href="#popupCloseRight2_dup" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                <p class="dc-desc">계약·변경신고·보증보험 만료일 관리</p>
                 <div data-role="popup" id="popupCloseRight2_dup" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 알리미</strong><br>과태료 D-Day 보드에서 계약 만료·변경신고·보증보험 만료일을 자동으로 세어 드립니다. 새 물건을 등록하면 가장 임박한 기한을 메인에 보여 드려요.</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/dday.php" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="5" width="16" height="15.5" rx="2.5"/><path d="M4 10h16"/><path d="M8.5 3v4"/><path d="M15.5 3v4"/></svg><span>과태료 D-Day 보드</span></a></p>
                    <p><a href="/housRental/dday.php#ddayFormCard" data-ajax="false"><svg class="cl-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="8.5"/><path d="M12 8.2v7.6"/><path d="M8.2 12h7.6"/></svg><span>새 물건 D-Day 등록</span></a></p>
                </div>
                <p class="dc-note">등록한 물건 정보는 서버로 보내지 않고 이 기기에만 저장됩니다.</p>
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
<script src="/housRental/js/dday.js?v=20270102"></script>
</body>
</html>
