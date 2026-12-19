<?php 
include("/hosting/windmoter/html/stock/include/common.php");
include($mainRoot  ."/stock/include/accsesDB.php");
$token = $_POST["Token"];
//$token = $_REQUEST['Token'];

if(isset($token)){
 

	$query = "INSERT INTO housRental_fcm_users(Token) Values ('$token') ON DUPLICATE KEY UPDATE Token = '$token'; ";
 
  mysql_query($query, $conn);
}
 


?>  