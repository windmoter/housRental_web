            <div data-role="panel" class="jqm-navmenu-panel" data-position="left" data-display="overlay" data-theme="a">
                        <ul class="jqm-list ui-alt-icon ui-nodisc-icon">
              <li data-filtertext="demos homepage" data-icon="home"><a href="/housRental/main.php"  data-ajax="false">Home</a></li> 
                         
              <li data-role="collapsible" data-enhanced="true" data-collapsed-icon="carat-d" data-expanded-icon="carat-u" data-iconpos="right" data-inset="false" class="ui-collapsible ui-collapsible-themed-content ui-collapsible-collapsed">
              
                  <h3 class="ui-collapsible-heading ui-collapsible-heading-collapsed">
                    <a href="/housRental/magicList.php" class="ui-collapsible-heading-toggle ui-btn ui-btn-icon-right ui-btn-inherit ui-icon-carat-d">
                           서울 (지역↓)<img src="/housRental/img/new.png" width="35"   height="25"></a><span class="ui-collapsible-heading-status"> click to expand contents</span>
                  </h3>       
       <div class="ui-collapsible-content ui-body-inherit ui-collapsible-content-collapsed" aria-hidden="true">
                      <ul>
                      <?// 서울
                       	$querySH0002 = "  SELECT  DTLS_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0002' AND use_yn='Y' order by  cd_val2 asc";
                      	$resSH0002 = mysql_query($querySH0002, $conn); 
                      	if(mysqli_num_rows($resSH0002)){ 
                      	  $rowNum =0;
                      		while ($rowSH0002 = mysqli_fetch_array($resSH0002, MYSQLI_BOTH)) {
                      		?>
                          <li data-filtertext="backbone requirejs navigation router">
                          <a href="<?echo  $rowSH0002[2]?>" data-ajax="false">
                          <table><TR><td  width="90%"><?echo  $rowSH0002[1]?>
                          <?
                          if($rowSH0002[0] ==25 || $rowSH0002[0] ==6){?>
                          <!--<img src="/housRental/img/new.png" width="35"   height="25">-->
                          <?}?>
                          </td> 
                          <td  width="10%"><span id="seoulEd_<?echo $rowSH0002[0]?>"><span></td></tr> </table>
                          </a></li>                            		
                      		<? 
                      		   $rowNum++;
                      		}
                      	}
                      ?>
 
                       
                      </ul>
                  </div>
              </li> 
              <li data-role="collapsible" data-enhanced="true" data-collapsed-icon="carat-d" data-expanded-icon="carat-u" data-iconpos="right" data-inset="false" class="ui-collapsible ui-collapsible-themed-content ui-collapsible-collapsed">
                  <h3 class="ui-collapsible-heading ui-collapsible-heading-collapsed">
                    <a href="/housRental/magicList.php" class="ui-collapsible-heading-toggle ui-btn ui-btn-icon-right ui-btn-inherit ui-icon-carat-d">
                           경기도 (지역↓)<img src="/housRental/img/new.png" width="35"   height="25"></a><span class="ui-collapsible-heading-status"> click to expand contents</span>
                  </h3>
                  <div class="ui-collapsible-content ui-body-inherit ui-collapsible-content-collapsed" aria-hidden="true">
                      <ul>
                      <?// 경기도
                       	$querySH0001 = "  SELECT  DTLS_CD, DTLS_COM_NM,cd_val1 FROM  sy_co_Detail   WHERE GRP_CD = 'SH0001' AND use_yn='Y' order by  cd_val2 asc";
                      	$resSH0001 = mysql_query($querySH0001, $conn); 
                      	if(mysqli_num_rows($resSH0001)){ 
                      	  $rowNum =0;
                      		while ($rowSH0001 = mysqli_fetch_array($resSH0001, MYSQLI_BOTH)) {
                      		?>
                          <li data-filtertext="backbone requirejs navigation router">
                          <a href="<?echo  $rowSH0001[2]?>" data-ajax="false">
                          <table><TR><td  width="90%"><?echo  $rowSH0001[1]?>
                          <?
                          if($rowSH0001[0] ==25 || $rowSH0001[0] ==6){?>
                          <img src="/housRental/img/new.png" width="35"   height="25">
                          <?}?>
                          </td> 
                          <td  width="10%"><span id="gyeonggi_<?echo $rowSH0001[0]?>"><span></td></tr> </table>
                          </a></li>                            		
                      		<? 
                      		   $rowNum++;
                      		}
                      	}
                      ?>
 
                       
                      </ul>
                  </div>
              </li> 
               <li data-filtertext="page transitions animated pages popup navigation flip slide fade pop"><a href="/housRental/schoolgyNamList.php" data-ajax="false">
              <table><TR><td  width="90%">경상남도</td> <td  width="10%"><span id="inGyNam"><span></td></tr> </table>  </a></li>               
              <li data-filtertext="page transitions animated pages popup navigation flip slide fade pop"><a href="/housRental/schoolInList.php" data-ajax="false">
              <table><TR><td  width="90%">인천</td> <td  width="10%"><span id="inEd"><span></td></tr> </table>  </a></li> 
                         <?php   	//다음 광고 
	include("/hosting/windmoter/html/stock/include/AD_250_250.php");?>   <li data-filtertext="page transitions animated pages popup navigation flip slide fade pop"><a href="/housRental/school_test.php?setype=1"   rel="external">push</a></li>
                      <!--<li data-filtertext="page transitions animated pages popup navigation flip slide fade pop"><a href="/stock/privacy.php" data-ajax="false">info</a></li>                    
                   <li data-filtertext="page transitions animated pages popup navigation flip slide fade pop"><a href="/housRental/school_test.php?type=13"   rel="external">push</a></li>  -->   
                        </ul> 
        </div><!-- /panel
        https://data.gg.go.kr/
https://www.data.go.kr/search/index.do
        서울시 리스트
        SELECT * FROM `school_gyeonggi_do` where `key` >70 and `city_key` =1
 update  `school_gyeonggi_do`  set  `key_date` = date_add(now(), interval -20 day)  WHERE   `key` = 104 and `city_key`=3
http://sen.go.kr/web/services/bbs/bbsList.action?bbsBean.bbsCd=118&bbsBean.bbsSeq=&searchBean.currentPage=1&ctgCd=&searchBean.startDt=&searchBean.endDt=&searchBean.searchKey=2&searchBean.searchVal=%B9%E6%B0%FA%C8%C4
상세
http://sen.go.kr/web/services/bbs/bbsView.action?bbsBean.bbsCd=118&bbsBean.bbsSeq=144662&searchBean.currentPage=1
광명시
http://www.goegm.kr/edugm/board/index.asp?code=sub020901&b_code=ken9&strSearch_div=subject&strSearch_text=%B9%E6%B0%FA%C8%C4&x=29&y=12
http://www.goegm.kr/edugm/board/index.asp?code=sub020901&b_code=ken9&mode=view&no=47838&page=1
         -->