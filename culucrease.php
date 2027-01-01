<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 
 //https://www.renthome.go.kr/webportal/minwon/common/popup/rncrgAtmcCalcPopup.open
?>    

<!-- content -->
<div role="main" class="ui-content jqm-content">
<style>
	/* 기준금리 변동표 2026-11-26(5.25%) 최신화 */
	body .kbank-basis { margin: -6px 0 4px !important; font-size: 12px !important; line-height: 1.55 !important; color: #475569 !important; word-break: keep-all; }
	body #koreaBankReferances .kbank-table td:first-child { white-space: nowrap; }
	body #koreaBankReferances button.setBankRate { min-width: 42px !important; height: 32px !important; min-height: 32px !important; margin: 0 0 0 3px !important; padding: 0 8px !important; border-radius: 8px !important; font-size: 11.5px !important; vertical-align: middle; }
	body #koreaBankReferances .kbank-table td { vertical-align: middle; }
	body #koreaBankReferances .kbank-table th { padding: 7px 4px !important; font-size: 11.5px !important; line-height: 1.3 !important; }
	body #koreaBankReferances .kbank-table caption { font-size: 12px !important; padding: 4px 0 6px !important; }
	body .kbank-rate-cell { display: flex; align-items: center; justify-content: center; gap: 3px; flex-wrap: nowrap; }
	body .kbank-rate-cell > span { white-space: nowrap; }
	body .kbank-basis b { color: #1E3A8A; font-weight: 800; }
	body .kbank-table td { text-align: center; }
	body .kbank-latest td { background: #EFF6FF !important; font-weight: 800; color: #1E3A8A; }
	body .kbank-now { display: inline-block; margin-left: 2px; padding: 1px 6px; border-radius: 999px; background: #2563EB; color: #fff; font-size: 11px; font-weight: 800; line-height: 1.4; white-space: nowrap; }
	body .kbank-foot { margin: 8px 0 0 !important; font-size: 11.5px !important; line-height: 1.55 !important; color: #64748B !important; word-break: keep-all; }
</style>
 
        <h3>임대료 상한 계산</h3>  
 
 
 
				 
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" id="browsermode" content="IE=Edge">

<script type="text/javascript">
var resetParameter = "Y";
var calculationStatus = "";
$(document.body).ready(function(){
	onSet("N");
	$("#bfChgRntGtn, #afChgRntGtn, #bfMnrnt, #afMnrnt").blur(function(){
		fn_initVal(this.id);
	});
	// 페이지 로딩 후 히스토리
	  gethistoryList(2) ;
});

 
	

	function fn_kBankRatingSet(rate){
		$("#kBankStdRate").val(rate);
	}
	function fn_cNvrsCalcRt(rate){
		$("#cNvrsCalcRt").val(rate);
	}
	
	function fn_close() {
		
		window.self.close();
	}
    
	function fn_reset(){
		$("#bfChgRntGtn").val("");
		$("#bfMnrnt").val("");
		$("#bfYnrnt").val("");
		$("#afChgRntGtn").val("");
		$("#afMnrnt").val("");
		$("#afYnrnt").val("");
		$("#kBankStdRate").val(3.25);
		$("#cNvrsCalcRt").val(2.0);
		
		if($("input[name=calcMode]:checked").val() == "N"){
			$("#rncrgIncr").val("");
		}else{
			$("#rncrgIncr").val(5);
			$("#rncrgIncr").prop("disabled",false);
			$("#afChgRntGtn").prop("disabled",false);
			$("#afMnrnt").prop("disabled",false);
			$("#activateIncr").prop("checked",true);
		}
		calculationStatus = "";
		resetParameter ="Y";
	}
	
	function onSet(checkValue) {
		
		/* 초기화 */
		$("#bfChgRntGtn").val("");
		$("#bfMnrnt").val("");
		$("#bfYnrnt").val("");
		$("#afChgRntGtn").val("");
		$("#afMnrnt").val("");
		$("#afYnrnt").val("");
		$("#kBankStdRate").val(3.25);
		$("#cNvrsCalcRt").val(2.0);
		
		var btnSet = $("#calcMethod");
		var btnTag = "";
		var increaseActivation = $("#increaseActivation");
		var actTag = "";
		var rncrgIncr = $("#rncrgIncr");		//인상률
		var afChgRntGtn = $("#afChgRntGtn");	//임대보증금
		var afMnrnt = $("#afMnrnt");			//월 임대료

		$("#bfChgRntGtn, #bfMnrnt").off('click');	// 클릭옵션 초기화
		$("#bfChgRntGtn").on('click',function(){
			$("#bfChgRntGtn").val("");
		});
		
		$("#bfMnrnt").on('click',function(){
			$("#bfMnrnt").val("");
		});
		if(checkValue == "N"){
			$("#rncrgIncr").val("");
			
			btnTag += "<button class='btn btn-type5' type='button' onclick='fn_calc_n();' style='width:78px;'>계산하기</button>&nbsp;&nbsp;&nbsp;";
			btnTag += "<button class='btn btn-type9' type='button' onclick='fn_reset();' style='width:78px;'>초기화</button>";
			btnSet.html(btnTag);
			actTag += "결과  <input type='text' id='rncrgIncr' name='rncrgIncr' maxLength='5' style='background:#2C75B5;color:#ffffff;' value='' class='single align-right' data-valid='float' disabled='disabled'/>";
			actTag += "<span>%</span>";
			$('#afMnrnt').attr('style', "background:#ffffff;");
			increaseActivation.html(actTag);
			rncrgIncr.prop("disabled", true);
			afChgRntGtn.prop("disabled", false);
			afMnrnt.prop("disabled", false);

			$("#afChgRntGtn, #afMnrnt").off('click');	// 클릭옵션 초기화
			$("#afChgRntGtn").on('click',function(){
				$("#afChgRntGtn").val("");
			});
			$("#afMnrnt").on('click',function(){
				$("#afMnrnt").val("");
			});
			
			$("#kBankStdDesc0").show();
			$("#kBankStdDesc1").show();
			$("#kBankStdDesc2").show();
			$("#kBankStdDesc3").show();
			$("#koreaBankReferances").show();
			
			resetParameter = "Y";
			calculationStatus = "";
			window.resizeTo(600,990);
		}else if(checkValue == "P"){
			$("#rncrgIncr").val(5);
			
			btnTag += "<button class='btn btn-type5' type='button' onclick='fn_calc_p();' style='width:78px;'>계산하기</button>&nbsp;&nbsp;&nbsp;";
			btnTag += "<button class='btn btn-type9' type='button' onclick='fn_reset();' style='width:78px;'>초기화</button>";
			btnSet.html(btnTag);
			actTag += "<label><input type='checkbox' id='activateIncr' name='activateIncr' checked/>인상률 적용</label>&nbsp;&nbsp;&nbsp;";
			actTag += "<input type='text' id='rncrgIncr' name='rncrgIncr' maxLength='5' value='5' class='single align-right' data-valid='float'/>";
			actTag += "<span>%</span>";
			 $('#afMnrnt').attr('style', "background:#2C75B5;color:#ffffff;");
			increaseActivation.html(actTag);
			rncrgIncr.prop("disabled", false);
			afChgRntGtn.prop("disabled", false);
			afMnrnt.prop("disabled", false);

			$("#afChgRntGtn, #afMnrnt").off('click');	// 클릭옵션 초기화
			$("#afChgRntGtn, #afMnrnt").on('click',function(){
				calculationStatus = "";
				$("#afChgRntGtn").val("");
				$("#afMnrnt").val("");
				$("#afChgRntGtn").prop("disabled", false);
				$("#afMnrnt").prop("disabled", false);
			});
			
			$("#activateIncr").change(function(){
				if($("#activateIncr").is(":checked")){
					$("#rncrgIncr").prop("disabled", false);
					$("#rncrgIncr").val(5);
				}else{
					$("#rncrgIncr").prop("disabled", true);
					$("#rncrgIncr").val("");
				}
			});
			
			$("#kBankStdDesc0").show();
			$("#kBankStdDesc1").show();
			$("#kBankStdDesc2").show();
			$("#kBankStdDesc3").show();
			$("#koreaBankReferances").show();
			resetParameter = "Y";
			calculationStatus = "";
			window.resizeTo(600,990);
		}
		$("#kBankStdRate, #rncrgIncr, #cNvrsCalcRt").blur(function(){
			fn_initVal(this.id);
		});
	}
	
	/**
	임대보증금율 계산공식 : 변경 전  / 변경 후 기준
	**/
	function fn_calc_n() {
		/* if(resetParameter != "Y"){
			alert("계산 초기화를 진행해 주세요.");
			return;
		} */

		/**
			지역변수 선언
		**/
		var bfChgRntGtn = $("#bfChgRntGtn").val();
		var afChgRntGtn = $("#afChgRntGtn").val();
		var bfMnrnt = $("#bfMnrnt").val();
		var afMnrnt = $("#afMnrnt").val();
		var kBankStdRate = $("#kBankStdRate").val();
		var cNvrsCalcRt = $("#cNvrsCalcRt").val();
		var bfChgRntGtnTot = 0;
		var afChgRntGtnTot = 0;
		var rncrgIncr = 0;
		
		if(bfChgRntGtn == 0 || bfChgRntGtn == ""){
			bfChgRntGtn = 0;
			$("#bfChgRntGtn").val(0);
		}
		
		if(bfMnrnt == 0 || bfMnrnt == ""){
			bfMnrnt = 0;
			$("#bfMnrnt").val(0);
		}
		
		if(afChgRntGtn == 0 || afChgRntGtn == ""){
			afChgRntGtn = 0;
			$("#afChgRntGtn").val(0);
		}
		
		if(afMnrnt == 0 || afMnrnt == ""){
			afMnrnt = 0;
			$("#afMnrnt").val(0);
		}
		
		if(kBankStdRate == 0 || kBankStdRate == ""){
			alert("한국은행 기준금리를 입력하세요.");
			return;
		}
		if(cNvrsCalcRt == 0 || cNvrsCalcRt == ""){
			alert("한국은행 기준금리를 입력하세요.");
			return;
		}		
		if(kBankStdRate > 100){
			alert("한국은행 기준금리는 100%를 초과할 수 없습니다.");
			return;
		}
		
		/**
			해당 숫자를 정수형으로 변경(정규 표현식으로)
		**/
		
		if(bfChgRntGtn != 0){
			bfChgRntGtn = parseInt(bfChgRntGtn.replace(/,/gi, ""));
		}
				
		if(afChgRntGtn != 0){
			afChgRntGtn = parseInt(afChgRntGtn.replace(/,/gi, ""));
		}
		if(bfMnrnt != 0){
			bfMnrnt = parseInt(bfMnrnt.replace(/,/gi, ""));
		}
		if(afMnrnt != 0){
			afMnrnt = parseInt(afMnrnt.replace(/,/gi, ""));
		}

		kBankStdRate = kBankStdRate/100;
		cNvrsCalcRt = cNvrsCalcRt/100;
		var stdRating = cNvrsCalcRt + kBankStdRate;	// 산술계산 확인.
		/**
			정수 계산
		**/
		if(bfMnrnt == 0){
			bfChgRntGtnTot = bfChgRntGtn;
		}else{
			bfChgRntGtnTot = (bfChgRntGtn) + (bfMnrnt*12)/stdRating;
		}
		if(afMnrnt == 0){
			afChgRntGtnTot = afChgRntGtn;
		}else{
			afChgRntGtnTot = (afChgRntGtn) + (afMnrnt*12)/stdRating;
		}
		
		
		rncrgIncr = ((afChgRntGtnTot - bfChgRntGtnTot) / bfChgRntGtnTot);
		
		/**
			계산식에서 에러나오는걸 막기위해 
		**/
		
		if((afChgRntGtnTot - bfChgRntGtnTot) == 0|| bfChgRntGtnTot == 0){
			rncrgIncr = 0;
		}else{
			rncrgIncr = rncrgIncr * 100;
			rncrgIncr = (Math.round(rncrgIncr*100)/100);
		}
		
		$("#rncrgIncr").val(rncrgIncr);
		
		if(bfMnrnt == 0){
			$("#bfYnrnt").val(0);
		}else{
			$("#bfYnrnt").val((bfMnrnt*12).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
		}
		if(afMnrnt == 0){
			$("#afYnrnt").val(0);
		}else{
			$("#afYnrnt").val((afMnrnt*12).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
		}
		
		resetParameter="N";
		in_historyPut();    
	}
	

	/**
	 * 임대보증금율 계산공식 : 임대료인상률(%) 기준
	 */
	 function fn_calc_p() {
		/* if(resetParameter != "Y"){
			alert("계산 초기화를 진행해 주세요.");
			return;
		} */
		/**
			지역변수 선언
		**/
		var bfChgRntGtn = $("#bfChgRntGtn").val();
		var afChgRntGtn = $("#afChgRntGtn").val();
		var bfMnrnt = $("#bfMnrnt").val();
		var afMnrnt = $("#afMnrnt").val();
		var rncrgIncr = $("#rncrgIncr").val();
		var kBankStdRate = $("#kBankStdRate").val();
		var cNvrsCalcRt = $("#cNvrsCalcRt").val();
		var bfChgRntGtnTot = 0;
		var afChgRntGtnTot = 0;
		
		if(rncrgIncr == 0 || rncrgIncr == ""){
			if($("#activateIncr").is(":checked")){
				alert("임대료인상률(%)을 입력하세요.");
				return;
			}
		}else if(rncrgIncr > 100){
			if($("#activateIncr").is(":checked")){
				alert("임대료인상률(%)은 100%를 초과할 수 없습니다.");
				return;
			}
		}else{
			rncrgIncr = rncrgIncr/100;
		}
		
		if(bfChgRntGtn == 0 || bfChgRntGtn == ""){
			bfChgRntGtn = 0;
			$("#bfChgRntGtn").val(0);
		}
		
		if(bfMnrnt == 0 || bfMnrnt == ""){
			bfMnrnt = 0;
			$("#bfMnrnt").val(0);
		}
		
		if(kBankStdRate == 0 || kBankStdRate == ""){
			alert("한국은행 기준금리를 입력하세요.");
			return;
		}
		
		if(kBankStdRate > 100){
			alert("한국은행 기준금리는 100%를 초과할 수 없습니다.");
			return;
		}
		
		if(afChgRntGtn == 0 && afMnrnt == 0 && afChgRntGtn == "" && afMnrnt == ""){
			alert("변경 후 임대료 정보를 입력하세요.");
			return;
		}
		if(calculationStatus == "A"){
			afMnrnt = 0;
		}else if(calculationStatus == "B"){
			afChgRntGtn = 0;
		}
		
		if(afChgRntGtn != ""){
			afMnrnt = 0;
			/**
				해당 숫자를 정수형으로 변경(정규 표현식으로)
			**/
			if(bfChgRntGtn != 0){
				bfChgRntGtn = parseInt(bfChgRntGtn.replace(/,/gi, ""));
			}
			if(afChgRntGtn != 0){
				afChgRntGtn = parseInt(afChgRntGtn.replace(/,/gi, ""));
			}
			if(bfMnrnt != 0){
				bfMnrnt = parseInt(bfMnrnt.replace(/,/gi, ""));
			}
			
			kBankStdRate = kBankStdRate/100;
			
			cNvrsCalcRt = cNvrsCalcRt/100;
			
			var stdRating = cNvrsCalcRt + kBankStdRate;
			/**
				계산
			**/
			if(bfMnrnt == 0){
				bfChgRntGtnTot = bfChgRntGtn;	// 임대료총액 == 변경전 임대보증금
			}else{
				bfChgRntGtnTot = (bfChgRntGtn) + (bfMnrnt*12)/stdRating;			// 변경 전 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액	
			}
			
			if($("#activateIncr").is(":checked")){
				afMnrnt = (rncrgIncr * bfChgRntGtnTot + bfChgRntGtnTot - afChgRntGtn)/(12/stdRating);
			}else{
				afMnrnt = (bfChgRntGtnTot - afChgRntGtn)/(12/stdRating)
			}
			afChgRntGtnTot = (afChgRntGtn) + (afMnrnt*12)/stdRating;			// 변경 후 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액
			
			bfMnrnt = Math.round(bfMnrnt);
			
			$("#afMnrnt").val((Math.round(afMnrnt)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			if(bfMnrnt == 0){
				$("#bfYnrnt").val(0);	
			}else{
				$("#bfYnrnt").val((bfMnrnt*12).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			}
			$("#afYnrnt").val((Math.round(afMnrnt*12)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			
			calculationStatus="A";
		}else if(afMnrnt != ""){
			afChgRntGtn = 0;
			/**
				해당 숫자를 정수형으로 변경(정규 표현식으로)
			**/
			if(bfChgRntGtn != 0){
				bfChgRntGtn = parseInt(bfChgRntGtn.replace(/,/gi, ""));
			}
			if(bfMnrnt != 0){
				bfMnrnt = parseInt(bfMnrnt.replace(/,/gi, ""));
			}
			if(afMnrnt != 0){
				afMnrnt = parseInt(afMnrnt.replace(/,/gi, ""));
			}
			kBankStdRate = kBankStdRate/100;
			
			cNvrsCalcRt = cNvrsCalcRt/100;
			
			var stdRating = cNvrsCalcRt + kBankStdRate;
			/**
				계산
			**/
			if(bfMnrnt == 0){
				bfChgRntGtnTot = bfChgRntGtn;			// 변경 전 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액
			}else{
				bfChgRntGtnTot = (bfChgRntGtn) + (bfMnrnt*12)/stdRating;			// 변경 전 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액
			}
			bfChgRntGtnTot = (bfChgRntGtn) + (bfMnrnt*12)/stdRating;			// 변경 전 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액
			if($("#activateIncr").is(":checked")){
				afChgRntGtn = rncrgIncr * bfChgRntGtnTot + bfChgRntGtnTot - ((afMnrnt*12)/stdRating);
			}else{
				afChgRntGtn = bfChgRntGtnTot - ((afMnrnt*12)/stdRating);
			}
			afChgRntGtnTot = (afChgRntGtn) + (afMnrnt*12)/stdRating;			// 변경 후 임대보증금 + 월임대료*12/(0.35 + 한국은행 기준금리) = 임대료총액
			
			afChgRntGtn = Math.round(afChgRntGtn);
			
			$("#afChgRntGtn").val(afChgRntGtn.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			if(bfMnrnt == 0){
				$("#bfYnrnt").val(0);
			}else{
				$("#bfYnrnt").val((bfMnrnt*12).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			}
			$("#afYnrnt").val((afMnrnt*12).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
			calculationStatus="B";
		}
		resetParameter="N";
		 in_historyPut();
	}
	 // 저장
	function in_historyPut(){	    
	  	var checkValue = $("input[name=calcMode]:checked").val(); //변경 라디오 
	  	var isActivateIncr = "N";
	  	if($("#activateIncr").is(":checked")){
	  	  isActivateIncr = "Y";
	  	}
	      $("#his1").val($("#bfChgRntGtn").val()); ///임대보증금(전)
	 	  $("#his2").val($("#bfMnrnt").val()); //월임대료 (전)
	  	  $("#his3").val($("#bfYnrnt").val()); //연임대료 (전) 
	  	  $("#his4").val($("#afChgRntGtn").val()); // 임대보증금(후)
	      $("#his5").val(  		$("#afMnrnt").val()); //월임대료 (후)
	      $("#his6").val(  		$("#afYnrnt").val()); //연임대료 (후) 
	      $("#his7").val(  		$("#rncrgIncr").val()); //연임대료상한율
	      $("#his8").val(  		checkValue); //연임대료상한율 체크
	      $("#his9").val(  		isActivateIncr); //변경 라디오            
	      $("#his10").val(  		$("#kBankStdRate").val());  //기준금리          
	      sethistoryPut( 2 );
  }
	//적용
	function fn_historyPut( his1 , his2, his3, his4, his5, his6, his7, his8 ){

		
		$("#bfChgRntGtn").val(his1); $("#bfChgRntGtnView").text( numberToKorean(his1)) //임대보증금(전)
		$("#bfMnrnt").val(his2); //월임대료 (전)
		$("#bfYnrnt").val(his3); //연임대료 (전) 
		$("#afChgRntGtn").val(his4); //임대보증금(후)
		$("#afMnrnt").val(his5); //월임대료 (후) 
		$("#afYnrnt").val(his6); //연임대료 (후) 
		$("#rncrgIncr").val(his7); //연임대료상한율
		$("#rncrgIncr").val(his7); //연임대료상한율
		var checkValue = $("input[name=calcMode]:checked").val(); //변경 라디오
	 		$("#activateIncr").prop("checked",true); //인상률 적용
	 //	if($("#activateIncr").is(":checked")){
		$("#kBankStdRate").val(3.25); //기준금리
	}
	
	/***
		해당 모든 항목에 0의 값을 채운다
		0, null, undefide의 값이 채워지지 못하게 만든다.
	**/	

	function fn_initVal(value){
		var thisVal = $("#"+value).val();
		var checkValue = $("input[name=calcMode]:checked").val();
		
		if(checkValue == "P"){
			if(thisVal == 0 || thisVal == null || thisVal == "undefind"){
				if(value == "afChgRntGtn" || value == "afMnrnt"){
					thisVal == 0;	// 전세All, 월세All계산을 위함
				}else{
					thisVal = "";	// 0 => "" 으로 변경					
				}
			}
		}else{
			if(thisVal == 0 || thisVal == null || thisVal == "undefind"){
				thisVal = "";	// 0 => "" 으로 변경
			}
		}
		
		var afChgRntGtn = $("#afChgRntGtn");
		var afMnrnt = $("#afMnrnt");
		
		if(checkValue == "P"){
			if(afChgRntGtn.val() != ""){
				afMnrnt.prop("disabled", true);
				afChgRntGtn.prop("disabled", false);
			}else if(afMnrnt.val() != ""){
				afMnrnt.prop("disabled", false);
				afChgRntGtn.prop("disabled", true);
			}else{
				afMnrnt.prop("disabled", false);
				afChgRntGtn.prop("disabled", false);
			}
		}
		return $("#"+value).val(thisVal);
	}
	
</script>

<div id="historyView"></div>
 
		<div class="table-group default top mg-t10">
			<table  style="font-size:15px;">
				<caption>임대료 계산</caption>
				<colgroup>
					<col>
					<col>
					<col>
				</colgroup>
				<thead>
					<tr>
						<th>항목</th>
						<th>변경 전</th>
						<th>변경 후</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<th>임대보증금(원)</th>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" onKeyUp="numberString(this)" onchange="numberString(this)" id="bfChgRntGtn" name="bfChgRntGtn" value=""  data-valid="amt" maxlength="15">
										<span id="bfChgRntGtnView"></span> 원
									</div>
								</div>
							</div>
						</td>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" onKeyUp="numberString(this)" onchange="numberString(this)" id="afChgRntGtn" name="afChgRntGtn" value=""  data-valid="amt" maxlength="15">
									  <span id="afChgRntGtnView"></span> 원
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th>월 임대료(원)</th>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" onKeyUp="numberString(this)" onchange="numberString(this)"id="bfMnrnt" name="bfMnrnt" value=""  data-valid="amt" maxlength="15">
										<span id="bfMnrntView"></span> 원
									</div>
								</div>
							</div>
						</td>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" onKeyUp="numberString(this)" onchange="numberString(this)" id="afMnrnt" name="afMnrnt" value=""  data-valid="amt" maxlength="15">
										<span id="afMnrntView"></span> 원
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th>연 임대료(원)</th>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" id="bfYnrnt" name="bfYnrnt" value=""  data-valid="amt" maxlength="15" disabled="disabled"> 
									</div>
								</div>
							</div>
						</td>
						<td>
							<div class="box-group join right" style="padding-right: 5px; float: left;">
								<div class="box">
									<div class="inr">
										<input type="tel" id="afYnrnt" name="afYnrnt" value=""  data-valid="amt" maxlength="15" disabled="disabled"> 
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th>임대료인상률(%)</th>
						<td colspan="2">
							<div class="box-group align-center">
								<div class="box">
									<div class="inr" id="increaseActivation"><input type="text" id="rncrgIncr" name="rncrgIncr" maxlength="5" value=""  data-valid="float" disabled="disabled"><span>%</span></div>
								</div>
							</div>
						</td>
					</tr>
					<tr id="kBankStdDesc0" style="">
						<th>한국은행기준금리(%)</th>
						<td colspan="2">
							<div class="box-group align-center">
								<div class="box">
									<div class="inr">
										<input type="text" id="kBankStdRate" name="kBankStdRate" maxlength="5"  data-valid="float"> 
									</div>
								</div>
							</div>
						</td>
					</tr>
					<tr id="cNvrsCalDesc0" style="">
						<th>월차임전환시산정률(%)</th>
						<td colspan="2">
							<div class="box-group align-center">
								<div class="box">
									<div class="inr">
									<input type="text" id="cNvrsCalcRt" name="cNvrsCalcRt" maxlength="5" style="background:#2C75B5;color:#ffffff;"   class="single align-right" data-valid="float" disabled="disabled">
									 
									</div>
								</div>
							</div>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="btn-group align-center mg-t18">
        	<span>
				<label><input type="radio" id="calcModeN" name="calcMode" value="N" onclick="onSet(this.value);" checked=""> 변경 후 인상률</label>&nbsp;&nbsp;
				<label><input type="radio" id="calcModeP" name="calcMode" value="P" onclick="onSet(this.value);"> 변경 후 임대료</label>&nbsp;&nbsp;
			</span>
		</div>
		<div class="btn-group align-center mg-t18" id="calcMethod"><button class="btn btn-type5" type="button" onclick="fn_calc_n();" style="width:78px;">계산하기</button>&nbsp;&nbsp;&nbsp;<button class="btn btn-type9" type="button" onclick="fn_reset();" style="width:78px;">초기화</button></div>

		<!-- ▼ 5% 상한 3안 비교 (보증금↑ vs 월세↑) : Js: /housRental/js/culucrease_compare.js -->
		<div class="hr3-box" id="hr3Box">
			<div class="hr3-head">
				<strong>⚖️ 보증금↑ vs 월세↑ 3안 비교표</strong>
				<span class="hr3-sub">5% 상한 기준</span>
			</div>
			<div class="hr3-rate-row">
				<label for="hrCnvRsRt">전월세 전환율</label>
				<input type="number" id="hrCnvRsRt" name="hrCnvRsRt" step="0.01" min="0.01" max="20" inputmode="decimal" value="5.25" data-role="none">
				<span>%</span>
				<button type="button" class="hr3-calc-btn" id="hr3CalcBtn" data-role="none" onclick="fn_compare3();">5% 상한 3안 계산</button>
			</div>
			<p class="hr3-note">※ 적용 전환율은 계약·기준금리에 맞게 조정하세요. (기본값 = 한국은행 기준금리 + 월차임 전환 산정률)</p>
			<div id="hr3Result" class="hr3-result" hidden></div>

			<!-- ▼ 3안 비교 결과 하단: 세입자 재계약 안내 문자 생성·복사 (JS: /housRental/js/culucrease_compare.js) -->
			<div class="hr3-sms" id="hr3SmsBox" hidden>
				<div class="hr3-sms-head">
					<strong>💬 세입자 재계약 안내 문자 1초 복사</strong>
				</div>
				<div class="hr3-sms-tones" role="group" aria-label="문자 문구 톤 선택">
					<button type="button" class="hr3-sms-tone is-on" data-tone="polite" data-role="none" aria-pressed="true">정중한 버전</button>
					<button type="button" class="hr3-sms-tone" data-tone="simple" data-role="none" aria-pressed="false">간단한 버전</button>
				</div>
				<div class="hr3-sms-body" id="hr3SmsText" aria-live="polite"></div>
				<button type="button" class="hr3-sms-copy" id="hr3SmsCopy" data-role="none">📋 문자 복사</button>
				<p class="hr3-sms-msg" id="hr3SmsMsg" aria-live="polite" hidden></p>
			</div>
		</div>

		<!-- 본문 중간 반응형 애드센스 -->
		<?php include __DIR__ . '/include/ad_body_mid.php'; ?>

		<div class="guide-text" style="font-size:11px;">
        	<span>※</span>
            <span>임대료 인상률 = (변경후 환산보증금 - 변경전 환산보증금) ÷ 변경전 환산보증금 x 100</span>
		</div>
        <div class="guide-text" style="font-size:11px;">
        	<span>※</span>
			<span>환산보증금 = 임대보증금 + (월임대료 x 12) ÷ 5.25%</span>
    	</div>
        <div class="guide-text" style="font-size:11px;">
        	<span>※</span>
			<span>예시) 5.25% = 2%(주택임대차 보호법 제7조의2[월차임 전환 시 제한 산정률]) + 3.25%(2026년 11월 26일 한국은행 기준금리) 기준</span>
    	</div>
        <div class="guide-text" id="kBankStdDesc1" style="font-size: 11px;">
        	<span>※</span>
			<span>
				<a href="https://www.bok.or.kr/portal/singl/baseRate/list.do?dataSeCd=01&amp;menuNo=200643" target="_blank" style="color:#2C75B5;font-weight:bold;">
					한국은행 기준금리
				</a> 입력에 따라 월차임 전환 시 산정률이 계산됩니다.
			</span>
    	</div>
        <div class="guide-text" id="kBankStdDesc2" style="font-size: 11px;">
        	<span>※</span>
			<span>[인상률 적용]을 선택하면 입력한 인상률에 맞추어 임대보증금 또는 월 임대료가 계산됩니다.</span>
    	</div>
		<div class="guide-text" id="kBankStdDesc3" style="font-size: 11px;">
        	<span>※</span>
			<span>[인상률 적용]을 선택하지 않으면 인상률(증액)없이 임대보증금 또는 월 임대료가 계산됩니다.</span>
    	</div>
 
	<?php
	//include($mainRoot  ."/stock/include/AD_320_50_list40.php"); 	
	?>
    <div id="koreaBankReferances" class="width-auto" style="padding: 25px;">
		<p class="form-title mg-t18">최근 한국은행 기준금리 변동현황</p>
		<p class="kbank-basis">기준일 <b>2026.12.21</b> 렌트홈 원문 확인 · 최신: 2026-11-26 기준금리 3.25% + 월차임전환시산정률 2% = <b>5.25%</b></p>
		<div class="table-group default top mg-t10">
			<table class="kbank-table">
				<caption>한국은행 기준금리 변동현황</caption>
				<colgroup>
					<col>
					<col>
					<col>
					<col>
				</colgroup>
				<thead>
					<tr>
						<th>변경일자</th>
						<th>월차임 전환<br>산정률(%)</th>
						<th>기준<br>금리(%)</th>
						<th>합계(%)</th>
					</tr>
				</thead>
				<tbody>
					<tr class="kbank-latest">
						<td>2026-11-26</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.25); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.25<br><span class="kbank-now">현재</span></td>
					</tr>
					<tr>
						<td>2026-08-27</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.00</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.00); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.00</td>
					</tr>
					<tr>
						<td>2026-07-16</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>2.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(2.75); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>4.75</td>
					</tr>
					<tr>
						<td>2025-05-29</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>2.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(2.50); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>4.50</td>
					</tr>
					<tr>
						<td>2025-02-25</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>2.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(2.75); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>4.75</td>
					</tr>
					<tr>
						<td>2024-11-28</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.00</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.00); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.00</td>
					</tr>
					<tr>
						<td>2024-10-11</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.25); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.25</td>
					</tr>
					<tr>
						<td>2023-01-13</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.50); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.50</td>
					</tr>
					<tr>
						<td>2022-11-24</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.25); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.25</td>
					</tr>
					<tr>
						<td>2022-10-12</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>3.00</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(3.00); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>5.00</td>
					</tr>
					<tr>
						<td>2022-08-25</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>2.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(2.50); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>4.50</td>
					</tr>
					<tr>
						<td>2022-07-13</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>2.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(2.25); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>4.25</td>
					</tr>
					<tr>
						<td>2022-05-26</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>1.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.75); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>3.75</td>
					</tr>
					<tr>
						<td>2022-04-14</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>1.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.50); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>3.50</td>
					</tr>
					<tr>
						<td>2022-01-14</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>1.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.25); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>3.25</td>
					</tr>
					<tr>
						<td>2021-11-25</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>1.00</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.00); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>3.00</td>
					</tr>
					<tr>
						<td>2021-08-26</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>0.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(0.75); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>2.75</td>
					</tr>
					<tr>
						<td>2020-09-29</td>
						<td>2</td>
						<td><div class="kbank-rate-cell"><span>0.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(0.50); javascript:fn_cNvrsCalcRt(2);">적용</button></div></td>
						<td>2.50</td>
					</tr>
					<tr>
						<td>2020-05-28</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>0.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(0.50); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>4.00</td>
					</tr>
					<tr>
						<td>2020-03-17</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>0.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(0.75); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>4.25</td>
					</tr>
					<tr>
						<td>2019-10-16</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>1.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.25); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>4.75</td>
					</tr>
					<tr>
						<td>2019-07-18</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>1.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.50); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>5.00</td>
					</tr>
					<tr>
						<td>2018-11-30</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>1.75</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.75); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>5.25</td>
					</tr>
					<tr>
						<td>2017-11-30</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>1.50</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.50); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>5.00</td>
					</tr>
					<tr>
						<td>2016-06-09</td>
						<td>3.5</td>
						<td><div class="kbank-rate-cell"><span>1.25</span><button class="setBankRate" type="button" onclick="javascript:fn_kBankRatingSet(1.25); javascript:fn_cNvrsCalcRt(3.5);">적용</button></div></td>
						<td>4.75</td>
					</tr>
					<tr>
						<td>2015-06-11</td>
						<td>–</td>
						<td>1.50</td>
						<td>–</td>
					</tr>
					<tr>
						<td>2015-03-12</td>
						<td>–</td>
						<td>1.75</td>
						<td>–</td>
					</tr>
					<tr>
						<td>2014-10-15</td>
						<td>–</td>
						<td>2.00</td>
						<td>–</td>
					</tr>
					<tr>
						<td>2014-08-14</td>
						<td>–</td>
						<td>2.25</td>
						<td>–</td>
					</tr>
					<tr>
						<td>2013-05-09</td>
						<td>–</td>
						<td>2.50</td>
						<td>–</td>
					</tr>
				</tbody>
			</table>
		</div>
		<p class="kbank-foot">※ 2015년 이전 행은 렌트홈 원문 표에 월차임전환시산정률이 ‘–’로 표기되어 적용 버튼을 두지 않았습니다.</p>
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

<script src="/housRental/js/culucrease_compare.js?v=20261221a"></script>
                
</div> 
</body>
</html>

