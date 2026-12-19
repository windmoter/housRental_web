<?php
header('Content-Type: text/html;charset=utf-8'); //header() 
 
 
include("/hosting/windmoter/html/housRental/include/header.php"); 


 
?>   


<!-- content -->
<div role="main" class="ui-content jqm-content"> 
<style>
    /* Responsive Improvements */
    .ui-content.jqm-content {
        background-color: #f5f7fa;
        padding: 60px 10px 10px 10px !important;
    }
    .ui-content.jqm-content img {
        max-width: 100% !important;
        height: auto !important;
    }
    .table-group {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        min-width: 700px; /* Ensure table doesn't squash */
        border-collapse: collapse;
    }
    h3 {
        color: #2C75B5 !important;
        font-size: 1.5rem;
        margin: 20px 0 15px;
        font-weight: bold;
        border-bottom: 2px solid #2C75B5;
        padding-bottom: 8px;
    }
    .box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    /* Override external CSS constraints if any */
    .width-auto { width: auto !important; }
</style>
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/common.css"> 
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/reset.css"> 
        <h3    >의무사항 안내
       </h3>    
       

<div class="box">
             <?
	include($mainRoot  ."/stock/include/AD_320_100.php");  	
	?>     
                
                <!-- 임대차계약 후 주요 의무사항 -->
                <div class="table-group page-table hover-clear mg-t18">
                    <table>
                        <caption>임대차계약 후 주요 의무사항</caption>
                        <colgroup><col width="17%"><col width="*"><col width="22%"></colgroup>
                        <tbody>
                            <tr>
                                <th style="border-right:1px solid #d1d2d3;">단계별</th>
                                <th style="border-right:1px solid #d1d2d3;">주요 의무사항</th>
                                <th>과태료</th>
                            </tr>
                            <tr>
                                <td rowspan="4" class="bgBlueLight" style="border-right:1px solid #d1d2d3; border-bottom:1px solid #d1d2d3;">
                                    <img src="https://www.renthome.go.kr/resources/images/icon_table_content02.png" alt="임대차 계약 후">
                                    <p class="font16 bold mg-t10 line-height24 textBlue">임대차<br>계약 후</p>
                                </td>
                                <td class="bgBlueLight2 align-left pd20" style="border-right:1px solid #d1d2d3"> 
                                    <b class="color-black333">5. 임대료 증액 제한 의무</b>
                                    <p class="bullet blueDeep mg-t10 line-height20">임대료(임대보증금 및 월 임대료)를 증액하려는 경우 임대료의 5% 범위를 초과하여 임대료를 증액할 수 없습니다.</p>
                                    <p class="none bullet mg-t5 line-height20">- 또한, 임대차계약 또는 약정한 임대료 증액이 있은 후 1년 이내에는 임대료를<br><em style="margin-left:7px !important">증액할 수 없습니다.</em></p>
                                    <p class="bullet blueDeep mg-t5 line-height20">임차인은 증액 비율을 초과하여 증액된 임대료를 지급한 경우 초과 지급한 임대료의 반환을 청구할 수 있습니다.</p>
                                </td>
                                <td class="bgBlueLight2"><b class="color-black333">3,000만원 이하</b></td>
                            </tr>
                            <tr>
                                <td class="bgBlueLight2 align-left pd20" style="border-right:1px solid #d1d2d3; border-top:1px solid #d1d2d3;"> 
                                    <b class="color-black333">6. 임대의무기간 준수 의무</b>
                                    <p class="bullet blueDeep mg-t10 line-height20">임대의무기간(10년) 중에 등록임대주택을 임대하지 않거나 (본인 거주 포함) 무단으로 양도할 수 없습니다.</p>
                                </td>
                                <td class="bgBlueLight2"><b class="color-black333">임대주택당 3,000만원 이하</b></td>
                            </tr>
                            <tr>
                                <td class="bgBlueLight2 align-left pd20" style="border-right:1px solid #d1d2d3; border-top:1px solid #d1d2d3;"> 
                                    <b class="color-black333">7. 임대차계약 유지 의무</b>
                                    <p class="bullet blueDeep mg-t10 line-height20">임대사업자는 임차인에게 귀책사유가 없는 한 임대차계약을 해제ㆍ해지 및 재계약 거절을 할 수 없습니다.</p>
                                    <p class="none bullet mg-t5 line-height20">※ (거절사유) 월 임대료 3개월 연체, 부대시설 고의파손ㆍ멸실 등</p>
                                </td>
                                <td class="bgBlueLight2"><b class="color-black333">1,000만원 이하</b></td>
                            </tr>   
                    	</tbody>
                    </table>
                </div>
                <!-- // -->    
                                               <?
	include($mainRoot  ."/stock/include/AD_320_50.php");  	
	?>                 
                <!-- 기타 의무사항 -->
                <p class="mg-t38 bold font18 color-blue"><i class="circle sky mg-r10"></i>기타 의무사항</p>
                <div class="table-group page-table hover-clear mg-t18">
                    <table>
                        <caption>기타 의무사항</caption>
                        <colgroup><col width="17%"><col width="*"><col width="22%"></colgroup>
                        <tbody>
                            <tr>
                                <th style="border-right:1px solid #d1d2d3;">단계별</th>
                                <th style="border-right:1px solid #d1d2d3;">주요 의무사항</th>
                                <th>과태료</th>
                            </tr>
                            <tr>
                                <td rowspan="3" class="bgWhiteLight2" style="border-right:1px solid #d1d2d3; border-bottom:1px solid #d1d2d3;">
                                    <img src="https://www.renthome.go.kr/resources/images/icon_table_content03.png" alt="기타">
                                    <p class="font16 bold mg-t10 line-height24 color-black333">기타</p>
                                </td>
                                <td class="bgGrayLight align-left pd20" style="border-right:1px solid #d1d2d3; border-top:1px solid #d1d2d3;"> 
                                    <b class="color-black333">8. 임대사업 목적 유지 의무</b>
                                    <p class="bullet grayDeep mg-t10 line-height20">오피스텔을 등록한 경우 주거 용도로만 사용하여야 합니다.</p>
                                </td>
                                <td class="bgGrayLight"><b class="color-black333">1,000만원 이하</b></td>
                            </tr>
                            <tr>
                                <td class="bgGrayLight align-left pd20" style="border-right:1px solid #d1d2d3; border-top:1px solid #d1d2d3;"> 
                                    <b class="color-black333">9. 임대보증금 보증 의무</b>
                                    <p class="bullet grayDeep mg-t10 line-height20">임대사업자는 등록임대주택에 대해 임대의무기간 종료일까지 임대 보증금에 대한<br>보증 (원칙은 보증금 전액이나 일부 예외 존재)에 가입하여야 합니다.</p>
                                </td>
                                <td class="bgGrayLight"><b class="color-black333 line-height20">(벌칙사항)<br>2년 이하 징역이나<br>2천만원 이하 벌금</b></td>
                            </tr>
                            <tr>
                                <td class="bgGrayLight align-left pd20" style="border-right:1px solid #d1d2d3; border-top:1px solid #d1d2d3;"> 
                                    <b class="color-black333">10. 보고ㆍ검사 요청 시 협조 의무</b>
                                    <p class="bullet grayDeep mg-t10 line-height20">관리관청이 임대사업자에 필요한 자료 제출을 요청하거나 관련 검사를 실시할 경우 적극 <em style="margin-left:-0.5px !important">협조하여야 합니다.</em></p>
                                </td>
                                <td class="bgGrayLight"><b class="color-black333">500만원 이하</b></td>
                            </tr>                                                                                                 
                        </tbody>
                    </table>
                </div>
            </div><BR>
        출처 : <a href="https://www.renthome.go.kr/">렌트홈 </a><BR>
                            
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

                
</div> 
</body>
</html>

