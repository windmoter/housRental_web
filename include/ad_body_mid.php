<?php /* 본문 중간 반응형 애드센스 (auto)
   마법공식(stock/include/AD_320_50.php)과 같은 반응형(auto) 유닛.
   - jQuery Mobile 페이지는 초기화 전까지 display:none 이라 파싱 중 바로 push 하면
     "No slot size for availableWidth=0" 오류로 광고가 채워지지 않으므로
     페이지가 표시되어 폭이 확보된 뒤에 push 한다.
   - data-ad-status 가 unfill* 이면 래퍼(.ad-body-mid)를 통째로 접어 빈 공간을 남기지 않는다.
     (MutationObserver + 300ms 폴링) */
?>
<div class="ad-body-mid">
  <ins class="adsbygoogle"
       style="display:block"
       data-ad-client="ca-pub-2281115817010682"
       data-ad-slot="2118625088"
       data-ad-format="auto"
       data-full-width-responsive="true"></ins>
  <script>
  (function () {
    var s = document.currentScript;
    var wrap = s && s.parentNode;
    while (wrap && wrap.nodeType === 1 && !(wrap.classList && wrap.classList.contains('ad-body-mid'))) {
      wrap = wrap.parentNode;
    }
    if (!wrap || !wrap.classList || !wrap.classList.contains('ad-body-mid')) { return; }
    var ins = wrap.querySelector('ins.adsbygoogle');
    if (!ins) { return; }

    var obs = null;
    var timer = null;
    var done = false;

    function stop() {
      done = true;
      if (obs) { obs.disconnect(); obs = null; }
      if (timer) { clearInterval(timer); timer = null; }
    }
    function hide() {
      wrap.classList.add('is-hidden');
      wrap.style.display = 'none';
      stop();
    }
    function check() {
      if (done) { return; }
      var st = ins.getAttribute('data-ad-status');
      if (!st) { return; }
      if (st.indexOf('unfill') === 0) {
        hide();
      } else if (st === 'filled') {
        wrap.classList.add('is-filled');
        stop();
      }
    }

    if (window.MutationObserver) {
      obs = new MutationObserver(check);
      obs.observe(ins, { attributes: true, attributeFilter: ['data-ad-status'] });
    }
    var polls = 0;
    timer = setInterval(function () {
      if (done) { clearInterval(timer); return; }
      check();
      if (++polls > 100) { clearInterval(timer); } /* 약 30초 폴링 후 종료 */
    }, 300);

    var tries = 0;
    function adPush() {
      if (ins.getBoundingClientRect().width > 0) {
        (adsbygoogle = window.adsbygoogle || []).push({});
        check();
      } else if (tries++ < 100) {
        setTimeout(adPush, 100);
      }
    }
    if (document.readyState === 'complete') { adPush(); }
    else { window.addEventListener('load', adPush); }
  })();
  </script>
</div>
