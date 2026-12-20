<?php  
include("accsesDB.php");

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
 
$_TOKEN = $_REQUEST["token"] ?? '';
if (!isset($_KEY_NM)) { $_KEY_NM = "임대사업자"; } // rentalPut.php 등에서 참조(미정의 시 PHP 경고가 JS로 새는 것 방지)
$_TOKEN_FCM_ID = ""; // 토큰 키 값
$_PUSHINFO = ""; // 설정된 정보 (부천|인천|)
//$_KEY_NM = "";
$isPush = ""; // body push 설정 여부


if(strlen($_TOKEN)  > 0){ // 앱 인경우만

	// 1. 데이터베이스에서  계정 알리미 설정 정보가져오기
	$query = " SELECT   fcm_id   FROM  housRental_fcm_users  WHERE   use_yn ='Y'   AND Token ='". $_TOKEN."'"; 
	$res  = mysqli_query($conn, $query);

	if($res){
		while ($row = mysqli_fetch_array($res, MYSQLI_BOTH)) {	 
			if("Y" == $row[2]) {
				$o=$o."|".$row[1]; 
			}
			$_TOKEN_FCM_ID = $row[0];
		}
	}
	$_PUSHINFO= $o;
	$isPush        = strpos($_PUSHINFO , $_KEY_NM);

}
$updateDay =  date("Ymd"); 
 
$updateViewDay =date( "Y-m-d", strtotime( $updateDay ) );


?>
<!DOCTYPE html>
<html>
<head>
       
         <meta http-equiv="content-type" content="text/html; charset=UTF-8" /> 
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="naver-site-verification" content="5b2aef2d1ca41fd28a5b624046cbb2d2cf4b8c03"/>
        <title>임대사업자</title>
        
        <meta name="description" content="임대사업자">
        <meta name="robots" content="index,follow">
        <meta property="og:type" content="website">
		<meta property="og:title" content="임대사업자">
		<meta property="og:description" content="임대사업자, 주택임대사업자, 일반임대사업자">
		<meta property="og:image" content="<?php echo $hostUrl ?>/housRental/img/appLogo2.png">
		<meta property="og:url" content="<?php echo $hostUrl ?>/housRental/main.php">
        <link rel="canonical" href="<?php echo $hostUrl ?>/housRental/main.php">
        
        
		<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css">
        <link rel="stylesheet" href="https://demos.jquerymobile.com/1.4.5/_assets/css/jqm-demos.css">
        <link rel="shortcut icon" href="<?php echo $hostUrl ?>/housRental/img/appLogo2.png">
        <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css">
        <link rel="stylesheet" href="/housRental/css/modern.css?v=20261220e">
        <script src="https://demos.jquerymobile.com/1.4.5/js/jquery.js"></script>
        <script src="https://demos.jquerymobile.com/1.4.5/_assets/js/index.js"></script>
        <script src="https://demos.jquerymobile.com/1.4.5/js/jquery.mobile-1.4.5.min.js"></script>      
         
<script type="text/javascript" src="//t1.daumcdn.net/adfit/static/ad.min.js"></script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-2281115817010682",
    enable_page_level_ads: true
  }); 
</script>
</head>
<body>
<div data-role="page" class="jqm-demos" data-quicklinks="true"> 
<script> 
//광고  hash 에서 삭제 
 $( ".jqm-demos.ui-page.ui-page-theme-a.ui-page-footer-fixed" ).find( "ins" ).remove() ;
 
 
 
 //history 저장
function sethistoryPut( cul_type ) {   

	$.ajax({
	    type: 'post',
	    dataType: 'text',
	    url: 'include/historyPut.php',
	    data: {'fcm_id' : '<?php echo $_TOKEN_FCM_ID?>' 
	    , 'his1' : $("#his1").val()
	    , 'his2' : $("#his2").val()	    
	    , 'his3' : $("#his3").val()	    
	    , 'his4' : $("#his4").val()	    
	    , 'his5' : $("#his5").val()
	    , 'his6' : $("#his6").val()	    
	    , 'his7' : $("#his7").val()	    
	    , 'his8' : $("#his8").val()	    
	    , 'his9' : $("#his9").val()	    
	    , 'his10' : $("#his10").val()
	    , 'his11' : $("#his11").val()	    
	    , 'his12' : $("#his12").val()	    
	    , 'his13' : $("#his13").val()	     	    	    
	    , 'cul_type' : cul_type
	    },
	    success: function (data) {
	      console.log(data);
	      gethistoryList(cul_type) ;

	    },
	    error: function ( ) {
	    	alert( "알리미 등록에 실패하였습니다.");
	    }
	});

}
 
 //history 삭제
function sethistoryDel( key  ,cul_type) {   
//ajax 계정 별 알림이
	$.ajax({
	    type: 'post',
	    dataType: 'text',
	    url: 'include/historyDel.php',
	    data: {'fcm_id' : '<?php echo $_TOKEN_FCM_ID?>' , 'key' : key  },
	    success: function (data) {
	        console.log(data);
	        gethistoryList(cul_type) ;

	    },
	    error: function ( ) {
	    	alert( "알리미 등록에 실패하였습니다.");
	    }
	});

}

 //history 리스트
function gethistoryList( cul_type) {   
//ajax 계정 별 알림이
	$.ajax({
	    type: 'post',
	    dataType: 'text',
	    url: 'include/historyList.php',
	    data: {'fcm_id' : '<?php echo $_TOKEN_FCM_ID?>' ,'cul_type' : cul_type  },
	    success: function (data) {
	        console.log(data);
	        $("#historyView").html(data)  ;

	    },
	    error: function ( ) {
	    	alert( "알리미 등록에 실패하였습니다.");
	    }
	});

}
 
//body 알리미 설정 
function setPushBodyChick( ) {   
 	if(document.getElementById('push').style.display =="none"){
		document.getElementById('push').style.display = '';
		document.getElementById('noPush').style.display = 'none';
		document.getElementById('pushText').innerHTML="<h3>※ 알림이 등록※</h3>  - "+_keyNm+"  알림이가 등록 되었습니다.<br>- 당일등록 공고 10시,14시,20시 알림 ";

 	}else{
		document.getElementById('push').style.display = 'none';
		document.getElementById('noPush').style.display = ''; 
		document.getElementById('pushText').innerHTML="<h3>※ 알림이 해제※</h3>  - "+_keyNm+"  알림이가 해제 되었습니다.<br>- 다시 클릭 후 등록하세요. ";		
 	}
}
//body 알람 표시
function setPushBody(isPush ) {   

			if( isPush != "") {     //설정됨
				document.getElementById('push').style.display = '';
				document.getElementById('noPush').style.display = 'none';
				document.getElementById('pushText').innerHTML="<h3>※ 알림이 해제※</h3>  - "+_keyNm+"  알림이가 해제되었습니다.<br>- 다시 클릭 후 등록하세요. ";		
			}else{		

				document.getElementById('push').style.display = 'none';
				document.getElementById('noPush').style.display = ''; 
				document.getElementById('pushText').innerHTML="<h3>※ 알림이 설정※</h3>  - "+_keyNm+"  알림이가 설정되었습니다.<br>- 당일등록 공고 10시,14시,20시 알림 ";
			}
 
}
<?php if(strlen($_TOKEN)  > 0){ // 앱 인경우만?>
window.onload = function () {
  setPushLeft();
	setPushBody('<?php echo $isPush?>');

}
<?php }?>



  function numberString(x) {
      var v = String(x.value == null ? "" : x.value).replace(/,/gi, "");
      if(!isNaN(v)  ) { // true
 
        $('#'+$(x).attr('id')+'View').text(numberToKorean(v));
      }else{
         alert( "숫자로 입력 해 주세요.");
         return false;
      }
      
  }	 
  function numberFormat(x) {
      return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }
  
  function numberToKorean(number){
      var inputNumber  = number < 0 ? false : number;
      var unitWords    = ['', '만', '억', '조', '경'];
      var splitUnit    = 10000;
      var splitCount   = unitWords.length;
      var resultArray  = [];
      var resultString = '';
  
      for (var i = 0; i < splitCount; i++){
          var unitResult = (inputNumber % Math.pow(splitUnit, i + 1)) / Math.pow(splitUnit, i);
          unitResult = Math.floor(unitResult);
          if (unitResult > 0){
              resultArray[i] = unitResult;
          }
      }
  
      for (var i = 0; i < resultArray.length; i++){
          if(!resultArray[i]) continue;
          resultString = String(numberFormat(resultArray[i])) + unitWords[i] + resultString;
      }
  
      return resultString;
  }	 
	
</script>
    <div data-role="header" class="jqm-header"  ><!--1_336x75.png , 2_322x75.png-->
    
                <h2><a href="/housRental/main.php" title="stock magic" data-ajax="false"><img src="/housRental/img/webLogo2.png?test=1" alt="stock"></a></h2>
                <p>UPDATE DAY : <?php echo $updateViewDay?> 일 </p>
        <a href="#" class="jqm-navmenu-link ui-btn ui-btn-icon-notext ui-corner-all ui-icon-bars ui-nodisc-icon ui-alt-icon ui-btn-left">Menu</a> 
<!--         <a href= "javascript:window.location.reload(true);" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-refresh ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a> 
        <a href= "javascript:window.history.back();" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-back ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a> -->
     
      <a href="#" class="jqm-search-link ui-nodisc-icon ui-alt-icon ui-btn-right ui-btn ui-icon-audio  ui-btn-icon-notext ui-corner-all" data-role="button" role="button">Search</a> 
    </div><!-- /header -->
<?php //   echo $isPush."=====".$_PUSHINFO;?>
<input type="hidden"  id="his1"  >
<input type="hidden"  id="his2"  >
<input type="hidden"  id="his3"  >
<input type="hidden"  id="his4"  >
<input type="hidden"  id="his5"  >
<input type="hidden"  id="his6"  >
<input type="hidden"  id="his7"  >
<input type="hidden"  id="his8"  >
<input type="hidden"  id="his9"  >
<input type="hidden"  id="his10"  >
<input type="hidden"  id="his12"  >
<input type="hidden"  id="his13"  >
<input type="hidden"  id="his14"  >
<input type="hidden"  id="his15"  >
