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
    if(parseFloat(data) <  1.11 || "" == "<?php echo $_TOKEN;?>"  ){   
 	 	document.getElementById('verUp').style.display = "";
        if(parseFloat(data) == 0){
        	document.getElementById('verUp').innerHTML =  " <a href='#'> (하위 버전으로 '제거' 후 재설치 해야 알림을 받을수있습니다. ) Google Play APP .실행 후 '방과후 공고' 검색 </a>";
        }else{
        	document.getElementById('verUp').innerHTML = "<a   target='_blank' href='market://details?id=web.stock.com.school'>  >Google Play 이동 ('제거' 후 재설치 해야 알림을 받을수있습니다.) </a>";
        }
    }
 } 
 
//-->
</script>  
<!-- content -->
    <div class="ui-content jqm-content dashboard-container">
        
        <style>
            .dashboard-container {
                padding: 60px 10px 10px 10px !important;
                background-color: #f5f7fa;
            }
            .ad-banner {
                margin-bottom: 20px;
                text-align: center;
            }
            .card-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 15px;
                margin-bottom: 20px;
            }
            .dashboard-card {
                background: white;
                border-radius: 10px;
                padding: 15px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                border: 1px solid #ddd;
            }
            .dashboard-card h3 {
                margin-top: 0;
                margin-bottom: 15px;
                font-size: 1.1rem;
                color: #333;
                border-bottom: 2px solid #2C75B5;
                padding-bottom: 10px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .card-links p {
                margin: 8px 0;
            }
            .card-links a {
                text-decoration: none;
                color: #555;
                font-weight: 500;
                display: block;
                padding: 8px;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            .card-links a:hover {
                background-color: #e0e0e0;
                color: #000;
            }
        </style>

        <div class="ad-banner">
             <?php include($mainRoot  ."/stock/include/AD_320_50.php");?>            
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
                    <p><strong>※ 임대 계산기</p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/revenue.php" data-ajax="false">💰 임대 수익률</a></p>
                    <p><a href="/housRental/culucrease.php" data-ajax="false">📈 임대상한계산기</a></p>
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
                    <p><strong>※ 임대사업자란?</strong></p>
                </div>
                <div class="card-links">
                    <p><a href="/housRental/rentalWhy.php" data-ajax="false">❓ 임대사업자란?</a></p>
                    <p><a href="/housRental/rentalPut.php" data-ajax="false">📋 등록절차 안내</a></p>
                    <p><a href="/housRental/rentalPlus.php" data-ajax="false">🎁 등록혜택 안내</a></p>
                    <p><a href="/housRental/rentalDuty.php" data-ajax="false">⚠️ 의무사항 안내</a></p>
                </div>
            </div>
        </div>

        <div class="ad-banner">
            <?php include( $mainRoot  ."/stock/include/AD_320_100.php");?>
        </div>

        <div class="card-grid">
            <!-- Notification Card -->
            <div class="dashboard-card">
                <h3>
                    <span>🔔 알리미</span>
                    <a href="#popupCloseRight2_dup" data-rel="popup" class="ui-btn ui-corner-all ui-icon-info ui-btn-icon-notext" style="background-color:transparent; border:none; box-shadow:none;">info</a>
                </h3>
                 <div data-role="popup" id="popupCloseRight2_dup" class="ui-content" style="max-width:380px">
                    <a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
                    <p><strong>※ 알림 설정 안내</strong><br>알림이를 설정 해 주세요.</p>
                </div>
                <div class="card-links">
                    <p><a href="#" data-ajax="false">🔔 임대 수익률 알림</a></p>
                    <p><a href="#" data-ajax="false">🔔 임대 한도 알림</a></p>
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
</body>
</html>
