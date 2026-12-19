<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<ul> 계산기 히스토리
<?php
  //https://cronya.pe.kr/housRental/include/historyList.php?fcm_id=5
//전종목 검색 시 html 떨굴 데이터

include("accsesDB.php");
$fcm_id = $_REQUEST["fcm_id"];
if(empty($fcm_id)) $fcm_id = "WEB_USER_".$_SERVER['REMOTE_ADDR'];

$cul_type = mysqli_real_escape_string($conn, $_REQUEST["cul_type"]);

if(!empty($fcm_id)){
  $query = "select key_date ,keyNo ,his1 ,his2 ,his3 ,his4 ,his5 ,his6 ,his7 ,his8 ,his9 ,his10 ,his11 ,his12 ,his13   from housRental_cul_his
   where fcm_id='$fcm_id' and cul_type='$cul_type' 
   order by keyNo desc"  ;
  $res = mysqli_query($conn, $query);
  $count=mysqli_num_rows($res);
  if ($count > 0) {   
    	
    $rowCount = 1;
    while ($row = mysqli_fetch_array($res, MYSQLI_BOTH)) { 
    	if($cul_type ==2){//임대상한률 계산
    ?> 
                 
    <li >
     <table width="100%"   >
    
      <tbody>
    
    <tr style="height : 25px;  "> 
      <td   ><?php echo substr( $row[0], 0, 10)?> </td>
    <td   >  <?php echo $row[8]?>% 인상 시  <?php echo $row[6]?>원</td>
    <td ><input type="button"  onclick="fn_historyPut( '<?php echo $row[2]?>' ,'<?php echo $row[3]?>'  ,'<?php echo $row[4]?>'  ,'<?php echo $row[5]?>'  
    ,'<?php echo $row[6]?>'  ,'<?php echo $row[7]?>'  ,'<?php echo $row[8]?>'   ,'<?php echo $row[9]?>'  ,'<?php echo $row[10]?>'  
    ,'<?php echo $row[11]?>'  ,'<?php echo $row[12]?>'  ,'<?php echo $row[13]?>'   ,'<?php echo $row[14]?>'  )"   value="적용" > &nbsp;&nbsp;&nbsp; 
    <input type="button"  onclick="sethistoryDel('<?php echo $row[1]?>' ,'<?php echo $cul_type?>' )"  value="삭제"  ></td> 
    </tr>
    
    	</tbody>
     </table>	 
    </li>
    <?php
    	}else{
    ?>
	<li >
     <table width="100%"   >
    
      <tbody>
    
    <tr style="height : 25px;  "> 
      <td   ><?php echo substr( $row[0], 0, 10)?>  </td>
    <td   ><?php echo $row[8]?> </td>
    <td ><input type="button"  onclick="fn_historyPut( '<?php echo $row[2]?>' ,'<?php echo $row[3]?>'  ,'<?php echo $row[4]?>'  ,'<?php echo $row[5]?>'  
    ,'<?php echo $row[6]?>'  ,'<?php echo $row[7]?>'  ,'<?php echo $row[8]?>'   ,'<?php echo $row[9]?>'  ,'<?php echo $row[10]?>'  
    ,'<?php echo $row[11]?>'  ,'<?php echo $row[12]?>'  ,'<?php echo $row[13]?>'   ,'<?php echo $row[14]?>'  )"   value="적용" > &nbsp;&nbsp;&nbsp; 
    <input type="button"  onclick="sethistoryDel('<?php echo $row[1]?>' ,'<?php echo $cul_type?>' )"  value="삭제"  ></td> 
    </tr>
    
    	</tbody>
     </table>	 
    </li>    
    <?php 
    	}		
      $rowCount++;
    }
  }
}?> 
</ul>  