<script> 
//상세
function stockDitalMove(isNo , isNm) { 

	location.href="https://cronya.pe.kr/stock/stockDetail.php?isNo="+isNo+"&isNm="+isNm;
}
</script> 
    <div data-role="panel" class="jqm-search-panel" data-position="right" data-display="overlay" data-theme="a">   
<div class="ui-panel-inner"> 
<ul class="jqm-list ui-listview" data-filter-placeholder="알리미 검색" data-filter-reveal="true">

 
    <?php  
    
    //경기도  헤더정보 
if("" != $_TOKEN_FCM_ID ){ ?>
     <li data-filtertext="introduction overview getting started" class="">
      <br>* 알리미 설정목록 
     </li>
 <?php
  $query = "   SELECT a.DTLS_COM_NM , a.dtls_cd , a.cd_val1 , service_key FROM sy_co_Detail a, school_fcm_yn b 
  WHERE a.DTLS_COM_NM = b.service_key AND a.use_yn ='Y' AND b.send_yn='Y' AND b.fcm_id =  '".$_TOKEN_FCM_ID."'";
  $res = mysql_query($query, $conn); 
         
  if(mysqli_num_rows($res)){ 
    while ($row  = mysqli_fetch_array($res, MYSQLI_BOTH)) {  ?>
     <li data-filtertext="introduction overview getting started" class="">
      <a href="<?php echo $row["cd_val1"]?>" data-ajax="false" class="ui-btn"> <?php echo $row["DTLS_COM_NM"]?> </a>
     </li>    
 <?php
  	}
  }

}else{
 ?>
      <li data-filtertext="introduction overview getting started" class="">
      <br> APP에서 알림설정 해주세요.
     </li>
 <?php 
}
    ?>
                                       <?php   	//다음 광고 
	include("/hosting/windmoter/html/stock/include/AD_250_250_left.php");?>    <div>
                             
                             광고문의 windmoter@gmail.com  </div>
    </ul>

                           

 
 
    </div> 
                
       