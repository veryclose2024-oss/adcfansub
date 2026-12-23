<?php

/**
 * Şekerim - ekran 1 (2026-12-23)
 * Menü, harita, maskot evi, sıralama, yardım ve görünüm.
 * Oyun kodu parçası; gelistirme/sekerim/build.py üretir, elle değiştirme. Gerekir: Şekerim çekirdeği.
 */
add_filter( 'adc_sk_js', function( $p ) {
    $p[40] = <<<'ADCJS'
(function(){var s=document.createElement('style');s.textContent=".adc-sk{position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;background:#2b1246;font:14px/1.45 Segoe UI,Roboto,Helvetica,sans-serif;color:#3a1c57;overscroll-behavior:contain;-webkit-tap-highlight-color:transparent;user-select:none;-webkit-user-select:none}\n.adc-sk *{box-sizing:border-box}\n.adc-sk .pencere{position:relative;width:100%;max-width:480px;height:100%;max-height:860px;display:flex;flex-direction:column;overflow:hidden;background:radial-gradient(circle at 12% 22%,rgba(255,255,255,.75) 0 14px,rgba(255,255,255,0) 46px),radial-gradient(circle at 88% 36%,rgba(255,255,255,.6) 0 8px,rgba(255,255,255,0) 34px),radial-gradient(ellipse 75% 26% at 0% 100%,#7fe0a8 0 98%,rgba(0,0,0,0) 100%),radial-gradient(ellipse 80% 32% at 100% 100%,#58cf9a 0 98%,rgba(0,0,0,0) 100%),linear-gradient(180deg,#8fe3ff 0%,#c9f0ff 34%,#f6d9ff 70%,#ffc6e4 100%)}\n.adc-sk .ust{display:flex;align-items:center;gap:6px;padding:8px 10px;padding-top:calc(8px + env(safe-area-inset-top));background:rgba(255,255,255,.75);border-bottom:2px solid #0000ee}\n.adc-sk .ust b{flex:1;font-size:17px;color:#c2187a;letter-spacing:.3px}\n.adc-sk .ic{flex:1;overflow-y:auto;overflow-x:hidden;padding:10px 12px calc(14px + env(safe-area-inset-bottom));-webkit-overflow-scrolling:touch}\n.adc-sk button{font:inherit;cursor:pointer;color:inherit;touch-action:manipulation;text-transform:none;letter-spacing:0;margin:0;line-height:1.3;min-height:0;box-shadow:none;text-shadow:none}\n.adc-sk .d{border:2px solid #0000ee;background:#fff;box-shadow:3px 3px 0 #0000ee;border-radius:12px;padding:9px 12px;font-weight:700;color:#0000ee}\n.adc-sk .d:hover,.adc-sk .d:focus-visible{background:#f3efff;color:#0000ee}\n.adc-sk .d:active{transform:translate(2px,2px);box-shadow:1px 1px 0 #0000ee}\n.adc-sk .d.ana{background:linear-gradient(180deg,#ff79b8,#f0378a);color:#fff;font-size:17px;padding:13px}\n.adc-sk .d.kucuk{padding:4px 9px;border-radius:9px;box-shadow:2px 2px 0 #0000ee;font-size:12.5px}\n.adc-sk .d[disabled]{opacity:.45;cursor:default}\n.adc-sk .izgara{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}\n.adc-sk .tek{width:100%;margin-top:6px}\n.adc-sk .sahne{display:flex;flex-direction:column;align-items:center;margin:2px 0 8px}\n.adc-sk .sahne canvas{width:132px;height:132px;cursor:pointer}\n.adc-sk .balon{position:relative;background:#fff;border:2px solid #0000ee;border-radius:14px;padding:7px 12px;max-width:300px;text-align:center;font-weight:600}\n.adc-sk .balon:after{content:\"\";position:absolute;left:50%;bottom:-7px;width:10px;height:10px;margin-left:-5px;background:#fff;border-right:2px solid #0000ee;border-bottom:2px solid #0000ee;transform:rotate(45deg)}\n.adc-sk .kart{background:#fff;border:2px solid #0000ee;border-radius:12px;padding:9px 11px;margin-top:8px}\n.adc-sk .soluk{color:#7a5c96;font-size:12px}\n.adc-sk .orta{text-align:center}\n.adc-sk .sekme{display:flex;gap:5px;flex-wrap:wrap;margin-bottom:8px}\n.adc-sk .sekme button{flex:1 1 auto}\n.adc-sk .sekme .sec{background:#0000ee;color:#fff}\n.adc-sk .yol{display:grid;grid-template-columns:repeat(4,1fr);gap:12px 8px}\n.adc-sk .bl{aspect-ratio:1;border-radius:50%;border:3px solid #fff;background:linear-gradient(180deg,#ff9ccb,#f0378a);color:#fff !important;font-weight:800;font-size:18px;box-shadow:0 4px 0 #a81b63;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:0;line-height:1.1}\n.adc-sk .bl small{font-size:11px;color:#ffe45c;letter-spacing:1px}\n.adc-sk .bl.kilit{background:#cfc4de;box-shadow:0 4px 0 #a595bd}\n.adc-sk .bl.siradaki{background:linear-gradient(180deg,#8ee8ff,#2f8fff);box-shadow:0 4px 0 #1c5fb0;outline:3px solid #ffcc00}\n.adc-sk .bl:nth-child(8n+5),.adc-sk .bl:nth-child(8n+8){transform:translateY(5px)}\n.adc-sk .satirlar{display:flex;align-items:center;gap:8px;padding:4px 0;border-bottom:1px dashed #d9c8ee}\n.adc-sk .satirlar img{width:28px;height:28px;border-radius:50%}\n.adc-sk .satirlar span{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}\n.adc-sk .satirlar.ben{background:#fff3c4}\n.adc-sk .secim{display:flex;flex-wrap:wrap;gap:6px;justify-content:center}\n.adc-sk .secim .sec{background:#0000ee;color:#fff}\n.adc-sk .hud{display:flex;gap:6px;align-items:stretch;padding:7px 8px 0}\n.adc-sk .hud>div{background:linear-gradient(180deg,#fff,#ffe9f6);box-shadow:0 3px 0 rgba(0,0,200,.3),inset 0 2px 0 #fff;border:2px solid #0000ee;border-radius:11px;padding:3px 8px;text-align:center;line-height:1.2}\n.adc-sk .hud .h b{display:block;font-size:22px;color:#c2187a}\n.adc-sk .hud .hedef{flex:1;display:flex;gap:9px;align-items:center;justify-content:center;flex-wrap:wrap;font-weight:700}\n.adc-sk .hedef i{font-style:normal;display:flex;align-items:center;gap:3px}\n.adc-sk .hedef canvas{width:24px;height:24px}\n.adc-sk .hud .p{min-width:78px}\n.adc-sk .hud .p b{display:block;font-size:16px}\n.adc-sk .bar{position:relative;height:9px;margin:7px 10px 2px;background:#fff;border:1px solid #0000ee;border-radius:6px}\n.adc-sk .bar i{position:absolute;left:0;top:0;bottom:0;width:100%;border-radius:6px;background:linear-gradient(90deg,#ff79b8,#ffcc00);transform-origin:left;transform:scaleX(0);transition:transform .4s}\n.adc-sk .bar s{position:absolute;top:-6px;text-decoration:none;font-size:13px;margin-left:-6px;color:#c9b8dd;line-height:18px}\n.adc-sk .bar s.dolu{color:#ffb300}\n.adc-sk .alan{flex:1;display:flex;align-items:center;justify-content:center;position:relative;min-height:0}\n.adc-sk .alan canvas{touch-action:none;display:block}\n.adc-sk .yigin{position:relative}\n.adc-sk .yigin .zemin{position:absolute;left:0;top:0}\n.adc-sk .yigin canvas+canvas{position:relative}\n.adc-sk .alt{display:flex;align-items:center;gap:8px;padding:4px 10px calc(8px + env(safe-area-inset-bottom))}\n.adc-sk .alt canvas{width:54px;height:54px}\n.adc-sk .alt .soz{flex:1;font-size:12.5px;font-weight:600;line-height:1.25}\n.adc-sk .alt .d.sec{background:#ffcc00;color:#000}\n.adc-sk .perde{position:absolute;inset:0;background:rgba(43,18,70,.55);display:flex;align-items:center;justify-content:center;padding:18px;z-index:3}\n.adc-sk .perde .kutu{width:100%;max-width:340px;max-height:100%;overflow-y:auto;background:#fff;border:3px solid #0000ee;border-radius:18px;box-shadow:5px 5px 0 #0000ee;padding:16px;text-align:center}\n.adc-sk .perde h3{margin:0 0 6px;padding:0;font:800 22px/1.2 Segoe UI,Roboto,sans-serif;color:#c2187a;letter-spacing:0;text-transform:none}\n.adc-sk .yildizlar{font-size:40px;color:#e3d8f0;letter-spacing:4px}\n.adc-sk .yildizlar b{color:#ffb300;display:inline-block;animation:adc-sk-yildiz .5s both}\n.adc-sk .yildizlar b:nth-child(2){animation-delay:.25s}\n.adc-sk .yildizlar b:nth-child(3){animation-delay:.5s}\n@keyframes adc-sk-yildiz{0%{transform:scale(0) rotate(-90deg)}70%{transform:scale(1.35)}100%{transform:scale(1)}}\n@media (max-height:640px){.adc-sk .sahne canvas{width:96px;height:96px}.adc-sk .alt canvas{width:40px;height:40px}}\n@media (prefers-reduced-motion:reduce){.adc-sk *{animation:none !important;transition:none !important}}";document.head.appendChild(s);})();
/* Şekerim: menü, bölüm haritası, Şekerim'in evi, sıralama, yardım. */
(function(){
  var SK = window.SK, V = window.adcSK;
  var AD = ['Şekerim','Lokum','Karamel','Fıstık','Pamuk','Bonbon'];
  var RENKAD = ['Pembe','Nane','Limon','Lila','Gök'], RENKY = [0,20,50,80,130];
  var AKSAD = ['Sade','Fiyonk','Kasket','Gözlük','Parti şapkası','Kanat','Taç','Hale'], AKSY = [0,8,25,50,90,140,200,260];
  var DUNYA = ['Şeker Bahçesi','Jöle Gölü','Bisküvi Fırını','Buz Dağı','Gece Lunaparkı'];
  SK.DUNYA = DUNYA;
  var kok = null, pencere = null, veri = null, eskiTasma = '', oturum = Date.now(), molaDendi = 0;

  function el(tag, sinif, html){ var e = document.createElement(tag); if (sinif) e.className = sinif; if (html != null) e.innerHTML = html; return e; }
  function kacis(s){ return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  function dugme(yazi, sinif, f){ var b = el('button', 'd' + (sinif ? ' ' + sinif : ''), yazi); b.type = 'button'; b.addEventListener('click', function(){ SK.ses('dokun'); f(b); }); return b; }
  SK.el = el; SK.dugme = dugme; SK.kacis = kacis;

  SK.ajax = function(eylem, ek, bitti){
    var f = new FormData(), k;
    f.append('action', eylem);
    if (veri && veri.nonce) f.append('n', veri.nonce);
    for (k in ek) f.append(k, ek[k]);
    var kes = window.AbortController ? new AbortController() : null, z = setTimeout(function(){ if (kes) kes.abort(); }, 12000);
    fetch(V.ajax, {method: 'POST', body: f, credentials: 'same-origin', signal: kes ? kes.signal : undefined})
      .then(function(r){ return r.json(); })
      .then(function(j){ clearTimeout(z); bitti(j && j.success ? j.data : null, j && j.data); })
      .catch(function(){ clearTimeout(z); bitti(null); });
  };

  /* ---------- kayıt ---------- */
  function misafirKayit(){
    var k = null;
    try { k = JSON.parse(localStorage.getItem('adc_sk_misafir')); } catch (e) {}
    if (!k || !k.y) k = {y: [], s: [], maskot: 0, renk: 0, aks: 0, cekic: 3, kar: 2, top: 0};
    return k;
  }
  SK.kayit = function(){ return veri.kayit; };
  SK.veriAl = function(){ return veri; };
  SK.misafirYaz = function(){ if (!veri.uid) try { localStorage.setItem('adc_sk_misafir', JSON.stringify(veri.kayit)); } catch (e) {} };
  SK.yildizToplam = function(){ return (veri.kayit.y || []).reduce(function(a, b){ return a + (b || 0); }, 0); };
  SK.siradaki = function(){ var y = veri.kayit.y || [], i = 0; while (y[i] > 0) i++; return Math.min(i, SK.veri.b.length - 1); };
  SK.maskotCiz = function(cv, hal){ var k = veri.kayit; SK.maskot(cv, k.renk, k.aks, hal || 0, veri.koz.tac); };
  SK.maskotAd = function(){ return AD[veri.kayit.maskot] || AD[0]; };

  /* ---------- pencere ---------- */
  SK.ac = function(){
    if (kok && kok.style.display !== 'none') return;
    if (!kok) {
      kok = el('div', 'adc-sk'); kok.setAttribute('role', 'dialog'); kok.setAttribute('aria-label', 'Şekerim');
      pencere = el('div', 'pencere'); kok.appendChild(pencere); document.body.appendChild(kok);
      document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && kok.style.display !== 'none') SK.kapat(); });
      document.addEventListener('visibilitychange', function(){ if (kok.style.display !== 'none') { SK.muzik(!document.hidden); if (document.hidden) SK.sesKapat(); } });
    }
    eskiTasma = document.documentElement.style.overflow;
    kok.style.display = 'flex';
    document.documentElement.style.overflow = 'hidden';
    oturum = Date.now();
    pencere.innerHTML = '<div class="ic orta" style="padding-top:40vh">Şekerler diziliyor…</div>';
    SK.ajax('adc_sk_ac', {}, function(d){
      if (!d) { pencere.innerHTML = ''; var k = el('div', 'ic orta', '<p style="margin-top:35vh">Bağlanamadım. İnternetini kontrol edip tekrar dener misin?</p>'); k.appendChild(dugme('Kapat', '', SK.kapat)); pencere.appendChild(k); return; }
      veri = d;
      if (!veri.uid) veri.kayit = misafirKayit();
      SK.menu();
    });
  };
  SK.kapat = function(){
    if (!kok) return;
    if (SK.oyunKapat) SK.oyunKapat();
    SK.sesKapat();
    SK.sayfaNo++;
    kok.style.display = 'none';
    document.documentElement.style.overflow = eskiTasma;
    if (location.hash === '#sekerim') history.replaceState(null, '', location.pathname + location.search);
  };
  SK.sayfaNo = 0;
  SK.sayfa = function(baslik, geri){
    SK.sayfaNo++;
    if (SK.oyunKapat) SK.oyunKapat();
    pencere.innerHTML = '';
    var u = el('div', 'ust');
    if (geri) u.appendChild(dugme('‹', 'kucuk', geri));
    u.appendChild(el('b', '', baslik));
    var a = SK.sesAyar();
    u.appendChild(dugme(a.m ? '🎵' : '🔇', 'kucuk', function(b){ var x = SK.sesAyar('m'); b.innerHTML = x.m ? '🎵' : '🔇'; SK.muzik(x.m); }));
    u.appendChild(dugme(a.e ? '🔊' : '🔈', 'kucuk', function(b){ b.innerHTML = SK.sesAyar('e').e ? '🔊' : '🔈'; }));
    u.appendChild(dugme('✕', 'kucuk', SK.kapat));
    u.children[u.children.length-1].setAttribute('aria-label', 'Kapat');
    pencere.appendChild(u);
    return pencere;
  };
  function govde(){ var i = el('div', 'ic'); pencere.appendChild(i); return i; }

  function selam(){
    var h = new Date().getHours(), ad = veri.ad ? ', ' + kacis(veri.ad) : '';
    if (Date.now() - oturum > 1800000 && !molaDendi) { molaDendi = 1; return 'Güzel oynadık! Bir su içip gözlerini dinlendirmek ister misin? 💧'; }
    var l = [h < 6 ? 'Gece şekeri mi? Sessizce oynayalım' + ad + '.' : h < 12 ? 'Günaydın' + ad + '! Tatlı bir başlangıç yapalım.' : h < 18 ? 'Hoş geldin' + ad + '! Tahta seni bekliyor.' : 'İyi akşamlar' + ad + '. Biraz gevşeyelim mi?',
      'Seni görmek güzel' + ad + ' ♥', 'Acele yok. Bir tur, sonra bakarız.'];
    return l[Math.random() < .6 ? 0 : 1 + (Math.random() < .5 ? 0 : 1)];
  }
  function sahne(i, soz){
    var s = el('div', 'sahne'), b = el('div', 'balon', soz), c = el('canvas'), z = null;
    c.width = c.height = 264; c.setAttribute('aria-label', SK.maskotAd() + ', sevmek için dokun');
    s.appendChild(b); s.appendChild(c); i.appendChild(s);
    SK.maskotCiz(c, 0);
    c.addEventListener('click', function(){
      SK.ses('sev'); SK.maskotCiz(c, 1);
      var l = ['Hihi, gıdıklandım!', 'Ben de seni ♥', 'Bugün çok tatlısın.', 'Bir patlatma daha?', 'Yanındayım.', 'Pofuduk mod açık.'];
      b.textContent = l[(Math.random()*l.length)|0];
      clearTimeout(z); z = setTimeout(function(){ SK.maskotCiz(c, 0); }, 900);
    });
  }

  SK.menu = function(){
    SK.sayfa('🍬 Şekerim'); SK.muzik(true);
    var i = govde(), n = SK.siradaki(), bitti = (veri.kayit.y || [])[n] > 0;
    sahne(i, selam());
    i.appendChild(dugme(bitti ? '▶ Haritaya git' : '▶ Bölüm ' + (n+1) + ' · ' + DUNYA[(n/20)|0], 'ana tek', function(){ bitti ? SK.harita() : SK.oyna('bolum', n); }));
    var g = el('div', 'izgara'); i.appendChild(g);
    g.appendChild(dugme('🗺 Harita<br><span class="soluk">★ ' + SK.yildizToplam() + ' / 300</span>', '', function(){ SK.harita(); }));
    var kalan = veri.uid ? veri.gunluk.kalan : 3;
    g.appendChild(dugme('📅 Günün Şekeri<br><span class="soluk">' + (veri.uid ? (kalan ? kalan + ' hakkın var' : 'yarın yine') : 'üyelere sıralamalı') + '</span>', '', function(){ SK.gunlukSayfa(); }));
    g.appendChild(dugme('🌙 Huzur Modu<br><span class="soluk">hamle sınırı yok</span>', '', function(){ SK.oyna('huzur', 0); }));
    g.appendChild(dugme('🏠 ' + kacis(SK.maskotAd()) + '<br><span class="soluk">isim, renk, süs</span>', '', function(){ SK.ev(); }));
    g.appendChild(dugme('🏆 En iyiler', '', function(){ SK.siralama('genel'); }));
    g.appendChild(dugme('❓ Nasıl oynanır', '', SK.yardim));
    if (!veri.uid) i.appendChild(el('div', 'kart orta soluk', 'Misafir oynuyorsun: ilerlemen sadece bu cihazda kalır. <a href="' + kacis(V.giris) + '">Giriş yap</a>, sıralamaya gir.'));
  };

  SK.harita = function(d){
    var n = SK.siradaki();
    if (d == null) d = (n/20)|0;
    SK.sayfa('🗺 ' + DUNYA[d], SK.menu);
    var i = govde(), s = el('div', 'sekme'); i.appendChild(s);
    DUNYA.forEach(function(ad, k){ s.appendChild(dugme(String(k+1), 'kucuk' + (k === d ? ' sec' : ''), function(){ SK.harita(k); })); });
    var y = el('div', 'yol'); i.appendChild(y);
    for (var k = d*20; k < d*20+20; k++) (function(k){
      var yd = (veri.kayit.y || [])[k] || 0, acik = k === 0 || (veri.kayit.y || [])[k-1] > 0;
      var b = el('button', 'bl' + (!acik ? ' kilit' : k === n && !yd ? ' siradaki' : ''), acik ? (k+1) + '<small>' + '★★★'.slice(0, yd) + '</small>' : '🔒');
      b.type = 'button'; b.disabled = !acik; b.setAttribute('aria-label', 'Bölüm ' + (k+1));
      if (acik) b.addEventListener('click', function(){ SK.ses('dokun'); SK.oyna('bolum', k); });
      y.appendChild(b);
    })(k);
    i.appendChild(el('p', 'soluk orta', 'Her 5. bölüm ilk geçişte 1 çekiç, her 10. bölüm 1 karıştırıcı verir.' + (veri.coin ? ' 20, 40, 60, 80 ve 100. bölümlerde ADCoin var.' : '')));
  };

  SK.gunlukSayfa = function(){
    SK.sayfa('📅 Günün Şekeri', SK.menu);
    var i = govde();
    i.appendChild(el('div', 'kart orta', '<b>Herkese aynı tahta, 25 hamle.</b><br>Günde 3 deneme hakkın var, en iyisi sayılır.' + (veri.xp ? '<br>3.000 puanı geçersen günde bir kez ⭐ ' + veri.xp + ' XP.' : '')));
    if (!veri.uid) i.appendChild(el('div', 'kart orta', 'Günün Şekeri sıralaması üyelere açık. <a href="' + kacis(V.giris) + '">Giriş yap</a>.'));
    else {
      var b = dugme(veri.gunluk.kalan ? 'Oyna (' + veri.gunluk.kalan + ' hak)' : 'Bugünlük bitti, yarın yine', 'ana tek', function(){ SK.oyna('gunluk', 0); });
      b.disabled = !veri.gunluk.kalan; i.appendChild(b);
      if (veri.gunluk.benim) i.appendChild(el('p', 'orta', 'Bugünkü en iyin: <b>' + veri.gunluk.benim.toLocaleString('tr') + '</b>'));
    }
    liste(i, veri.tablo.gun, 'Bugün henüz kimse oynamadı. İlk sen ol!');
  };
  function liste(i, l, bos){
    var k = el('div', 'kart'); i.appendChild(k);
    if (!l.length) { k.appendChild(el('div', 'orta soluk', bos)); return; }
    l.forEach(function(s, n){
      k.appendChild(el('div', 'satirlar' + (s.ben ? ' ben' : ''), '<b>' + (['🥇','🥈','🥉'][n] || (n+1) + '.') + '</b><img alt="" loading="lazy" src="' + kacis(s.resim) + '"><span>' + kacis(s.ad) + '</span><b>' + s.p.toLocaleString('tr') + '</b>'));
    });
  }
  SK.siralama = function(hangi){
    SK.sayfa('🏆 En iyiler', SK.menu);
    var i = govde(), s = el('div', 'sekme'); i.appendChild(s);
    s.appendChild(dugme('Tüm zamanlar', 'kucuk' + (hangi === 'genel' ? ' sec' : ''), function(){ SK.siralama('genel'); }));
    s.appendChild(dugme('Bugün', 'kucuk' + (hangi === 'gun' ? ' sec' : ''), function(){ SK.siralama('gun'); }));
    liste(i, veri.tablo[hangi], 'Henüz kimse yok.');
    i.appendChild(el('p', 'soluk orta', hangi === 'genel' ? 'Puan = her bölümdeki en iyi skorların toplamı. İlk 3 özel rozet alır.' : 'Günün Şekeri puanları. Her gece sıfırlanır.'));
  };

  SK.ev = function(){
    SK.sayfa('🏠 ' + kacis(SK.maskotAd()), SK.menu);
    var i = govde(), k = veri.kayit, t = SK.yildizToplam();
    sahne(i, 'Burası benim evim. Beğendin mi?');
    function sec(baslik, adlar, gerek, anahtar){
      var kt = el('div', 'kart orta', '<b>' + baslik + '</b>'), s = el('div', 'secim'); kt.appendChild(s); i.appendChild(kt);
      adlar.forEach(function(ad, n){
        var acik = !gerek || t >= gerek[n];
        var b = dugme(acik ? ad : '🔒 ★' + gerek[n], 'kucuk' + (k[anahtar] === n ? ' sec' : ''), function(){
          k[anahtar] = n; SK.misafirYaz();
          if (veri.uid) SK.ajax('adc_sk_maskot', {maskot: k.maskot, renk: k.renk, aks: k.aks}, function(){});
          SK.ev();
        });
        b.disabled = !acik; if (!acik) b.title = ad; s.appendChild(b);
      });
    }
    sec('Adı', AD, null, 'maskot');
    sec('Rengi', RENKAD, RENKY, 'renk');
    sec('Süsü', AKSAD, AKSY, 'aks');
    i.appendChild(el('div', 'kart orta', '🫙 <b>Şeker kavanozun:</b> ' + (k.top || 0).toLocaleString('tr') + ' şeker patlattın.<br><span class="soluk">Yeni süsler yıldız topladıkça açılır. Şu an ★ ' + t + '.</span>'));
  };

  SK.yardim = function(){
    SK.sayfa('❓ Nasıl oynanır', SK.menu);
    var i = govde();
    i.appendChild(el('div', 'kart', 'Yan yana iki şekerin yerini değiştir (kaydır ya da sırayla dokun). Aynı şekerden <b>3 tanesi</b> yan yana gelince patlar.'));
    var k = el('div', 'kart'); i.appendChild(k);
    [[0,1,'<b>4’lü</b> → Çizgili şeker: bir sırayı ya da sütunu süpürür.'],[4,3,'<b>L veya T</b> → Paketli şeker: çevresini patlatır.'],[0,4,'<b>5’li</b> → Gökkuşağı: değiştirdiğin rengin hepsini toplar.']].forEach(function(s){
      var r = el('div', 'satirlar'), c = el('canvas'); c.width = c.height = 72; c.style.width = c.style.height = '36px';
      c.getContext('2d').drawImage(SK.seker(s[0], s[1], 72), 0, 0);
      r.appendChild(c); r.appendChild(el('div', '', s[2])); k.appendChild(r);
    });
    k.appendChild(el('div', '', 'İki özel şekeri birbiriyle değiştir, büyük patlamayı izle ✨'));
    i.appendChild(el('div', 'kart', '<b>Hedefler:</b> pembe jöleyi şekerleri üstünde patlatarak temizle · bisküvi kutularını yanlarında patlatarak kır · buzlu şekeri eşleştirerek çöz · istenen renkten topla.'));
    i.appendChild(el('div', 'kart', '🔨 Çekiç: seçtiğin tek şekeri kırar. 🔀 Karıştırıcı: tahtayı karar. İkisi de hamle harcamaz, Günün Şekeri’nde kullanılmaz. Can sistemi ve bekleme yok.'));
  };
})();
ADCJS;
    return $p;
} );
