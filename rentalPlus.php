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
        position: relative;
    }
    table {
        width: 100%;
        min-width: 800px; 
        border-collapse: collapse;
    }
    .scroll-hint {
        display: none;
        text-align: right;
        font-size: 12px;
        color: #888;
        margin-bottom: 5px;
        padding-right: 5px;
    }
    @media screen and (max-width: 768px) {
        .scroll-hint {
            display: block;
        }
    }
    h3 {
        color: #2C75B5 !important;
        font-size: 1.5rem;
        margin: 20px 0 15px;
        font-weight: bold;
        border-bottom: 2px solid #2C75B5;
        padding-bottom: 8px;
    }
    .tab-box, .box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    .font18 { font-size: 1.2rem !important; }
</style>
<link rel="stylesheet" type="text/css" href="https://www.renthome.go.kr/resources/css/common.css"> 
        <h3    >등록혜택 안내
       </h3>

   <!-- 2018년 기준 고지 + 현행 핵심 기준 요약 (2025~2026) -->
   <div class="rental-plus-old-notice" style="background:#FFF4E5;border:2px solid #F59E0B;border-radius:10px;padding:14px 16px;margin:15px 0 12px;line-height:1.6;color:#7C2D12;font-size:14px;">
       <p style="margin:0 0 8px;font-weight:bold;font-size:15px;">[참고: 2018년 과거 발표 기준 — 현행과 다름]</p>
       <p style="margin:0;">아래 <strong>지방세·임대소득세·양도소득세·종합부동산세·건강보험료·자금지원</strong> 표는 2018년 당시 렌트홈 자료를 기준으로 작성된 내용입니다. 2020년 7월 대책 이후 등록 유형과 세제 혜택이 여러 차례 바뀌었으므로, 지금 등록하거나 혜택을 받으려면 아래 <strong>현행 핵심 기준(2025~2026)</strong>과 공식 사이트에서 최신 내용을 확인하시기 바랍니다.</p>
   </div>

   <div class="rental-plus-current" style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:14px 16px;margin:15px 0 12px;line-height:1.65;color:#1E3A8A;font-size:14px;">
       <p style="margin:0 0 10px;font-weight:bold;font-size:16px;color:#1D4ED8;">현행 핵심 기준 (2025~2026, 렌트홈 2025.6 안내 참고)</p>
       <ul style="margin:0;padding-left:18px;">
           <li><strong>등록 유형·의무기간</strong> : 공공지원 10년 / 장기일반 10년 / 단기 6년. <strong>아파트(도시형 생활주택 제외)는 장기일반 매입임대와 단기임대 등록 대상에서 제외</strong>됩니다(현행 「민간임대주택에 관한 특별법」).</li>
           <li><strong>아파트·단기임대 연혁</strong> : 2017년 4년 단기임대 도입 → 2020년 7·10 대책으로 아파트 매입임대·4년 단기임대 폐지(장기일반 의무기간 8년→10년) → 2025.6.4부터 <strong>비아파트 6년 단기임대</strong> 재도입(매입형 수도권 공시가격 4억·비수도권 2억 이하 등 요건 충족 시 세제혜택). 2022년 말 아파트 매입임대 부활 방안이 발표되었으나 현행 법령에는 반영되지 않았습니다.</li>
           <li><strong>취득세·재산세 감면</strong> : 10년 민간등록임대는 2027.12.31까지 감면 혜택이 있습니다(렌트홈 2025.6 기준). 취득세는 신축·최초분양 공동주택·오피스텔 등 일정 요건에서 60㎡ 이하 100%(취득세 200만원 초과 시 85%), 60㎡ 초과(20호 이상) 50% 감면이며 기축 매입은 대상이 아닙니다. 재산세는 40㎡ 이하 100%(재산세 50만원 초과 시 85%), 40~60㎡ 75%, 60~85㎡ 50% 감면입니다.</li>
           <li><strong>임대소득세</strong> : 2019년 귀속 소득부터 2천만원 이하 비과세는 종료되고 분리과세가 시행되었습니다. 등록사업자는 요건 충족 시 2028.12.31까지 85㎡ 이하·기준시가 6억 이하 주택 1호 75%, 2호 이상 50% 세액감면을 받을 수 있고, 분리과세 필요경비율 60%·기본공제 400만원이 적용됩니다.</li>
           <li><strong>양도소득세·종합부동산세</strong> : 요건을 충족한 등록임대주택은 장기보유특별공제(8년 이상 50%, 10년 이상 70% 등), 다주택자 중과배제, 종부세 합산배제가 적용될 수 있습니다. 등록 시기·지역·가격·호수 기준에 따라 달라지므로 공식 안내를 확인하세요.</li>
           <li><strong>건강보험료 경감</strong> : 지자체·세무서 등록을 모두 2020.12.31 이전에 마친 사업자가 대상(4년 임대 40%, 장기 80% 경감)이며, 지금 새로 등록하는 사업자는 해당되지 않습니다.</li>
       </ul>
   </div>    
   <div class="tab-group type2 mg-t38"> 
 
                    <div class="tab-box on">
                        <p style="margin:0 0 10px;padding:8px 10px;background:#FFF4E5;border:1px solid #F59E0B;border-radius:6px;color:#7C2D12;font-size:13px;font-weight:bold;">[참고: 2018년 과거 발표 기준 — 현행과 다름]</p>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>지방세</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>2018년 당시 기준(과거)</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>지방세 현황표</caption>
                                <colgroup>
                                    <col width="16%">
                                    <col width="9%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col>
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th colspan="2" rowspan="2" style="border-right:1px solid #ccc">구분</th>
                                        <th colspan="3" style="border-right:1px solid #ccc">전용면적(㎡)</th>
                                        <th rowspan="2">비고</th>
                                    </tr>
                                    <tr>
                                        <th style="border-right:1px solid #ccc">40 이하</th>
                                        <th style="border-right:1px solid #ccc">40 ~ 60</th>
                                        <th style="border-right:1px solid #ccc">60 ~ 85</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">취득세<br>(지특법 제31조,<br>제177조의2)</td>
                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">단기·<br>공공지원·<br>장기일반</td>
                                        <td class="align-left border-t0" style="border-right:1px solid #e4e4e4" colspan="2">
                                            <span class="dis-bl align-center" style="margin-bottom:10px">200만원 이하: 면제 <br><br> 200만원 초과 : 85%감면</span>                                            
                                        </td>
                                        <td class="align-left border-t0" style="border-right:1px solid #e4e4e4">
                                            50% 감면<br>
                                            (8년이상 장기임대 목적으로 20호 이상 취득한 경우)
                                        </td>
                                        <td class="align-left border-t0">
                                            	① '21.12.31일까지 감면 적용
                                            <em class="dis-bl mg-t10 mg-l4">
                                                - 공동주택 신축/ 공동주택·주거용 오피스텔을 최초 분양 받은 경우에 한정<br>
                                                - 신축의 경우, 토지 취득일로부터 2년 이내 정당한 사유없이 착공하지 아니한 경우는 제외
                                            </em>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="3" style="border-right:1px solid #e4e4e4;border-bottom:1px solid #ccc">재산세<br>(지특법 제31조,<br>제31조의3,<br>제177조의2)</td>
                                        <td style="border-right:1px solid #e4e4e4">단기</td>
                                        <td colspan="2" style="border-right:1px solid #e4e4e4">50% 감면</td>                                        
                                        <td style="border-right:1px solid #e4e4e4">25% 감면</td>
                                        <td class="align-left" rowspan="3" style="border-bottom:1px solid #ccc">
                                            <em class="dis-bl">② '21.12.31일까지 감면 적용</em>
                                            <em class="dis-bl mg-t10">
                                            	- 공동주택 또는 오피스텔을 과세기준일 현재 2세대 이상 임대 목적으로 직접 사용하는 경우<br>
                                            	- 다가구주택은 모든 호수의 전용면적이 40㎡ 이하이면서 공공지원 또는 장기일반으로 등록한 경우
                                            </em>                                            
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2" style="border-right:1px solid #e4e4e4">공공지원·<br>장기일반</td>
                                        <td rowspan="2" style="border-right:1px solid #e4e4e4">50만원 이하 : 면제<br> 50만원 초과 : <br>85% 감면</td>
                                        <td rowspan="2" style="border-right:1px solid #e4e4e4">75% 감면</td>
                                        <td rowspan="2" style="border-right:1px solid #e4e4e4">50% 감면</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- <div class="mg-l15">
                            <p class="mg-t18 bold">【 달라지는 점 】</p>
                            <ul class="list-normal mg-t10">
                                <li>① 취득세/재산세 감면기간 연장 &rsquo;18.12.31 → &rsquo;21.12.31</li>
                                <li>② 재산세 감면 : 2호 이상 → 1호 이상(8년 이상 + 40&#13217; 이하 한정, &rsquo;19년~)</li>
                                <li>③ 재산세 감면 : 공동주택, 오피스텔 → 다가구 포함(8년 이상 + 40&#13217; 이하 한정, &rsquo;19년~)</li>
                            </ul>
                        </div> -->
                        
 
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>임대소득세</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>2018년 당시 기준(과거)</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>임대소득세 현황표</caption>
                                <colgroup>
                                	<col width="15%">
                                 	<col width="10%">
                                    <col width="10%">
                                    <col width="10%">
                                    <col width="10%">
                                    <col>
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th rowspan="2" colspan="2" style="border-right:1px solid #ccc">구분</th>
                                        <th colspan="3" style="border-right:1px solid #ccc">전용면적(㎡)</th>                                                                              
                                        <th rowspan="2">비고</th>
                                    </tr>
                                    <tr>
                                    <th colspan="3" style="border-right:1px solid #ccc">수도권 및 수도권 외 도시지역 : 85이하<br> 수도권 외 비도시지역 : 100이하</th>
                                    </tr>                                                                        
                                </thead>
                                <tbody>
                                    <tr>
                                    	<td rowspan="2" class="border-t0" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #ccc">임대 소득세<br>(조특법 제96조,<br>소득세법 제12조,<br>주택법 제2조)</td>
                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">단기</td>
                                        <td colspan="3" class="border-t0" style="border-right:1px solid #e4e4e4">30% 감면</td>
                                        <td rowspan="2" class="border-t0 align-left" style="border-bottom:1px solid #ccc">
                                            <em class="dis-bl">① ’18년까지 2천만원 이하 임대소득 비과세</em>
                                            <em class="dis-bl mg-t10">② 임대개시일 당시 기준시가 합계액(주택 및 부수토지) 6억원 이하의 주택을 1호 이상 임대하는 경우에 한정</em>                                            
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:1px solid #e4e4e4">공공지원·<br>장기일반</td>
                                        <td colspan="3" style="border-right:1px solid #e4e4e4">75% 감면</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mg-l15">
                            <p class="mg-t18 bold">【 달라지는 점 】</p>
                            <ul class="list-normal mg-t10">
                                <li>① 2천만원 이하 비과세를 ’18년에 예정대로 종료하고 분리과세 시행(’19년~)</li>
                                <li>② 감면대상 : 3호 이상 → 1호 이상 임대(’18.1월~)</li>
                                <li>③ 필요경비율 : 60% →등록시 60%, 미등록시 50%(’19년~)</li>
                            </ul>
                        </div>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>양도소득세</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>2018년 당시 기준(과거)</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group gray mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>양도소득세 현황표</caption>
                                <colgroup>
                                    <col style="width:20%">
                                    <col>
                                </colgroup>
                                <tbody>
                                <tr>
                                    <th>양도소득세<br>(소득세법 제95조,<br>조특법 제97조의3)</th>
                                    <td>
                                        <em>① 양도소득세 장기보유특별공제율 적용(소득공제율)</em>
                                        <div class="table-group page-table mg-t10">
                                            <table>
                                                <caption>소득공제율 현황표</caption>
                                                <colgroup>
                                                    <col>
                                                    <col width="10%">
                                                    <col width="10%">
                                                    <col width="10%">
                                                    <col width="10%">
                                                    <col width="10%">
                                                    <col width="10%">
                                                    <col width="11%">
                                                    <col width="14%">
                                                </colgroup>
                                                <thead>
                                                    <tr>
                                                        <th style="border-right:1px solid #ccc">구분</th>
                                                        <th style="border-right:1px solid #ccc">3~4년</th>
                                                        <th style="border-right:1px solid #ccc">4~5년</th>
                                                        <th style="border-right:1px solid #ccc">5~6년</th>
                                                        <th style="border-right:1px solid #ccc">6~7년</th>
                                                        <th style="border-right:1px solid #ccc">7~8년</th>
                                                        <th style="border-right:1px solid #ccc">8~9년</th>
                                                        <th style="border-right:1px solid #ccc">9~10년</th>
                                                        <th>10년~</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="border-t0 border-l0" style="border-right:1px solid #e4e4e4">미등록</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">6%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">8%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">10%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">12%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">14%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">16%</td>
                                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">18%</td>
                                                        <td class="border-t0">20~30%</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="border-l0" style="border-right:1px solid #e4e4e4">단기</td>
                                                        <td style="border-right:1px solid #e4e4e4">6%</td>
                                                        <td style="border-right:1px solid #e4e4e4">8%</td>
                                                        <td style="border-right:1px solid #e4e4e4">10%</td>
                                                        <td style="border-right:1px solid #e4e4e4">14%</td>
                                                        <td style="border-right:1px solid #e4e4e4">18%</td>
                                                        <td style="border-right:1px solid #e4e4e4">22%</td>
                                                        <td style="border-right:1px solid #e4e4e4">26%</td>
                                                        <td>30~40%</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bold border-l0" style="border-right:1px solid #e4e4e4">공공지원<br>장기일반</td>
                                                        <td style="border-right:1px solid #e4e4e4">6%</td>
                                                        <td style="border-right:1px solid #e4e4e4">8%</td>
                                                        <td style="border-right:1px solid #e4e4e4">10%</td>
                                                        <td style="border-right:1px solid #e4e4e4">14%</td>
                                                        <td style="border-right:1px solid #e4e4e4">18%</td>
                                                        <td class="bold" style="border-right:1px solid #e4e4e4">50%</td>
                                                        <td class="bold" style="border-right:1px solid #e4e4e4">50%</td>
                                                        <td>70%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="guide-text">
                                            <span>※ 해당기간동안 계속하여 임대주택으로 등록하고, 임대한 경우에 한정<br>※ 조특법 제97조의3은 주택법 제2조 제6호에 따른 국민주택규모 이하의 주택만 적용</span>
                                        </div>
                                        <div>
                                        <em class="dis-bl mg-t10">② 다주택자 중과배제/장특공제 적용대상(8년이상 임대시)</em>
                                        </div>                                        
                                    </td>                                  
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mg-l15">
                        	<br>
                        	<span class="mg-t18 bold" style="color:#2F75B5">
                        		※ ('18.10.23개정)
                        	</span>
                        	<span class="mg-t18" style="color:#2F75B5">
                        		 1주택 이상자가 조정대상지역에 새로 취득한 주택은 임대등록시에도 양도세 중과
                        	</span>
                        	<br>
                        	<span class="mg-t18" style="color:#2F75B5;margin-left:100px;">
                        		 단, '18.9.13.이전에 주택을 취득하거나 매매계약을 체결+계약금 지급한 경우에는 종전 규정 적용
                        	</span>
                        	<br>
                        	<br>
                        	<span class="mg-t18 bold" style="color:#2F75B5">
                        		※ ('18.10.23개정)
                        	</span>
                        	<span class="mg-t18" style="color:#2F75B5">
                        		 등록임대주택 양도세 감면 요건으로 주택가액 기준 신설(임대개시일 당시 수도권 6억, 비수도권 3억 이하)
                        	</span>
                        	<br>
                        	<span class="mg-t18" style="color:#2F75B5;margin-left:100px;">
                        		단, '18.9.13.이전에 주택을 취득하거나 매매계약을 체결+계약금 지급한 경우에는 종전 규정 적용
                        	</span>
                            <!-- <p class="mg-t18 bold">【 달라지는 점 】</p>
                            <ul class="list-normal mg-t10">
                                <li>① 장기보유특별공제 확대 : 8～9년 50% 10년이상 70% → 8년 이상 70%(&rsquo;19년~)</li>                                                             
                            </ul> -->
                        </div>
                        
       <?php
	//include($mainRoot  ."/stock/include/AD_320_50_list20.php");  	
	?>                           
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>종합부동산세</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>2018년 당시 기준(과거)</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group gray mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>양도소득세 현황표</caption>
                                <colgroup>
                                	<col style="width:15%">
                                    <col style="width:15%">
                                    <col style="width:15%">
                                    <col>
                                </colgroup>
                                <tbody>
                                <tr>
                                	<th rowspan="2">종합부동산세<br>(종부세법<br> 제8조)</th>
                                    <td class="align-center">민간건설임대</td>
                                    <td rowspan="2" class="align-center">합산배제</td>
                                    <td>① 전용면적 149㎡이하 &amp; 6억 이하 + 2호 이상 + 8년 이상 임대시 적용</td>
                                </tr>
                                <tr>
                                    <td class="align-center">민간매입임대</td>
                                    <td>① 수도권 6억/비수도권 3억 이하+1호 이상 + 8년 이상 임대시 적용</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>                
						<br>
						<div class="mg-l15">
	                       	<span class="mg-t18 bold" style="color:#2F75B5">
	                       		※ ('18.10.23개정)
	                       	</span>
	                       	<span class="mg-t18" style="color:#2F75B5">
	                       		 1주택 이상자가 조정대상지역에 새로 취득한 주택은 임대등록시에도 종부세 합산 과세
	                       	</span>
	                       	<br>
	                       	<span class="mg-t18" style="color:#2F75B5;margin-left:100px;">
	                       		단, '18.9.13.이전에 주택을 취득하거나 매매계약을 체결+계약금 지급한 경우에는 종전 규정 적용
	                       	</span>
                       	</div>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>건강보험료</p>
                        <div class="mg-l15">
                            <p class="mg-t18 bold">2020년말까지 등록한 연 2천만원 이하 분리과세 대상 사업자는 임대의무기간 동안 건보료 인상분 대폭 감면(8년 임대시 80%, 4년 40%)</p>
                            <ul class="list-normal mg-t10">
                                <li>① 연 2천만원 초과 임대수입에 대해서는 현재도 소득세와 건보료 부과 중</li>
                            </ul>
                        </div>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                            <caption>건보료 인상분 추정 현황표</caption>
                            <colgroup>
                                <col style="width:20%">
                                <col style="width:30%">
                                <col style="width:30%">
                                <col>
                            </colgroup>
                            <tbody>
                              <tr>
                                <th rowspan="2" style="border-right:1px solid #ccc">현재 가입유형</th>
                                <th rowspan="2" style="border-right:1px solid #ccc">미등록시 평균인상액</th>
                                <th colspan="2">등록시 평균 인상액</th>
                              </tr>
                              <tr>
                                <th style="border-right:1px solid #ccc">8년 임대</th>
                                <th>4년 임대</th>
                              </tr>
                              <tr>
                                <th style="border-right:1px solid #ccc">피부양자</th>
                                <td style="border-right:1px solid #ccc">154만원 / 년</td>
                                <td style="border-right:1px solid #ccc">31만원 / 년</td>
                                <td>92만원 / 년</td>
                              </tr>
                              <tr>
                                <th style="border-right:1px solid #ccc">지역가입자</th>
                                <td style="border-right:1px solid #ccc">16만원 / 년</td>
                                <td style="border-right:1px solid #ccc">3만원 / 년</td>
                                <td>9만원 / 년</td>
                              </tr>
                              <tr>
                                <th style="border-right:1px solid #ccc">직장가입자</th>
                                <td style="border-right:1px solid #ccc">10만원 / 년</td>
                                <td style="border-right:1px solid #ccc">2만원 / 년</td>
                                <td>6만원 / 년</td>
                              </tr>
                            </tbody>
                            </table>

                        </div>
                        <div class="guide-text mg-t10 mg-l15">
                            <span>※</span>
                            <span>임대소득세 부과로 피부양자가 지역가입자로 전환된 경우의 건보료 부담액(다만, 등록시에는 임대수입이 연 1,000만원 이하인 경우 피부양자 자격유지)</span>
                        </div>
                        <div class="guide-text mg-t10 mg-l15">
                        <p class="mg-t18 bold font14 color-black"><i class="circle sky mg-r10"></i>본 내용은 참고 사항이며, 자세한 사항은 지자체 세무부서나 관할 세무서로 문의 하시기 바랍니다.</p>
                    	</div>
                    </div>
                    
                    <div class="tab-box">
                        <p style="margin:0 0 10px;padding:8px 10px;background:#FFF4E5;border:1px solid #F59E0B;border-radius:6px;color:#7C2D12;font-size:13px;font-weight:bold;">[참고: 2018년 과거 발표 기준 — 현행과 다름]</p>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>주택임대사업자 자금지원</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>임대사업자로 등록하고자 하는 자는 주택도시기금에서 주택의 건설·매입자금을 지원받을 수 있습니다.</p>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>임대사업자 대상 건설·매입 자금 지원</p>
                        <p class="mg-t18 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>대출대상</p>
                        <div>
                            <ul class="list-normal mg-t10 mg-l15">
                                <li>
                                    <div class="guide-text">
                                        <span style="width:145px">- <em class="font14 bold color-orange">민간임대주택건설자금</em> :</span>
                                        <span>민간임대주택에 관한 특별법에서 정한 기업형 또는 일반형 임대사업자로서 임대를 목적으로 주택건설사업계획 승인 또는 건축허가를 받아 주택을 건설하는 주택건설사업 등록업자 등</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="guide-text">
                                        <span style="width:145px">- <em class="font14 bold color-orange">민간임대주택매입자금</em> :</span>
                                        <span>민간임대주택에 관한 특별법에서 정한 기업형 또는 일반형 임대사업자로서 임대를 목적으로 주택을 매입하는 자</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <p class="mg-t38 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>민간임대주택 매입자금 지원 안내</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>민간임대주택 매입자금 지원안내표</caption>
                                <colgroup>
                                    <col width="12%">
                                    <col width="14%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col>
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th colspan="2" style="border-right:1px solid #ccc">구분</th>
                                        <th style="border-right:1px solid #ccc">공공지원형</th>
                                        <th style="border-right:1px solid #ccc">장기임대(준공공)</th>
                                        <th style="border-right:1px solid #ccc">단기임대,<br>준주택(오피스텔)</th>
                                        <th>단독주택(다가구)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대상자</th>
                                        <td colspan="4" class="border-t0 bold align-left" style="border-bottom:1px solid #e4e4e4">민간임대주택에 관한 특별법에서 정한 기업형임대사업자 또는 일반형임대사업자로서 사업자등록증을
소지하고 일정기간 이상 임대를 목적으로 주택을 매입하는 고객</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대상주택</th>
                                        <td colspan="4" class="border-t0 bold" style="border-bottom:1px solid #e4e4e4">공동주택(아파트,연립,다세대), 단독주택(다가구), 준주택(오피스텔)</td>
                                    </tr>
                                    <tr>
                                        <th rowspan="4" class="bold" style="border-right:1px solid #cccccc">(전용면적별)<br>호당대출한도<br>및 금리</th>
                                        <th class="bold" style="border-right:1px solid #cccccc">45㎡이하</th>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 2.0%)</td>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 2.2%)</td>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 3.2%)</td>
                                        <td rowspan="3">호당 500백만원<br>(가구당 60백만원)이내<br>단, 가구당 전용면적<br>85㎡이하만 가능<br>(연 3.0%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">45㎡ 초과<br>60㎡ 이하</th>
                                        <td style="border-right:1px solid #e4e4e4">80백만원 이내<br>(연 2.3%)</td>
                                        <td style="border-right:1px solid #e4e4e4">80백만원 이내<br>(연 2.5%)</td>
                                        <td style="border-right:1px solid #e4e4e4">70백만원 이내<br>(연 3.5%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">60㎡ 초과<br>85㎡ 이하</th>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">100백만원 이내<br>(연 2.8%)</td>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">100백만원 이내<br>(연 3.0%)</td>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">90백만원 이내<br>(연 4.0%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">기타</th>
                                        <td colspan="4" class="border-t0 bold align-left" style="border-bottom:1px solid #e4e4e4">※ 상기금리는 국토교통부 고시금리(변동금리)로 기금운용계획에 따라 변동될 수 있음</td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대출기간 및 상환방법</th>
                                        <td colspan="4" class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>공공지원임대주택 및 장기임대주택 : 8년 만기일시상환</li>
                                                    <li>단기임대주택 : 4년 만기일시 상환</li>
                                                </ul>
                                            </div>
                                        </td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">기한연장</th>
                                        <td colspan="4" class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">임대사업 유지시 연장시마다 일정금액 상환 후 1년단위로 연장. 단 최초 1회차 연장시는 상환의무 없음<br>
                                            <div>
                                                <ul class="list-txt">
                                                    <li>다가구와 오피스텔을 제외한 공공지원형임대주택, 장기임대주택은 당초 대출원금의 5% 이상 상환</li>
                                                    <li>단기임대주택, 다가구, 오피스텔은 당초 대출원금의 10% 이상 상환</li>
                                                </ul>
                                            </div>
                                        </td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">조기 상환시</th>
                                        <td colspan="4" class="border-t0 align-left">위약금 부과, 단, 임대사업 계속 등의 사유가 있는 경우 위약금 없음</td>
                                      </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mg-l15">
                            <p class="mg-t18 bold">조기상환에 따른 위약금</p>
                            <ul class="list-normal mg-t10">
                                <li>지원받은 매입자금대출을 대출약정기간 이내에 조기상환하는 경우 상사법정이율을 위약금리로 적용합니다. </li>
                                <li>※ 상사법정이율 : 상법 제54조 연 6% (2018. 1. 22 기준)</li>
                            </ul>
                        </div>


                        <p class="mg-t38 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>민간임대주택 건설자금 지원 안내</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>민간임대주택 건설자금 지원안내표</caption>
                                <colgroup>
                                    <col width="12%">
                                    <col width="12%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col width="15%">
                                    <col>
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th colspan="2" rowspan="2" style="border-right:1px solid #ccc">구분</th>
                                        <th rowspan="2" style="border-right:1px solid #ccc">공공지원형</th>
                                        <th colspan="2" style="border-right:1px solid #ccc">장기임대(준공공)</th>
                                        <th rowspan="2" style="border-right:1px solid #ccc">단기임대,<br>준주택(오피스텔)</th>
                                        <th rowspan="2">단독주택(다가구)</th>
                                    </tr>
                                    <tr>
                                        <th style="border-right:1px solid #ccc">29세대 이하</th>
                                        <th style="border-right:1px solid #ccc">30세대 이상</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대상자</th>
                                        <td colspan="5" class="border-t0 bold align-left" style="border-bottom:1px solid #e4e4e4">민간임대주택에 관한 특별법에서 정한 기업형임대사업자 또는 일반형임대사업자로서 사업자등록증을
소지하고 일정기간 이상 임대를 목적으로 주택을 건설하는 고객</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대상주택</th>
                                        <td colspan="5" class="border-t0 bold" style="border-bottom:1px solid #e4e4e4">공동주택(아파트,연립,다세대), 단독주택(다가구), 준주택(오피스텔)</td>
                                    </tr>
                                    <tr>
                                        <th rowspan="4" class="bold" style="border-right:1px solid #cccccc">(전용면적별)<br>호당대출한도<br>및 금리</th>
                                        <th class="bold" style="border-right:1px solid #cccccc">45㎡이하</th>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 2.0%)</td>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 2.7%)</td>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 2.2%)</td>
                                        <td style="border-right:1px solid #e4e4e4">50백만원 이내<br>(연 3.2%)</td>
                                        <td rowspan="3">호당 500백만원<br>(가구당 60백만원)이내<br>단, 가구당 전용면적<br>85㎡이하만 가능<br>(연 3.0%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">45㎡ 초과<br>60㎡ 이하</th>
                                        <td style="border-right:1px solid #e4e4e4">80백만원 이내<br>(연 2.3%)</td>
                                        <td style="border-right:1px solid #e4e4e4">70백만원 이내<br>(연 3.0%)</td>
                                        <td style="border-right:1px solid #e4e4e4">80백만원 이내<br>(연 2.5%)</td>
                                        <td style="border-right:1px solid #e4e4e4">70백만원 이내<br>(연 3.5%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">60㎡ 초과<br>85㎡ 이하</th>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">100백만원 이내<br>(연 2.8%)</td>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">90백만원 이내<br>(연 3.5%)</td>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">100백만원 이내<br>(연 3.0%)</td>
                                        <td style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">90백만원 이내<br>(연 4.0%)</td>
                                      </tr>

                                      <tr>
                                        <th class="bold" style="border-right:1px solid #cccccc">기타</th>
                                        <td colspan="5" class="border-t0 bold align-left" style="border-bottom:1px solid #e4e4e4">※ 상기금리는 국토교통부 고시금리(변동금리)로 기금운용계획에 따라 변동될 수 있음</td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">대출기간 및 상환방법</th>
                                        <td colspan="5" class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>공공지원임대주택 및 장기임대주택 : 12년 만기일시상환</li>
                                                    <li>단기임대주택 : 6년 만기일시 상환</li>
                                                </ul>
                                            </div>
                                        </td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">기한연장</th>
                                        <td colspan="5" class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">임대사업 유지시 연장시마다 일정금액 상환 후 1년단위로 연장. 단 최초 1회차 연장시는 상환의무 없음<br>
                                            <div>
                                                <ul class="list-txt">
                                                    <li>다가구와 오피스텔을 제외한 공공지원형임대주택, 장기임대주택은 당초 대출원금의 5% 이상 상환</li>
                                                    <li>단기임대주택, 다가구, 오피스텔은 당초 대출원금의 10% 이상 상환</li>
                                                </ul>
                                            </div>
                                        </td>
                                      </tr>

                                      <tr>
                                        <th colspan="2" class="bold" style="border-right:1px solid #cccccc">조기 상환시</th>
                                        <td colspan="5" class="border-t0 align-left">위약금 부과, 단, 임대사업 계속 등의 사유가 있는 경우 위약금 없음</td>
                                      </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mg-l15">
                            <p class="mg-t18 bold">조기상환에 따른 위약금</p>
                            <ul class="list-normal mg-t10">
                                <li>대출약정기간 이내에 대출금을 조기상환하는 경우에는 위약금리를 적용하여 상환금액에 대한 위약금을 부담합니다. </li>
                                <li>- 건물준공전 조기 상환시 위약금</li>
                                <li class="bold mg-l10">당초 대출일로부터 주택도시기금 공공분양주택자금의 대출이율을 적용하여 상환합니다.(45㎡ 이하 주택은 60㎡ 이하 공공분양주택의 금리 적용)</li>
                                <li>- 건물준공후 조기 상환시 위약금</li>
                                <li class="bold mg-l10">건물 준공 후 건설자금 대출, 매입자금대출을 대출약정기간 이내에 조기상환하는 경우 상사법정이율을 위약금리로 적용합니다.</li>
                                <li>※상사법정이율 : 상법 제54조 연 6% (2018. 1. 22 기준)</li>
                            </ul>
                        </div>
                        <p class="mg-t38 mg-l15 bold font14 color-gray666"><i class="circle small gray mg-r10"></i>집주인 임대주택사업 자금 지원 안내</p>
                        <ul class="list-normal mg-t10">
                            <li>(집주인 임대주택 사업이란) 기존주택을 건설·개량·매입·임대등록하여 공공지원주택으로 공급시 기금으로 저리융자하고 안정된 임대 수익을 보장하는 사업 </li>
                         </ul>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>집주인 임대주택사업 자금 지원 안내 표</caption>
                                <colgroup>
                                    <col width="11%">
                                    <col>
                                    <col width="17%">
                                    <col width="25%">
                                    <col width="21%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th style="border-right:1px solid #ccc">구분</th>
                                        <th style="border-right:1px solid #ccc">사업방식</th>
                                        <th style="border-right:1px solid #ccc">사업대상</th>
                                        <th style="border-right:1px solid #ccc">지원한도</th>
                                        <th>대출조건</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th class="bold" style="border-right:1px solid #ccc">건설개량형</th>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>(자율건축방식) 집주인이 자유롭게 설계·시공업체를   선정,시공관리 등을 전담하고, 준공 후 LH에 임대관리 위탁 </li>
                                                    <li>(표준건축방식) 집주인이 표준건축방식 플랫폼을 통해 제시된 표준모델을 선택하고, 선택된 모델에    따라 설계·시공 진행 후 LH에 임대관리 위탁</li>
                                                    <li>(경수선방식) 집주인이 사업대상주택을 경수선 (경보수＋중보수)하여 LH에 임대관리 위탁</li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>(자율·표준건축방식) 준공 후 10년이   경과한 주택, 건축이 가능한 대지</li>
													<li>(경수선방식) 준공 후 20년 이내의 대상주택</li> 
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
												아래 한도중 적은 금액<br>
												①가구·세대당 수도권 1억원/<br>
												 광역시 8천만원/기타 6천만원<br>
												② 총 공사비(이주비 포함)<br>
												③ 순담보가격의 지역별 담보비율<br>
												(70~80%)을 적용한 금액
                                        </td>
                                         <td class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
													<li>(이율) 연 1.5%(변동금리)</li>
													<li>(기간) 1년 거치후 임대기간 (8~20년) 분할 상환</li>
													<li>(상환방법) 원리금균등분할상환 또는   혼합상환*<br>
													 *원금의 65%는 원리금균등상환, 35%는 만기일시상환 </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bold" style="border-right:1px solid #ccc">매입형</th>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
											집주인이 주택을 매입하여 LH에 8년 이상 임대운영 위탁시, 매입자금 지원 및 확정 임대수익 지급
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
											준공 후 20년 이내의<br>대상주택
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
												아래 한도중 적은 금액<br>
												①가구·세대당 수도권 1억원/<br>
												광역시 8천만원/기타 6천만원<br>
												② 주택가격(감정평가액)의 50%<br>
												③ 순담보가격의 지역별 담보비율<br>
												(70~80%)을 적용한 금액 
                                        </td>
                                        <td class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
													<li>(이율) 연 1.5%(변동금리)</li>
													<li>(기간) 8년,12년(임대위탁기간과 동일)</li>
													<li>(상환방법) 만기일시상환 또는 원리금균등분할상환(비거치)</li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bold" style="border-right:1px solid #ccc">융자형</th>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
												집주인에게 저리의 기금융자를 지원하여 이자부담을 줄여주는 대상 해당주택을 무주택청년(신혼부부포함) ,고령자에 8년 이상 저렴하게 임대<br>
												* 임대관리는 임대인 자율
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
											준공 후 20년 이내의 <br>대상주택
                                        </td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4; border-bottom:1px solid #e4e4e4">
											가구·세대당 수도권  1억원/<br>
											광역시 8천만원/기타 6천만원<br>
											 * LTV 70%, 소액임차보증금 공제(단,주거용 오피스텔은 LTV 50%)
                                        </td>
                                        <td class="border-t0 align-left" style="border-bottom:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
													<li>(이율) 연 1.5%(변동금리)</li>
													<li>(기간) 8년,12년</li>
													<li>(상환방법) 만기일시상환 또는 원리금균등분할상환(비거치)</li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                        <div class="guide-text mg-t10 mg-l15">
                            <span>*</span>
                            <span>(대상주택) 전용면적 85㎡이하의 공동주택, 다가구주택, 준주택(주거용오피스텔). 단,건설개량형 중 자율건축방식,표준건축방식은 50㎡이하</span>
                        </div>
                        <div class="guide-text mg-t10">
                            <span class="color-orange">※</span>
                            <span class="color-orange"><em class="bold">민간임대주택매입자금</em>의 호당대출한도는 호당대출한도와 순담보가격의 70% 중 작은 금액. 선순위임대차 존재할 경우 선순위임차금액과 본건 대출금액의 합계액이 주택가격의 70%이내</span>
                        </div>
                        <div class="guide-text">
                            <span class="color-orange">※</span>
                            <span class="color-orange">임대주택 자금지원 안내는 우리은행(1599-0800)을 통해 받을 수 있음</span>
                        </div>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>업무취급은행</p>
                        <div class="bankBox">
                            <ul>
                               <li><a href="https://www.wooribank.com/" target="_blank" class="dis-ib valign-middle"><img src="https://www.renthome.go.kr/resources/images/jb_07.gif" alt="우리은행"></a>
                                   <span class="dis-ib valign-middle">1599-0800</span>
                               </li>
                            </ul>
                        </div>
                        <p class="mg-t18 bold font18 color-blue"><i class="circle sky mg-r10"></i>제출서류</p>
                        <div class="scroll-hint mg-l15 mg-r15">좌우로 스크롤 하시면 전체 내용을 볼 수 있습니다 ↔</div>
                        <div class="table-group page-table mg-t18 mg-l15 mg-r15">
                            <table>
                                <caption>제출서류 표</caption>
                                <colgroup>
                                    <col>
                                    <col width="40%">
                                    <col width="40%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th style="border-right:1px solid #ccc">구분</th>
                                        <th style="border-right:1px solid #ccc">민간임대주택건설자금</th>
                                        <th>민간임대주택매입자금</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border-t0" style="border-right:1px solid #e4e4e4">기본서류</td>
                                        <td class="border-t0 align-left" style="border-right:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>사업계획승인 신청서 또는 건축허가 신고서</li>
                                                    <li>사업계획승인서 또는 건축허가서(지자체 허가 완료된 경우)</li>
                                                    <li>건축물 설계도면 및 관련서류(건축물 개요표 등)</li>
                                                    <li>토지 등기사항 전부증명서(구.등기부등본)</li>
                                                    <li>임대사업자 등록증(지자체 등록 완료된 경우)</li>
                                                    <li>사업자등록증명원(세무서발행)</li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="border-t0 align-left">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>분양계약서 또는 매매계약서</li>
                                                    <li>대상목적물 등기사항 전부증명서(토지.건물)</li>
                                                    <li>사업자등록증명원(세무서발행)</li>
                                                    <li>임대사업자 등록증(지자체 등록 완료된 경우)</li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right:1px solid #e4e4e4">추가서류</td>
                                        <td class="align-left" style="border-right:1px solid #e4e4e4">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>임대사업계획서</li>
                                                    <li>주택건설업 등록증 사본</li>
                                                    <li>착공신고서 및 착공신고필증</li>
                                                    <li>신용조사 서류</li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="align-left" style="border-bottom:1px solid #ccc">
                                            <div>
                                                <ul class="list-txt">
                                                    <li>표준임대차계약서</li>
                                                    <li>등기권리증</li>
                                                    <li>인감증명서 및 인감도장</li>
                                                </ul> 
                                            </div>   
                                        </td>
                                    </tr>
                                </tbody>
                            </table>    
                        </div>
                        <p class="mg-t18 bold font14 color-black"><i class="circle sky mg-r10"></i>본 내용은 참고 사항이며, 자세한 사항은 주택도시기금 운용기관, 또는 업무 취급은행으로 문의하시기 바랍니다.</p>
                    </div>
                </div>

			
        <div class="rental-plus-official" style="background:#F0FDF4;border:1px solid #86EFAC;border-radius:10px;padding:14px 16px;margin:16px 0 12px;font-size:14px;line-height:1.7;color:#166534;">
            <p style="margin:0 0 6px;font-weight:bold;">공식 확인 링크</p>
            <ul style="margin:0;padding-left:18px;">
                <li>국세청 홈택스 : <a href="https://www.hometax.go.kr" target="_blank" rel="noopener">https://www.hometax.go.kr</a> (주택임대소득 신고·세금)</li>
                <li>국세청 주택임대소득 신고안내 : <a href="https://www.nts.go.kr/nts/cm/cntnts/cntntsView.do?cntntsId=7678&amp;mi=2250" target="_blank" rel="noopener">바로가기</a></li>
                <li>렌트홈 : <a href="https://www.renthome.go.kr" target="_blank" rel="noopener">https://www.renthome.go.kr</a> — 등록혜택 안내 <a href="https://www.renthome.go.kr/webportal/cont/rgstBenefitGdncView.open" target="_blank" rel="noopener">바로가기</a>, 임대사업자란 <a href="https://www.renthome.go.kr/webportal/cont/rntBizmnInfoView.open" target="_blank" rel="noopener">바로가기</a></li>
            </ul>
            <p style="margin:8px 0 0;">세부 요건·감면율은 등록 유형·시점·지역·주택가격에 따라 다르므로 관할 지자체 세무부서와 국세청(세무서)에 확인하시기 바랍니다.</p>
        </div>

        출처 : <a href="https://www.renthome.go.kr/">렌트홈 </a> (2018년 당시 자료)
                            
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

