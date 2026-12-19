<?php 
header('Content-Type: text/html; charset=UTF-8');
include("accsesDB.php");

$fcm_id = $_REQUEST["fcm_id"];
if(empty($fcm_id)) $fcm_id = "WEB_USER_".$_SERVER['REMOTE_ADDR'];

$key = mysqli_real_escape_string($conn, $_REQUEST["key"]); 

if(!empty($fcm_id)){
	$query = "DELETE FROM housRental_cul_his WHERE fcm_id ='$fcm_id' AND keyNo ='$key'  ; ";
	mysqli_query($conn, $query);
}
 
 
?>