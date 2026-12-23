<!--이용약관 및 개인정보를 수집하는 사이트라면 개인정보취급방침에 -->
<div data-role="footer" data-position="fixed" data-tap-toggle="false" class="jqm-footer ui-footer ui-bar-inherit ui-footer-fixed slideup" role="contentinfo">
		<p><a target="_top" href="https://cronya.pe.kr/stock/privacy.php">이용약관</a> <span class="foot-sep">|</span> <a target="_top" href="https://cronya.pe.kr/stock/privacy.php">개인정보취급방침</a> <span class="foot-brand">&lt; magic Ten Ten &gt;</span></p>
	</div>
<style>
        @media only screen and (min-width: 310px) and (max-width:2800px) {
           #adBottom {
              left:0;
              position: fixed;
              text-align:center;
              bottom: 0px;
              width:100%;
              z-index:999;
           }
        }
</style>
        <div data-role="footer" id="adBottom" data-position="fixed" data-tap-toggle="false" class="jqm-footer">
<!-- 내 앱 3종 순환 띠배너: 4.5초마다 페이드 전환, 탭하면 Play 스토어를 새 창으로 연다 -->
<a id="adBottomLink" class="appb-link" href="https://play.google.com/store/apps/details?id=web.stock.com.stock&amp;hl=ko" target="_blank" rel="noopener noreferrer" data-ajax="false" aria-label="마법공식 - 저평가 우량주 매일 아침 무료 체크 (Google Play 스토어)">
  <span class="appb-badge is-magic" id="adBottomBadge">마법공식</span>
  <span class="appb-text" id="adBottomText">저평가 우량주 매일 아침 무료 체크</span>
  <span class="appb-arrow" aria-hidden="true">→</span>
</a>
<script>
(function () {
  var APPS = [
    { name: '마법공식', msg: '저평가 우량주 매일 아침 무료 체크', url: 'https://play.google.com/store/apps/details?id=web.stock.com.stock&hl=ko', tone: 'magic' },
    { name: '노인필수', msg: '부모님 폰, 앱 설치 없이 웹 원격지원', url: 'https://play.google.com/store/apps/details?id=kr.pe.cronya.silver&hl=ko', tone: 'silver' },
    { name: '노안방지', msg: '하루 3분 눈 피로 푸는 습관', url: 'https://play.google.com/store/apps/details?id=kr.pe.cronya.twa&hl=ko', tone: 'eye' }
  ];
  var link = document.getElementById('adBottomLink');
  var badge = document.getElementById('adBottomBadge');
  var text = document.getElementById('adBottomText');
  if (!link || !badge || !text) { return; }
  var idx = 0, FADE = 450, EVERY = 4500;
  function paint(i) {
    var a = APPS[i];
    link.setAttribute('href', a.url);
    link.setAttribute('aria-label', a.name + ' - ' + a.msg + ' (Google Play 스토어)');
    badge.textContent = a.name;
    badge.className = 'appb-badge is-' + a.tone;
    text.textContent = a.msg;
  }
  paint(0);
  if (window.setInterval) {
    window.setInterval(function () {
      link.classList.add('is-fading');
      window.setTimeout(function () {
        idx = (idx + 1) % APPS.length;
        paint(idx);
        link.classList.remove('is-fading');
      }, FADE);
    }, EVERY);
  }
})();
</script>
        </div>
 <!--광고를 보여줄 영역 -->
<!-- 광고 스크립트 설정 영역 --> 

 <!--  네이버 웹로그 -->
<script type="text/javascript" src="https://wcs.naver.net/wcslog.js"></script> <script type="text/javascript"> if(!wcs_add) var wcs_add = {}; wcs_add["wa"] = "3ceb9f489b2a84"; wcs_do(); </script>
      
<script> 
// left 메뉴 view 
/*
$( document ).on( "pagecreate", ".jqm-demos", function( event ) {
	var page = $( this );  
		page.find( ".jqm-navmenu-panel" ).panel( "open" );
	    setTimeout(function() {
	    	page.find( ".jqm-navmenu-panel" ).panel( "close" );
	    }, 2000);  //  2초 후 함수가 실행됨 
});
*/		
	</script> 
<!-- /footer --> 