<?php  
include("accsesDB.php");

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
 
$_TOKEN = $_REQUEST["token"] ?? '';
$_TOKEN_FCM_ID = ""; // 토큰 키 값
$_PUSHINFO = ""; // 설정된 정보 (부천|인천|)
//$_KEY_NM = "";
$isPush = ""; // body push 설정 여부
//서울시  헤더정보
$market_seoul_type = rawurldecode($_REQUEST['setype']);
 
if("" != $market_seoul_type ){
  $_KEY_NM="서울교육청";
  $market_seoul_nm = "전 지역";
  $marketQueryPu = 	"  ";
  //서울시 지역
  $query = "  SELECT  GRP_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0002' AND DTLS_CD  = '".$market_seoul_type."'   AND use_yn='Y' ";
  $res = mysql_query($query, $conn);
   
  if(mysqli_num_rows($res)){
  	$row = mysqli_fetch_assoc($res);
  
  	$_KEY_NM=  $row["DTLS_COM_NM"];
  	$market_gubun_nm = "<b style='color:blue'>". $row["DTLS_COM_NM"]."</B>";
  	$cityKeyArray = explode('/' ,  $row["DTLS_COM_NM"]);
    $cnt = count($cityKeyArray);
    if($cnt > 0  ){
      $marketQueryPu = $marketQueryPu ." and  city_key in (";
      for($i = 0 ; $i < $cnt ; $i++){  
        if($i != 0  ){
          $marketQueryPu = $marketQueryPu ."," ;
        }
      	$marketQueryPu = $marketQueryPu .	"  '".$cityKeyArray[$i] . "' ";    
      } 
      $marketQueryPu = $marketQueryPu ." )";
    }
  }  

}
//경기도  헤더정보
$market_gubun_type = rawurldecode($_REQUEST['type']);
if("" != $market_gubun_type ){
  $_KEY_NM="경기도";
  $market_gubun_nm = "전 지역";
  $marketQueryPu = 	"  ";
  //경기도 지역
  $query = "  SELECT  GRP_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0001' AND DTLS_CD  = '".$market_gubun_type."'   AND use_yn='Y' ";
  $res = mysql_query($query, $conn);
   
  if(mysqli_num_rows($res)){
  	$row = mysqli_fetch_assoc($res);
  
  	$_KEY_NM=  $row["DTLS_COM_NM"];
  	$market_gubun_nm = "<b style='color:blue'>". $row["DTLS_COM_NM"]."</B>";
  	$marketQueryPu = 	" and city_key = '".$market_gubun_type."' ";
  }

}
if(strlen($_TOKEN)  > 0){ // 앱 인경우만

	// 1. 데이터베이스에서  계정 알리미 설정 정보가져오기
	$query = " SELECT  a.fcm_id , service_key  , b.send_yn  FROM  school_fcm_users a LEFT JOIN school_fcm_yn  b  ON  a.fcm_id =  b.fcm_id  WHERE   a.use_yn ='Y'   AND Token ='". $_TOKEN."'"; 
	$res  = mysql_query($query , $conn);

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
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="naver-site-verification" content="5b2aef2d1ca41fd28a5b624046cbb2d2cf4b8c03"/>
        <title> 방과후강사 </title>
        
        <meta name="description" content="방과후강사">
        <meta name="robots" content="index,follow">
        <meta property="og:type" content="website">
		<meta property="og:title" content="방과후교사알림">
		<meta property="og:description" content="방과후강사, 방과후교사, 방과후교사 채용공고,알림이,알리미,채용공고,공고, 구인">
		<meta property="og:image" content="<? echo $hostUrl ?>/housRental/img/appLogo2.png>
		<meta property="og:url" content="<? echo $hostUrl ?>/">
        <link rel="canonical" href="<? echo $hostUrl ?>/housRental/index.html">
        
        
        <link rel="stylesheet" href="http://demos.jquerymobile.com/1.4.5/css/themes/default/jquery.mobile-1.4.5.min.css">
        <link rel="stylesheet" href="http://demos.jquerymobile.com/1.4.5/_assets/css/jqm-demos.css">
        <link rel="shortcut icon" href="<? echo $hostUrl ?>/housRental/img/appLogo2.png">
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,700">
        <script src="http://demos.jquerymobile.com/1.4.5/js/jquery.js"></script>
        <script src="http://demos.jquerymobile.com/1.4.5/_assets/js/index.js"></script>
        <script src="http://demos.jquerymobile.com/1.4.5/js/jquery.mobile-1.4.5.min.js"></script>      
        
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script type="text/javascript" src="//t1.daumcdn.net/adfit/static/ad.min.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-2281115817010682",
    enable_page_level_ads: true
  }); 
  /*
$( document ).on( "pagecreate", ".jqm-demos ui-page ui-page-theme-a ui-page-footer-fixed", function( event ) {  
$( this).find( ".daum_ddn_area" ).remove();
});*/
</script>
</head>
<body>
<div data-role="page" class="jqm-demos" data-quicklinks="true"> 
<script> 
//광고  hash 에서 삭제 
 $( ".jqm-demos.ui-page.ui-page-theme-a.ui-page-footer-fixed" ).find( "ins" ).remove() ;
 
 
 
 //fmc 
function setPushUser( send_yn ) {   
//ajax 계정 별 알림이
	$.ajax({
	    type: 'post',
	    dataType: 'text',
	    url: 'https://cronya.pe.kr/housRental/include/push_school_token_user.php',
	    data: {'fcm_id' : '<?php echo $_TOKEN_FCM_ID?>' , 'key_nm' : '<?php echo $_KEY_NM?>' , 'send_yn' : send_yn},
	    success: function (data) {
	        console.log(data);
	        setPushBodyChick( ) ;

	    },
	    error: function ( ) {
	    	alert( "알리미 등록에 실패하였습니다.");
	    }
	});

}

// left 메뉴 알람 표시
function setPushLeft(pushList ) {  
  var _PUSHINFO= "<?echo $_PUSHINFO ?>";

 
  $("#inEd").html("알람해제");
  $("#inGyNam").html("알람해제");
 
  
  <?// 서울시
  	$querySH0002 = "  SELECT  DTLS_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0002' AND use_yn='Y' order by  id asc";
  	$resSH0001 = mysql_query($querySH0002, $conn); 
  	if(mysqli_num_rows($resSH0002)){ 
  	  $rowSH0002Num =0;
  		while ($rowSH0002 = mysqli_fetch_array($resSH0002, MYSQLI_BOTH)) {
  		?>
  		  $("#seoulEd_<?echo $rowSH0002[0]?>").html("알람해제");
        if (_PUSHINFO.indexOf("<?echo $rowSH0002[1]?>") != -1) {
     		  $("#seoulEd_<?echo $rowSH0002[0]?>").html("알람");     
        } 		                		
  		<? 
  		   $rowNum++;
  		}
  	}
  ?>   
  if (_PUSHINFO.indexOf("인천") != -1) {
    $("#inEd").html("알람");    
  }
  if (_PUSHINFO.indexOf("경상남도교육청") != -1) { 
    $("#inGyNam").html("알람");      
  }   
  <?// 경기도
  	$querySH0001 = "  SELECT  DTLS_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0001' AND use_yn='Y' order by  id asc";
  	$resSH0001 = mysql_query($querySH0001, $conn); 
  	if(mysqli_num_rows($resSH0001)){ 
  	  $rowSH0001Num =0;
  		while ($rowSH0001 = mysqli_fetch_array($resSH0001, MYSQLI_BOTH)) {
  		?>
  		  $("#gyeonggi_<?echo $rowSH0001[0]?>").html("알람해제");
        if (_PUSHINFO.indexOf("<?echo $rowSH0001[1]?>") != -1) {
     		  $("#gyeonggi_<?echo $rowSH0001[0]?>").html("알람");     
        } 		                		
  		<? 
  		   $rowNum++;
  		}
  	}
  ?>     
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
</script>
    <div data-role="header" class="jqm-header"  ><!--1_336x75.png , 2_322x75.png-->
    
                <h2><a href="/housRental/main.php" title="stock magic" data-ajax="false"><img src="/housRental/img/webLogo2.png?test=1" alt="stock"></a></h2>
                <p>UPDATE DAY : <?php echo $updateViewDay?> 일 </p>
        <a href="#" class="jqm-navmenu-link ui-btn ui-btn-icon-notext ui-corner-all ui-icon-bars ui-nodisc-icon ui-alt-icon ui-btn-left">Menu</a> 
<!--         <a href= "javascript:window.location.reload(true);" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-refresh ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a> 
        <a href= "javascript:window.history.back();" class="ui-btn ui-btn-icon-notext ui-corner-all ui-icon-back ui-nodisc-icon ui-alt-icon ui-btn-right">Search</a> -->
      <a href="#" class="jqm-search-link ui-nodisc-icon ui-alt-icon ui-btn-right ui-btn ui-icon-search ui-btn-icon-notext ui-corner-all" data-role="button" role="button">Search</a> 
    </div><!-- /header -->
<? //   echo $isPush."=====".$_PUSHINFO;?>