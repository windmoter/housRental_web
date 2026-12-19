<?php 
include("/hosting/windmoter/html/housRental/include/common.php");
 $conn = mysqli_connect( $dbHost ,  $dbUser ,$dbPw ,  $dbUser);
 if (!$conn) {
    die('DB 연결실패: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8'); // charset UTF8

//list ($zero, $one, $two) = syCoDetail();
function syCoDetail($grpCd , $dtlsComNm , $dtlsCd)
{
	global $conn;
	$resultDtlsCd = "";
	$resultDtlsComNm = "";
	$resultCdVal = "";
	
	$dtlsCdSql = "";  
	$dtlsComNmSql = ""; 
	if($dtlsCd != ""){
		$dtlsCdSql = "AND DTLS_CD  = '".$dtlsCd."' ";
	}

	if($dtlsComNm != ""){
		$dtlsComNmSql = "AND DTLS_COM_NM = '".$dtlsComNm."'  ";
	}	
	$query = "  SELECT  DTLS_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = '".$grpCd."' ".$dtlsCdSql."   ".$dtlsComNmSql." AND use_yn='Y';";
	$res = mysqli_query($conn, $query); 
	if(mysqli_num_rows($res)){
		$row = mysqli_fetch_assoc($res);
		
		$resultDtlsCd = $row["DTLS_CD"];
		$resultDtlsComNm = $row["DTLS_COM_NM"];
		$resultCdVal = $row["cd_val1"];
	}
	return array ($resultDtlsCd , $resultDtlsComNm , $resultCdVal);
}

?>