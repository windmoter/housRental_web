       <h3    ><?php echo $_KEY_NM?>  채용공고
       <?php 	if(strlen($_TOKEN)  > 0){ // 앱 인경우만?> 
       <a href="#popupCloseRight" data-rel="popup"    style="  margin: .0em 0;	   padding: .0em 0em; " class="ui-btn ui-corner-all ui-shadow ui-btn-inline">
       <span onclick="setPushUser('Y')"  style="display: "  id="noPush" style="vertical-align: middle;"> 알리미 등록click <img src="/housRental/img/noPush.png" style="vertical-align: middle;" width="40"  height="30"     > </span>
       <span onclick="setPushUser('N')"  id="push"   style="display: none"> <img src="/housRental/img/push.PNG"  width="40"  height="35" > </span></a>
        <?php 	} //https://ssl.pstatic.net/static/m/cafe/mobile/sp_side_x2_180807.png?>  
       </h3> 
				 <!--  안내표시 -->
				<div data-role="popup" id="popupCloseRight"  class="ui-content"  >
				<a href="#" data-rel="back" class="ui-btn ui-corner-all ui-shadow ui-btn-a ui-icon-delete ui-btn-icon-notext ui-btn-right">Close</a>
				<p id="pushText"></P>
				</div> 