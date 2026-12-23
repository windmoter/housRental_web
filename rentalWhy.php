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
        min-width: 600px;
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
    .font18 { font-size: 1.2rem !important; }
</style>
        <h3>임대사업자란?</h3>  
        <p class="align-left mg-t10 mg-b10" style="font-size:12px;color:#64748B;">기준: <b style="color:#1D4ED8;">2025.06.04</b> 렌트홈 ‘임대사업자란?’ 원문 반영</p>
     <div class="box-group mg-t38">
                    <div class="box">
                    <?php
	include($mainRoot  ."/housRental/include/ad_banner_320x50.php");  	
	?>   
                        <div class="inr">  
                                <ul class="list-normal type2 mg-t10 font14">
                                    <li>
                                        "임대사업자"란 공공주택사업자가 아닌 자로서 1호 이상의 민간임대주택을 취득하여 임대사업을 할 목적으로<br>
                                        「민간임대주택에 관한 특별법 제5조」에 따라 등록한 자이며,<br>
                                        민간임대주택이란 임대 목적으로 제공하는 주택으로서 임대사업자가 같은법 같은조에 따라&nbsp;등록한 주택을 말합니다.
                                    </li>
                                </ul>
                                 <p class="mg-t38 bold font18 color-blue"><i class="circle sky mg-r10"></i>민간임대주택의 종류</p> 
                                 <ul class="list-normal type2 mg-t10 font14">
                                    <li>
                                        	임대주택은 <em class="color-orange2 bold">취득유형에 따라</em> 민간건설임대주택, 민간매입임대주택으로 구분되며, 임대 의무기간에 따라 공공지원 · 장기일반 · 단기민간임대주택으로 구분됩니다.
                                    </li>
                                </ul>
                                </div>								
                                <p class="mg-t38 align-center bold">&lt;민간임대주택의 구분&gt;</p>
                                <div class="table-group page-table hover-clear mg-t10 mg-l15 mg-r15">
                                    <table>
                                        <caption>임대사업자 및 임대주택의 종류 안내 표 · 사업자, 임대주택의 종류로 구성</caption>
                                        <colgroup>
                                        	<col width="20%">
                                            <col width="40%">
                                            <col width="40%">
                                        </colgroup>
                                        <thead>
                                            <tr>
                                                <th style="border-right:1px solid #ccc">구분</th>
                                                <th style="border-right:1px solid #ccc">취득유형</th>
                                                <th>임대의무기간</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border-right:1px solid #e4e4e4">종류</td>
                                                 <td style="border-right:1px solid #e4e4e4">- 민간건설임대주택<br>- 민간매입임대주택 </td>
                                                  <td> - 공공지원민간임대주택(10년)<br>- 장기일반민간임대주택(10년)<br><strong style="color:#1D4ED8;">- 단기민간임대주택(6년)</strong></td>                                                                                                                                         
                                            </tr>                                            
                                        </tbody>
                                    </table>
                                 </div> 
                                 <p class="mg-t10 align-left" style="font-size:12px;line-height:1.65;color:#475569;">※ <b>단기민간임대주택(6년)</b>은 2025.06.04 시행된 유형으로, 임대의무기간이 6년입니다. (장기일반·공공지원민간임대주택은 10년)</p>

                                </div>
                            </div>
                            출처 : <a href="https://www.renthome.go.kr/webportal/cont/rntBizmnInfoView.open" target="_blank" rel="noopener">렌트홈 </a>
                            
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

