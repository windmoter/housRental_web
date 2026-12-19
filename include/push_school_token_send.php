
<?php 
include("/hosting/windmoter/html/stock/include/common.php");
include($mainRoot  ."/stock/include/accsesDB.php");

 //https://cronya.pe.kr/housRental/include/push_school_token_send.php

	$query = "SELECT city_key ,max(school_nm), count(*) FROM school_gyeonggi_do WHERE key_date > 20190305 and board_type ='방과후강사' group by city_key";
	$res = mysql_query($query, $conn);
 
	if(mysqli_num_rows($res)){
    while ($row = mysqli_fetch_array($res, MYSQLI_BOTH)) { // push 발송
      if($row[0] == "2"){
        $cityNm = "시흥";
      }else       if($row[0] == "3"){
        $cityNm = "광명";
      }else{
        $cityNm = "부천";        
      }
  
      $push_query  = "SELECT a.Token , a.fcm_id , service_key  FROM  school_fcm_users a, school_fcm_yn  b WHERE a.fcm_id =  b.fcm_id   AND a.use_yn ='Y' AND b.send_yn='Y' AND  a.fcm_id =  '69'  ";
      $push_res  = mysql_query($push_query , $conn);
 
      if(mysqli_num_rows($push_res)){
        while ($push_row = mysqli_fetch_array($push_res, MYSQLI_BOTH)) {         
        	$registrationIds[] = $push_row[0] ;
        	  echo$push_row[0];
        }
//--------------------------------------push 전송------------------
   
$headers = array(
		'Content-Type:application/json',
		'Authorization:key=AAAAoX5W2wE:APA91bE2pjzct_T-WO-WtYeydocp58Ayym3hkHoVrF3XErToY-YjXonEm2Wirs2Gqu__-OObOA_gnkMasDzf8tPeFsRlofK2rgdJ1MNM8jK6QnGcE3xUSavS2s48Os0CmUnuxnE1b1sx'
);

$msg = array
(
		"body" =>  ' 경기도 '.$cityNm.'시  ['.$row[1] .' 외'.$row[2] .'건 ] 강사 구인 공고요청.',
		"title" => '방과후강사 공고' 
		//"sound" => "mySound"
);

$data = array
(

		"forwordUrl" => "https://cronya.pe.kr/housRental/schoolAdSend.php?url=https://cronya.pe.kr/housRental/schoolList.php?type=".$row[0]  
	//	,"M_view" => $M_view
);

$fields = array
(
		'registration_ids' => $registrationIds,
		'notification' => $msg,
		'data' => $data
);



$ch = curl_init();
curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
curl_setopt( $ch,CURLOPT_POST, true );
curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
$result = curl_exec($ch );
curl_close( $ch );


// 푸시 전송 결과 반환.
$obj = json_decode($response);

// 푸시 전송시 성공 수량 반환.
$cnt = $obj->{"success"};
 echo $resultMsg;
//--------------------------------------push 전송------------------ */      
      }
		}
	}

// 푸시 전송 결과 반환.
$obj = json_decode($response);

// 푸시 전송시 성공 수량 반환.
$cnt = $obj->{"success"};
echo $cnt;

/*
//push 발송 히스토리 테이블
$table = $tb['push'];
//결과값 json 으로 리턴
 
$ref = array('ok'=>"false", 'msg'=>"잘못된 방법입니다.", 'data'=>array());
 
//전체푸시모드
if($SqlType=='push_all'){
     
    $fcm_token = 'Authorization:key=AAAAoX5W2wE:APA91bE2pjzct_T-WO-WtYeydocp58Ayym3hkHoVrF3XErToY-YjXonEm2Wirs2Gqu__-OObOA_gnkMasDzf8tPeFsRlofK2rgdJ1MNM8jK6QnGcE3xUSavS2s48Os0CmUnuxnE1b1sx';//이 부분 수정필수 !!!
     
    if(!$fcm_token){
        $ref['msg'] = "어플리케이션 토큰이 등록되어있지 않습니다.";
    }else{
         
        //DB에 전체 메시지 보냈음을 기록
        $sql = "insert {$table} set admin_id='{$member['mb_id']}'
        ,msg='{$msg}'
        ,tit='{$tit}'
        ,ins_dt=now() ";   
        sql_query($sql);
         
        //아래에서 성공실패 갯수를 업데이트하기 위해서 pk값을 저장
        $pidx = ();sql_insert_id
         
        $suc_cnt = 0;//성공횟수
        $fail_cnt = 0;//실패횟수
         
        //FCM 수신하는 회원 목록 가져옴
        $data = user_fetch(" and fcm_yn='Y' and ifnull(fcm_token,'')<>'' and u_type='user' ", ' ins_dt desc ');   
        $total = count($data);//총합   
         
        //print_r2($total);   
        $total_page = ceil($total/1000);//총 페이지   
         
        //서버키 변경하시면 안되요
        $API_ACCESS_KEY =$fcm_token;
 
         
        //=========================손대지 마시오===============================================//
        $headers = array(
                'Authorization: key=' . $API_ACCESS_KEY,
                'Content-Type: application/json'
        );
         
        $i = 0;
        for($p=1; $p<=$total_page; $p++){
            $registrationIds = array();
             
            if($total-(1000 * $p) >= 1000){//다음페이지가 있는지(남은게 천개보다 큰지) 확인.           
                $max = 1000;
            }else{
                $max = $total;
            }
             
 
//받을사람 토큰값을 배열로 저장
 
            for($j=0; $j<$max; $j++){
                $registrationIds[] = $data[$i]['fcm_token'];           
                $i++;
            }
             
            //이게 진짜 내용입니다.
            $fields = array(
                    'registration_ids'  => $registrationIds,
                    //'notification'      => $msg,
                    'data'              => array('send_type'=>'admin_notice', 'body'=>$msg, 'title'=>$tit )
            );       

            $ch = curl_init();
            curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
            curl_setopt( $ch,CURLOPT_POST, true );
            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
            curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
            $result = curl_exec($ch );
            curl_close( $ch );
            //echo $result;
             
            $res = json_decode($result);       
            //var_dump($res);
             
            $suc_cnt+=(int)$res->success;
            $fail_cnt+=(int)$res->failure;       
             
            sleep(1);//천개 보내고 휴식
             
        }
         
        if($total_page){
             
            $sql = "update {$table} set suc_cnt='{$suc_cnt}', fail_cnt='{$fail_cnt}' where idx='{$pidx}' ";
            sql_query($sql);
             
            $ref['ok'] = 'true';
            $ref['msg'] = "성공했습니다.";
            $ref['data'] = array('suc'=>$suc_cnt, 'fail'=>$fail_cnt, 'tot'=>$i);
        }else{
            $ref['msg'] = "보낼수 있는 대상이 없습니다.";
        }
         
    }
 
}
 */
?>
 