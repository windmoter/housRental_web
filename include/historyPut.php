<?php 
header('Content-Type: text/html; charset=UTF-8');
include("accsesDB.php");

$fcm_id = $_REQUEST["fcm_id"];
if(empty($fcm_id)) $fcm_id = "WEB_USER_".$_SERVER['REMOTE_ADDR']; // 웹 브라우저 대응

$cul_type = mysqli_real_escape_string($conn, $_REQUEST["cul_type"]); 
$his1 = mysqli_real_escape_string($conn, $_REQUEST["his1"]); 
$his2 = mysqli_real_escape_string($conn, $_REQUEST["his2"]); 
$his3 = mysqli_real_escape_string($conn, $_REQUEST["his3"]); 
$his4 = mysqli_real_escape_string($conn, $_REQUEST["his4"]); 
$his5 = mysqli_real_escape_string($conn, $_REQUEST["his5"]); 
$his6 = mysqli_real_escape_string($conn, $_REQUEST["his6"]); 
$his7 = mysqli_real_escape_string($conn, $_REQUEST["his7"]); 
$his8 = mysqli_real_escape_string($conn, $_REQUEST["his8"]); 
$his9 = mysqli_real_escape_string($conn, $_REQUEST["his9"]); 
$his10 = mysqli_real_escape_string($conn, $_REQUEST["his10"]); 
$his11 = mysqli_real_escape_string($conn, $_REQUEST["his11"]); 
$his12 = mysqli_real_escape_string($conn, $_REQUEST["his12"]); 
$his13 = mysqli_real_escape_string($conn, $_REQUEST["his13"]);   
 
if(!empty($fcm_id)){
	$query = "INSERT INTO housRental_cul_his(fcm_id , cul_type ,his1 ,his2 ,his3 ,his4 ,his5 ,his6 ,his7 ,his8 ,his9 ,his10 ,his11 ,his12 ,his13  ) 
	          Values ('$fcm_id' ,'$cul_type'  ,'$his1' ,'$his2' ,'$his3','$his4','$his5','$his6','$his7','$his8','$his9','$his10','$his11','$his12','$his13' ) 
	          ON DUPLICATE KEY UPDATE fcm_id = '$fcm_id' , cul_type = '$cul_type' , his1 = '$his1'
	          , his2 = '$his2', his3 = '$his3', his4 = '$his4', his5 = '$his5', his6 = '$his6', his7 = '$his7', his8 = '$his8' 
	          , his9 = '$his9', his10 = '$his10', his11 = '$his11', his12 = '$his12', his13 = '$his13'  ; ";
	
	mysqli_query($conn, $query);
}
 
 
?>