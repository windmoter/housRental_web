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
	수익률 차이가 많이 나기 때문이죠.
	- 그렇지만, 대출금 비율이 너무 많을 경우, 공실 기간이 길어진다거나 할 경우 위기가 닥칠 수도 있습니다. 
	장단점이 있으니, 잘 생각하셔서 안전하게 투자하시는 것이 좋겠지요. ^^
	**/
?>    

<!-- content -->
<div role="main" class="ui-content jqm-content">
 
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/common.css"> 
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/reset.css"> 
        <h3    >임대료수익률 계산 
       </h3>  
 
 

<script type="text/javascript">
 
  $(document).ready(function() {
		// 페이지 로딩 후 히스토리
    gethistoryList(1) ;
	});
	
	//적용
	function fn_historyPut( his1 , his2, his3, his4, his5, his6, his7, his8 ){
		$("#bargainCost").val(his1); $("#bargainCostView").text( numberToKorean(his1));//매매가
		$("#unitCost").val(his2); $("#unitCostView").text( numberToKorean(his2));//부대비용
		$("#guaranteeCost").val( his3); $("#guaranteeCostView").text( numberToKorean(his3));//보증금
		$("#geldCost").val(his4); $("#geldCostView").text( numberToKorean(his4));// 월세
		$("#loanCost").val(his5); $("#loanCostView").text( numberToKorean(his5));//금융대출
		$("#interestCost").val( his6); $("#interestCostView").text( numberToKorean(his6));//대출이자
		$("#resultCot").html( his7);  //결과 
	}
    
	function fn_reset(){
		$("#bargainCost").val(""); //매매가
		$("#unitCost").val(""); //부대비용
		$("#guaranteeCost").val(""); //보증금
		$("#geldCost").val(""); // 월세
		$("#loanCost").val(""); //금융대출
		$("#interestCost").val(""); //대출이자
		$("#resultCot").html(""); //결과

		// view text
	  $("#bargainCostView").text(""); //매매가
 		$("#unitCostView").text(""); //부대비용
		$("#guaranteeCostView").text(""); //보증금
		$("#geldCostView").text(""); // 월세
		$("#loanCostView").text(""); //금융대출
		$("#interestCostView").text(""); //대출이자 
	}
	
 
	function fn_calc_n() {

  		/**
  			지역변수 선언
  		**/
  		var bargainCost = $("#bargainCost").val();
  		var unitCost = $("#unitCost").val();
   	  var guaranteeCost = $("#guaranteeCost").val();
   	  var geldCost = $("#geldCost").val();
  		var loanCost = $("#loanCost").val();
  		var interestCost = $("#interestCost").val();
  		if(!bargainCost )	{	  bargainCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, "")); }
  		if(!unitCost )	{	  unitCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, ""));}
  		if(!guaranteeCost )		{  guaranteeCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, ""));}
  		if(!geldCost )		{  geldCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, ""));}
  		if(!loanCost )		{  loanCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, ""));}
  		if(!interestCost )	{	  interestCost = 0; }else{ parseInt(bargainCost.replace(/,/gi, ""));}		  		  		
  		var bargainCostTot = 0; 
 	 		var unitCostTot = 0; 	
 	 		var resultCostTot = 0; 
      if(!isNaN(bargainCost ) && !isNaN(unitCost ) && !isNaN(guaranteeCost )&& !isNaN(geldCost )&& !isNaN(loanCost )&& !isNaN(interestCost ) ) { // true
        //통과
        if(loanCost &&  !interestCost){ 
          alert( "대출금입력 시 대출이자를 기입하셔야합니다.");
           return false;
        }
        if(!loanCost &&  interestCost){ 
          alert( "대출이자입력 시 대출금을 기입하셔야합니다.");
           return false;
        }        
      }else{
         alert( "숫자로 입력 해 주세요.");
         return false;
      }
  	  
  		
     /*
     	총 수입: 50만원X12개월 = 600만원
    	총 지출: 1억원 - 1000만원(보증금받은것) = 9000만원
    	600만원/9000만원 = 0.666 *100 = 6.6%
    	
    	총 수입: 50만원X12개월 = 600만원 - 이자비용(7000만원X0.04=280만원) = 320만원.
    	총 지출: 3000만원 -1000만원(보증금받은것) = 2000만원
    	320만원/2000만원 = 약 0.16 *100 = 16%
    	*/
    	if(loanCost &&  interestCost){  //대출이 있는경우
    	  bargainCostTot =  (geldCost * 12)- (loanCost * ( interestCost / 100))  ;
    	  unitCostTot =  bargainCost -loanCost - unitCost  
    	}else{
     	  bargainCostTot =  (geldCost * 12)  ;
    	  unitCostTot =  bargainCost - unitCost     	  
    	}   
   ;
    	if(bargainCostTot > 0  && unitCostTot > 0){  
      	resultCostTot =  (bargainCostTot /  unitCostTot) * 100 ;
    	}
    	// 결과
      $('#resultCot').text( resultCostTot.toFixed(2) +" % 수익");
      
      // 저장
      $("#his1").val($("#bargainCost").val()); //매매가
 		  $("#his2").val($("#unitCost").val()); //부대비용
  		$("#his3").val($("#guaranteeCost").val()); //보증금
  		$("#his4").val($("#geldCost").val()); // 월세
      $("#his5").val(  		$("#loanCost").val()); //금융대출
      $("#his6").val(  		$("#interestCost").val()); //대출이자
      $("#his7").val(  		$("#resultCot").html()); //결과
      sethistoryPut( 1 );
	}
 
	
</script>
				<style>
					input.single align-right{
						border-radius:6px;
						width:89px; 
					}  
				</style>
    <div id="historyView"></div>
		<div class="table-group default top mg-t10"  >
			<table style="font-size:15px;">  
				<thead>
					<tr>
						<th>항목</th>
						<th colspan="2">금액</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<th>매매가(원)</th>
						<td colspan="2">
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel"  onKeyUp="numberString(this)" onchange="numberString(this)" id="bargainCost" name="bargainCost"     maxlength="15">
										<span id="bargainCostView"></span> 원
									</div>
								</div>
							</div>
						</td>

					</tr>
					<tr>
						<th>부대비용(원)</th>
						<td colspan="2">
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel"  id="unitCost" name="unitCost"  onKeyUp="numberString(this)" onchange="numberString(this)"   maxlength="15">
									  <span id="unitCostView"></span> 원
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th>보증금(원)</th>
						<td colspan="2">
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" id="guaranteeCost" name="guaranteeCost"  onKeyUp="numberString(this)" onchange="numberString(this)"   maxlength="15" >
										<span id="guaranteeCostView"></span> 원
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th>월세(원)</th>
						<td colspan="2">
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" id="geldCost" name="geldCost"  onKeyUp="numberString(this)" onchange="numberString(this)"   maxlength="15" >
										<span id="geldCostView"></span> 원
									</div>
								</div>
							</div>
						</td>
					</tr>					
					<tr>
						<th>금융대출</th>
						<td colspan="2">
							<div class="box-group join right">
								<div class="box">
									<div class="inr" >
									<input type="tel" id="loanCost" name="loanCost"   onKeyUp="numberString(this)" onchange="numberString(this)"   maxlength="15" > 
									<span id="loanCostView"></span> 원</div>
								</div>
							</div>
						</td>
					</tr>
					<tr id="kBankStdDesc0" style="">
						<th>대출이자</th>
						<td colspan="2">
							<div class="box-group align-center">
								<div class="box">
									<div class="inr">
										<input type="text" id="interestCost" name="interestCost" maxlength="5"    maxlength="15" >
								
									</div>
								</div>
							</div>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
      <h3 style="font-size:30px; color: red; text-align: center; vertical-align: middle;" id="resultCot"> </h3>
		<div class="btn-group align-center mg-t18" id="calcMethod"><button class="btn btn-type5" type="button" onclick="fn_calc_n();" style="width:128px;">계산하기</button>&nbsp;&nbsp;&nbsp;
		<button class="btn btn-type9" type="button" onclick="fn_reset();" style="width:78px;">초기화</button>
		</div>
		<div class="guide-text" style="font-size:13px;">
        	<span>※</span>
            <span>	- 금리가 저렴하고, 부동산 가치가 올라가는 시기에는 대출금을 이용한 투자를 많이 하게 되는 것입니다.<BR>
	수익률 차이가 많이 나기 때문이죠.<BR>
	- 그렇지만, 대출금 비율이 너무 많을 경우, 공실 기간이 길어진다거나 할 경우 위기가 닥칠 수도 있습니다. <BR>
	-장단점이 있으니, 잘 생각하셔서 안전하게 투자하시는 것이 좋겠지요.</span>
		</div>  <BR>
 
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

