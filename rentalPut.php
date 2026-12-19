<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 
 
 
 
?>   
  <script> 
var _keyNm="<?php echo $_KEY_NM?>"; 
 
</script>  
 

<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
    /* Responsive Improvements */
    .ui-content.jqm-content {
        background-color: #f5f7fa;
        padding: 60px 10px 10px 10px !important;
    }
    .ui-content.jqm-content img {
        max-width: 100% !important;
        height: auto !important;
    }
    .table-group {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
    }
    h3 {
        color: #2C75B5 !important;
        font-size: 1.5rem;
        margin: 20px 0 15px;
        font-weight: bold;
        border-bottom: 2px solid #2C75B5;
        padding-bottom: 8px;
    }
    .box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    .font18 { font-size: 1.2rem !important; }
</style>
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/common.css"> 
        <h3    >임대사업자등록 절차 안내
       </h3>    
 
      <div class="box">
    
	<div class="inr"> 
      		<p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>등록자격 : 임대목적의 주택 소유자 및 소유예정자</p>
	        <div>	
	        	<div class="mg-t18">
					<img src="https://www.renthome.go.kr/resources/images/contents11.jpg" width="100%" height="347" alt="임대사업자등록자격">	
	           	</div>
	           	<div class="mg-t18 font14 line-height24">
	             	<em style="margin-left:15px !important">※ 소유권 확보기한 내에 주택을 취득하지 못할 경우, 임대주택 등록이 말소 처리될 수 있습니다.</em><br>
	              	<em style="margin-left:15px !important">※ 다만, 분양계약은 등록 신청일을 기준으로 분양계약 잔금지급일 3개월 이내 이거나 잔금지급일 이후인 경우에만 등록이 가능합니다.</em>
	        	</div>
	        	<br><br>
			</div>
			<br>
			<p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>등록절차</p>
			<div>    
				<div class="mg-t18">
					<img src="https://www.renthome.go.kr/resources/images/contents12.jpg" width="100%" height="408" alt="임대사업자등록절차">
				</div>
				<div class="mg-t18 font14 line-height24">
					<em style="margin-left:15px !important">※ 임대사업자 등록신청(온라인ㆍ방문) 시 면세사업자로 동시신청 가능</em><br>
					<em style="margin-left:15px !important">※ 세제혜택을 제공받기 위해&nbsp;&nbsp;「민간임대주택에 관한 특별법」&nbsp;&nbsp;에 따른 임대사업자 등록과 함께&nbsp;&nbsp;「부가가치세법」&nbsp;&nbsp;에 따른 면세사업자로</em><em style="margin-left:32px !important">등록 필요</em>
	            </div>
	            <br><br>
			</div>
			<br>
			<p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>임대등록 전 유의사항</p>
				<div class="mg-t18 font15 line-height24">
					<em style="margin-left:15px !important"><em class="bold">①</em> 등록임대주택은 임대의무기간(10년 이상) 동안 임대하여야 하며 임대등록사업자의 개인적인 사정으로 말소 신청할 수 없습</em><em style="margin-left:35px !important">니다.</em><br>
					<em style="margin-left:15px !important"><em class="bold">②</em> 등록임대주택은 등록 이후부터 직전 임대료 대비 임대료 증액(5% 이내) 제한규정을 적용받으므로 임대사업자가 임의로 임</em><em style="margin-left:35px !important">대료를 조정할 수 없습니다.</em><br>
					<em style="margin-left:15px !important"><em class="bold">③</em> 세제혜택은 주택유형, 기준시가, 면적, 등록시기, 임대의무기간 등에 따라 상이하므로 등록 전 국세청(세무서) 또는 시ㆍ군ㆍ</em><em style="margin-left:35px !important">구(세무과)에 확인하시기 바랍니다.</em><br>
				</div>
		</div>
      </div>

			
        출처 : <a href="https://www.renthome.go.kr/">렌트홈 </a>
                            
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

