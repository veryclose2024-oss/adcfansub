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
