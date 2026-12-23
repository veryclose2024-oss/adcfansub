<?php

/**
 * Şekerim - ekran 2 (2026-12-23)
 * Oyun ekranı: dokunma, canlandırma, sonuç.
 * Oyun kodu parçası; gelistirme/sekerim/build.py üretir, elle değiştirme. Gerekir: Şekerim çekirdeği.
 */
add_filter( 'adc_sk_js', function( $p ) {
    $p[41] = <<<'ADCJS'
/* Şekerim: oyun ekranı. Döngü sadece bir şey hareket ederken çalışır. */
(function(){
  var SK = window.SK, M = SK.motor;
  var el = SK.el, dugme = SK.dugme;
  var O = null; /* açık oyun */
  var bekliyor = 0;
  var COVGU = ['', '', 'Tatlı!', 'Nefis!', 'Şahane!', 'Efsane!', 'ŞEKERİM!'];

  function simdi(){ return performance.now(); }
  SK.oyunKapat = function(){
    if (!O) return;
    // Yarıda kapatılsa da bitmiş tur (ve Günün Şekeri) sunucuya yazılsın
    if (O.jeton && !O.sonucta && O.ml.length && (O.g.bitti || O.mod === 'gunluk')) SK.ajax('adc_sk_bitti', {jeton: O.jeton, m: JSON.stringify(O.ml)}, function(r){ var v = SK.veriAl(); if (r && r.sayildi) { v.kayit = r.kayit; v.tablo = r.tablo; v.gunluk = r.gunluk; } });
    cancelAnimationFrame(O.raf); clearTimeout(O.ipucuZ); clearTimeout(O.uyuZ);
    window.removeEventListener('resize', O.boyutla);
    O = null;
  };

  SK.oyna = function(mod, n){
    var veri = SK.veriAl();
    if (mod === 'huzur') return basla(mod, 0, {m: new Array(65).join('.'), r: 5, h: 9999, g: {p: 1e12}}, (Math.random()*2e9)|0, null);
    if (!veri.uid) {
      if (mod === 'gunluk') return SK.gunlukSayfa();
      return basla(mod, n, SK.veri.b[n], (Math.random()*2e9)|0, null);
    }
    if (bekliyor) return; // çift dokunuş iki tur açmasın
    bekliyor = 1;
    var sayfaNo = SK.sayfaNo;
    SK.ajax('adc_sk_basla', {mod: mod, bolum: n}, function(d, hata){
      bekliyor = 0;
      if (sayfaNo !== SK.sayfaNo) return; // beklerken başka ekrana geçildi
      if (!d) { alert((hata && hata.mesaj) || 'Oyun başlatılamadı. Sayfayı yenileyip tekrar dener misin?'); return; }
      if (mod === 'gunluk') veri.gunluk.kalan = d.kalan;
      basla(mod, n, mod === 'gunluk' ? d.tahta : SK.veri.b[n], d.tohum, d.jeton);
    });
  };

  function basla(mod, n, b, tohum, jeton){
    var veri = SK.veriAl(), k = veri.kayit;
    var p = SK.sayfa(mod === 'bolum' ? 'Bölüm ' + (n+1) : mod === 'gunluk' ? 'Günün Şekeri' : '🌙 Huzur', function(){
      if (mod === 'huzur' || !O || !O.ml.length || O.g.bitti) return SK.menu();
      sor('Bölümden çıkılsın mı?', mod === 'gunluk' ? 'Bu deneme hakkın sayıldı, puanın da yazılacak.' : 'Bu turdaki hamlelerin silinir.', function(){ if (mod === 'gunluk') { O.g.bitti = 1; sonuc(); } else SK.harita(); });
    });
    var g = M.yeni(b, tohum, 0);
    O = {mod: mod, n: n, b: b, g: g, jeton: jeton, ml: [], sira: [], anim: null, raf: 0, sec: -1, cekic: 0, kirp: [], parca: [], yazi: [], sars: 0, ipucu: null,
      stok: {cekic: k.cekic || 0, kar: k.kar || 0}, gorunen: M.foto(g), patlayan: 0, sonPuan: -1};
    O.hud = el('div', 'hud'); p.appendChild(O.hud);
    O.hud.innerHTML = '<div class="h">Hamle<b></b></div><div class="hedef"></div><div class="p">Puan<b></b></div>';
    if (mod === 'bolum') { O.bar = el('div', 'bar', '<i></i>'); var y = [0, b.y[0], b.y[1]], en = b.y[1]*1.15; y.forEach(function(v, s){ var e = el('s', '', '★'); e.style.left = (s ? v/en*100 : 6) + '%'; e.v = v; O.bar.appendChild(e); }); O.en = en; p.appendChild(O.bar); }
    var alan = el('div', 'alan'); p.appendChild(alan);
    var yig = el('div', 'yigin'); alan.appendChild(yig); O.zc = el('canvas', 'zemin'); yig.appendChild(O.zc); O.cv = el('canvas'); O.cv.setAttribute('aria-label', 'Şeker tahtası'); yig.appendChild(O.cv); O.x = O.cv.getContext('2d'); O.alan = alan;
    var alt = el('div', 'alt'); p.appendChild(alt);
    O.mk = el('canvas'); O.mk.width = O.mk.height = 108; alt.appendChild(O.mk); SK.maskotCiz(O.mk, 0);
    O.soz = el('div', 'soz'); alt.appendChild(O.soz);
    if (mod !== 'gunluk') {
      O.dc = dugme('', 'kucuk', function(){ if (!O || O.anim || !O.stok.cekic) return; O.cekic = !O.cekic; O.dc.classList.toggle('sec', !!O.cekic); soyle(O.cekic ? 'Kırmak istediğin şekere dokun.' : 'Vazgeçtik.'); });
      O.dk = dugme('', 'kucuk', function(){ if (!O || O.anim || !O.stok.kar || O.g.bitti) return; O.stok.kar--; hamle([-2, 0]); });
      alt.appendChild(O.dc); alt.appendChild(O.dk);
    }
    soyle(mod === 'huzur' ? 'Hedef yok, acele yok. Sadece patlat 🌿' : mod === 'gunluk' ? '25 hamle. Büyük patlamaları kovala!' : ipucuYazi(b, n));
    O.boyutla = boyutla; window.addEventListener('resize', boyutla);
    O.cv.addEventListener('pointerdown', bas); O.cv.addEventListener('pointermove', surukle); O.cv.addEventListener('pointerup', function(){ if (O) O.tut = null; }); O.cv.addEventListener('pointercancel', function(){ if (O) O.tut = null; });
    boyutla(); hud(); ipucuKur();
    SK.muzik(true);
  }
  function ipucuYazi(b, n){
    if (n === 0) return 'Bir şekeri yanındakine kaydır, 3’ünü yan yana getir!';
    if (n === 1) return '4 tanesini birleştirirsen çizgili şeker doğar.';
    if (n === 2) return '5’li yap: gökkuşağı şekeri! L şekli de paketli verir.';
    if (b.g.j && n <= 12) return 'Pembe jöleyi üstündeki şekeri patlatarak temizle.';
    if (b.g.k && n <= 42) return 'Kutuların yanında patlat, kırılsınlar.';
    if (b.g.i && n <= 62) return 'Buzlu şekeri eşleştirmeye kat, buzu çözülsün.';
    return (n+1) % 10 === 0 ? 'Bu biraz inatçı bir bölüm. Ben sana güveniyorum ♥' : 'Hazır olunca başla. Acele yok.';
  }
  function soyle(s){ if (O) O.soz.textContent = s; }

  function sor(baslik, yazi, evet){
    var p = el('div', 'perde'), k = el('div', 'kutu', '<h3>' + baslik + '</h3><p>' + yazi + '</p>'), g = el('div', 'izgara');
    g.appendChild(dugme('Devam et', '', function(){ p.remove(); })); g.appendChild(dugme('Çık', '', function(){ p.remove(); evet(); }));
    k.appendChild(g); p.appendChild(k); O.alan.parentNode.appendChild(p);
  }

  function boyutla(){
    if (!O) return;
    var w = Math.min(O.alan.clientWidth - 8, O.alan.clientHeight - 4, 472), dpr = Math.min(1.6, window.devicePixelRatio || 1);
    w = Math.max(240, w);
    O.w = w; O.h = w / 8; zeminAn = '';
    O.cv.style.width = O.cv.style.height = w + 'px';
    O.cv.width = O.cv.height = Math.round(w * dpr);
    O.dpr = dpr;
    ciz(simdi());
  }

  function hud(){
    var g = O.anim || O.sira.length ? O.gorunen : O.g, h = O.g.hedef;
    O.hud.querySelector('.h b').textContent = O.mod === 'huzur' ? '∞' : g.hamle;
    O.hud.querySelector('.p b').textContent = g.puan.toLocaleString('tr');
    var l = [], i, say = function(a){ return a.reduce(function(t, v){ return t + (v ? 1 : 0); }, 0); };
    if (O.mod === 'huzur') l.push(['🌿', '']);
    else if (O.mod === 'gunluk') l.push(['📅', 'en yüksek puan']);
    else {
      if (h.p) l.push(['🎯', g.puan >= h.p ? '✓' : h.p.toLocaleString('tr')]);
      if (h.c) h.c.forEach(function(c){ l.push([c[0], Math.max(0, c[1] - g.top[c[0]]) || '✓']); });
      if (h.j) l.push(['<span style="display:inline-block;width:18px;height:18px;border-radius:5px;background:#ff9bd0;border:2px solid #e0559a"></span>', say(g.j) || '✓']);
      if (h.k) l.push(['📦', say(g.kutu) || '✓']);
      if (h.i) l.push(['🧊', say(g.buz) || '✓']);
    }
    var kutu = O.hud.querySelector('.hedef'), iz = l.join('|');
    if (kutu.iz !== iz) {
      kutu.iz = iz; kutu.innerHTML = '';
      l.forEach(function(s){
        var e = el('i');
        if (typeof s[0] === 'number') { var c = el('canvas'); c.width = c.height = 48; c.getContext('2d').drawImage(SK.seker(s[0], 0, 48), 0, 0); e.appendChild(c); e.appendChild(document.createTextNode(s[1])); }
        else e.innerHTML = s[0] + ' ' + s[1];
        kutu.appendChild(e);
      });
    }
    if (O.bar) {
      O.bar.firstChild.style.transform = 'scaleX(' + Math.min(1, g.puan / O.en) + ')';
      [].forEach.call(O.bar.querySelectorAll('s'), function(e){ e.className = g.puan >= e.v && (e.v || O.g.kazandi) ? 'dolu' : ''; });
    }
    if (O.dc) { O.dc.innerHTML = '🔨 ' + O.stok.cekic; O.dk.innerHTML = '🔀 ' + O.stok.kar; O.dc.disabled = !O.stok.cekic; O.dk.disabled = !O.stok.kar; }
  }

  /* ---------- dokunma ---------- */
  function hucre(e){
    var r = O.cv.getBoundingClientRect(), x = Math.floor((e.clientX - r.left - r.width*.025) / (r.width*.95/8)), y = Math.floor((e.clientY - r.top - r.height*.025) / (r.height*.95/8));
    return x < 0 || y < 0 || x > 7 || y > 7 ? -1 : y*8 + x;
  }
  function mesgul(){ return !O || O.anim || O.sira.length || O.g.bitti; }
  function bas(e){
    if (mesgul()) return;
    e.preventDefault();
    var i = hucre(e); if (i < 0) return;
    if (O.cekic) {
      if (O.g.bos[i] || (O.g.c[i] === -1 && !O.g.kutu[i])) return;
      O.cekic = 0; O.dc.classList.remove('sec'); O.stok.cekic--; hamle([-1, i]); return;
    }
    if (O.sec >= 0 && M.komsu(O.sec, i)) { var a = O.sec; O.sec = -1; dene(a, i); return; }
    if (O.g.bos[i] || O.g.c[i] === -1 || O.g.buz[i]) { O.sec = -1; ciz(simdi()); return; }
    O.sec = i; O.tut = {i: i, x: e.clientX, y: e.clientY}; SK.ses('dokun'); ciz(simdi());
    try { O.cv.setPointerCapture(e.pointerId); } catch (x) {}
  }
  function surukle(e){
    if (!O || !O.tut || mesgul()) return;
    var dx = e.clientX - O.tut.x, dy = e.clientY - O.tut.y, esik = O.h * .35;
    if (Math.abs(dx) < esik && Math.abs(dy) < esik) return;
    var i = O.tut.i, j = Math.abs(dx) > Math.abs(dy) ? (dx > 0 ? (i%8 < 7 ? i+1 : -1) : (i%8 ? i-1 : -1)) : (dy > 0 ? i+8 : i-8);
    O.tut = null; O.sec = -1;
    if (j >= 0 && j < 64) dene(i, j); else ciz(simdi());
  }
  function dene(a, b){
    if (!M.gecerli(O.g, a, b)) {
      SK.ses('yok');
      if (!O.g.bos[b] && O.g.id[a] && O.g.id[b]) { O.sira.push({t: 'sallan', a: a, b: b}); oynat(); } else ciz(simdi());
      return;
    }
    hamle([a, b]);
  }
  function hamle(m){
    var ol = [];
    O.ipucu = null; clearTimeout(O.ipucuZ);
    if (!M.oyna(O.g, m, ol, O.mod !== 'bolum')) return;
    O.ml.push(m);
    if (O.mod === 'huzur') { O.g.hamle = 9999; O.g.bitti = 0; }
    O.patlayan = 0;
    O.sira = O.sira.concat(ol);
    hud(); oynat();
  }

  /* ---------- canlandırma ---------- */
  var SURE = {deg: 130, sallan: 220, pat: 210, dus: 230, kar: 420, don: 320};
  function oynat(){ if (O && !O.raf) O.raf = requestAnimationFrame(kare); }
  function sonraki(t){
    var e = O.sira.shift();
    if (!e) return false;
    var onc = O.gorunen, a = {e: e, t0: t, sure: SURE[e.t] || 200, onc: onc};
    if (O.sira.length > 40) a.sure *= .6;
    var yer = {}, i;
    for (i = 0; i < 64; i++) if (onc.id[i]) yer[onc.id[i]] = i;
    a.yer = yer;
    if (e.t === 'pat') {
      a.giden = [];
      var kalan = {}; for (i = 0; i < 64; i++) if (e.id[i]) kalan[e.id[i]] = 1;
      for (i = 0; i < 64; i++) if (onc.id[i] && !kalan[onc.id[i]]) a.giden.push([i, onc.c[i], onc.o[i]]);
      efekt(e, a.giden);
      if (e.fx.length) a.sure = 300;
    }
    if (e.t === 'dus') {
      a.nereden = [];
      var yeni = [0,0,0,0,0,0,0,0];
      for (i = 63; i >= 0; i--) if (e.id[i]) {
        var es = yer[e.id[i]];
        if (es === undefined) { var x = i % 8; yeni[x]++; a.nereden[i] = -yeni[x]; }
        else a.nereden[i] = es >> 3;
      }
    }
    if (e.t === 'kar') soyle('Hamle kalmadı, tahtayı karıştırdım 🔀');
    if (e.t === 'don' && e.yagmur) { soyle('Kalan hamlelerin şeker yağmuruna dönüştü! 🌈'); yaz('Şeker Yağmuru!', 3.5, 3, 1.5); SK.ses('guclu'); }
    O.anim = a;
    return true;
  }
  function yaz(s, x, y, b){ O.yazi.push({s: s, x: x, y: y, b: b || 1, t0: simdi()}); if (O.yazi.length > 8) O.yazi.shift(); }
  function efekt(e, giden){
    var i, k, t = simdi(), g;
    var adet = giden.length > 20 ? 3 : 6;
    for (i = 0; i < giden.length; i++) {
      g = giden[i];
      for (k = 0; k < adet && O.parca.length < 160; k++) {
        var a = Math.random()*6.29, v = 2 + Math.random()*4;
        O.parca.push({x: g[0]%8 + .5, y: (g[0]>>3) + .5, vx: Math.cos(a)*v, vy: Math.sin(a)*v - 1.5, t0: t, r: .05 + Math.random()*.08, c: g[1] >= 0 ? SK.RENK[g[1]][0] : '#fff', kalp: SK.veriAl().koz.kalp});
      }
    }
    for (i = 0; i < e.fx.length; i++) O.kirp.push({f: e.fx[i], t0: t});
    O.patlayan += e.adet || 0;
    if (e.fx.length) { SK.ses(e.fx.length > 2 ? 'guclu' : 'ozel'); O.sars = t; } else if (e.yap.length) SK.ses('ozel');
    SK.ses('pat', e.kat);
    if (giden.length) { var o = giden[(giden.length/2)|0][0]; if (e.kazanc > 0) yaz('+' + e.kazanc, o%8, o>>3, .7); }
    if (e.kat >= 3 || giden.length >= 9) { var s = COVGU[Math.min(6, Math.max(e.kat, giden.length >= 20 ? 5 : giden.length >= 12 ? 3 : 2))]; if (s && O.sonCovgu !== s) { O.sonCovgu = s; yaz(s, 3.5, 3.2, 1.6); soyle(s + ' 😍'); SK.maskotCiz(O.mk, 1); } }
  }

  function yumusak(k){ return k < .5 ? 2*k*k : 1 - Math.pow(-2*k + 2, 2)/2; }
  var zeminAn = '';
  function zemin(x, g, h){
    var i, X, Y, koz = SK.veriAl().koz, an = g.bos.join('') + O.cv.width + (koz.gece ? 'g' : koz.altin ? 'a' : '');
    /* tahtanın çerçevesi ve kareleri değişmez: alttaki ayrı tuvale bir kez çizilir, her karede yeniden boyanmaz */
    if (an !== zeminAn) {
      zeminAn = an; O.zc.width = O.zc.height = O.cv.width; O.zc.style.width = O.zc.style.height = O.cv.style.width;
      var z = O.zc.getContext('2d'); z.scale(O.dpr, O.dpr);
      var renk = koz.gece ? ['#1d1440','#261b50','#8f7bff'] : koz.altin ? ['#b98a1e','#c99a2c','#ffe27a'] : ['#4d55a6','#5a63b8','#ffffff'];
      var kat = function(pay, boya){ z.fillStyle = boya; for (var n = 0; n < 64; n++) if (!g.bos[n]) { kose(z, (n%8)*h - pay, (n>>3)*h - pay, h + pay*2, h + pay*2, h*.24 + pay); z.fill(); } };
      z.save(); z.translate(O.w*.025, O.w*.025); z.scale(.95, .95);
      kat(h*.17, 'rgba(40,20,90,.35)'); kat(h*.12, renk[2]); kat(h*.04, renk[0]);
      for (i = 0; i < 64; i++) {
        if (g.bos[i]) continue;
        X = (i%8)*h; Y = (i>>3)*h;
        z.fillStyle = renk[(i%8 + (i>>3)) % 2]; kose(z, X + 1, Y + 1, h - 2, h - 2, h*.2); z.fill();
        z.fillStyle = 'rgba(255,255,255,.09)'; z.fillRect(X + h*.14, Y + 2, h*.72, h*.07);
      }
      z.restore();
    }
    for (i = 0; i < 64; i++) {
      if (!g.j[i]) continue;
      X = (i%8)*h; Y = (i>>3)*h;
      x.fillStyle = g.j[i] > 1 ? '#ff2f9e' : '#ff8fd0'; kose(x, X+1.5, Y+1.5, h-3, h-3, h*.24); x.fill();
      x.strokeStyle = '#ffd6ee'; x.lineWidth = 2; x.stroke();
      x.fillStyle = 'rgba(255,255,255,.6)'; kose(x, X+h*.14, Y+h*.09, h*.42, h*.1, h*.05); x.fill();
    }
  }
  function kose(x, a, b, w, h, r){ x.beginPath(); x.moveTo(a+r, b); x.arcTo(a+w, b, a+w, b+h, r); x.arcTo(a+w, b+h, a, b+h, r); x.arcTo(a, b+h, a, b, r); x.arcTo(a, b, a+w, b, r); x.closePath(); }
  function kutuCiz(x, X, Y, h, kat){
    x.fillStyle = kat > 1 ? '#8a5a2b' : '#d79a55'; kose(x, X+h*.07, Y+h*.07, h*.86, h*.86, h*.16); x.fill();
    x.strokeStyle = '#6b4020'; x.lineWidth = h*.05; x.stroke();
    x.fillStyle = kat > 1 ? '#d79a55' : '#f3cd92'; x.fillRect(X+h*.2, Y+h*.44, h*.6, h*.12); x.fillRect(X+h*.44, Y+h*.2, h*.12, h*.6);
  }
  function seker(x, c, o, X, Y, h, ol){
    if (c === -1) return;
    var img = SK.seker(c < 0 ? 0 : c, o, Math.round(h*.95*O.dpr)), b = h*(ol || 1); // tahta %95 çizildiği için resim birebir piksel
    x.drawImage(img, X + (h-b)/2, Y + (h-b)/2, b, b);
  }
  function ciz(t){
    if (!O || !O.w) return;
    var x = O.x, h = O.h, a = O.anim, k = a ? Math.min(1, (t - a.t0)/a.sure) : 1;
    var g = a ? (a.e.t === 'pat' ? (k < .45 ? a.onc : a.e) : a.e.t === 'sallan' ? a.onc : a.e) : O.gorunen;
    var i, X, Y, s;
    x.setTransform(O.dpr, 0, 0, O.dpr, 0, 0);
    x.clearRect(0, 0, O.w, O.w);
    if (t - O.sars < 220) { s = (1 - (t - O.sars)/220)*3; x.translate(Math.sin(t*.09)*s, Math.cos(t*.11)*s); }
    x.translate(O.w*.025, O.w*.025); x.scale(.95, .95);
    zemin(x, g, h);
    for (i = 0; i < 64; i++) {
      X = (i%8)*h; Y = (i>>3)*h;
      if (g.kutu[i]) { kutuCiz(x, X, Y, h, g.kutu[i]); continue; }
      if (g.c[i] === -1) continue;
      var ox = X, oy = Y, ol = 1;
      if (a) {
        var e = a.e;
        if (e.t === 'deg' && (i === e.a || i === e.b)) { var d = i === e.a ? e.b : e.a; ox = (d%8)*h + (X - (d%8)*h)*yumusak(k); oy = (d>>3)*h + (Y - (d>>3)*h)*yumusak(k); }
        else if (e.t === 'sallan' && (i === a.e.a || i === a.e.b)) { var d2 = i === e.a ? e.b : e.a, m = Math.sin(k*Math.PI)*.45; ox = X + ((d2%8)*h - X)*m; oy = Y + ((d2>>3)*h - Y)*m; }
        else if (e.t === 'dus' && a.nereden[i] !== undefined && a.nereden[i] !== (i>>3)) { var ky = k*k; if (k > .8) ky = .64 + (k-.8)*1.8 + Math.sin((k-.8)*5*Math.PI)*.0; oy = a.nereden[i]*h + (Y - a.nereden[i]*h)*Math.min(1, ky); }
        else if (e.t === 'kar') { var es = a.yer[e.id[i]]; if (es !== undefined) { var z = yumusak(k); ox = (es%8)*h + (X - (es%8)*h)*z; oy = (es>>3)*h + (Y - (es>>3)*h)*z; } }
        else if (e.t === 'don' && g.o[i] && !a.onc.o[i]) ol = 1 + Math.sin(k*Math.PI)*.35;
        else if (e.t === 'pat' && k >= .45 && g.id[i] && a.yer[g.id[i]] === undefined) ol = .4 + (k-.45)/.55*.6 + Math.sin((k-.45)/.55*Math.PI)*.3;
      }
      if (O.sec === i) ol = 1.14;
      if (O.ipucu && (i === O.ipucu[0] || i === O.ipucu[1])) ol = 1 + Math.abs(Math.sin(t*.008))*.14;
      if (O.sec === i) { x.strokeStyle = '#ffb300'; x.lineWidth = 3; kose(x, X+2, Y+2, h-4, h-4, h*.2); x.stroke(); }
      seker(x, g.c[i], g.o[i], ox, oy, h, ol);
      if (g.buz[i]) { x.fillStyle = 'rgba(170,225,255,.55)'; kose(x, X+2, Y+2, h-4, h-4, h*.18); x.fill(); x.strokeStyle = '#fff'; x.lineWidth = 2; x.stroke(); x.beginPath(); x.moveTo(X+h*.18, Y+h*.4); x.lineTo(X+h*.4, Y+h*.18); x.stroke(); }
    }
    if (a && a.e.t === 'pat' && k < .45) for (i = 0; i < a.giden.length; i++) {
      var gd = a.giden[i]; x.globalAlpha = k/.45*.7; x.fillStyle = '#fff'; x.beginPath(); x.arc((gd[0]%8+.5)*h, ((gd[0]>>3)+.5)*h, h*(.2 + k*.6), 0, 6.29); x.fill(); x.globalAlpha = 1;
    }
    for (i = O.kirp.length - 1; i >= 0; i--) {
      var kr = O.kirp[i], q = (t - kr.t0)/320, f = kr.f;
      if (q >= 1) { O.kirp.splice(i, 1); continue; }
      var cx = (f[1]%8+.5)*h, cy = ((f[1]>>3)+.5)*h;
      x.globalAlpha = 1 - q;
      if (f[0] === 's') { x.fillStyle = '#fff'; var yk = h*.7*(1-q); x.fillRect(cx - q*O.w, cy - yk/2, q*O.w*2, yk); }
      else if (f[0] === 'd') { x.fillStyle = '#fff'; var gn = h*.7*(1-q); x.fillRect(cx - gn/2, cy - q*O.w, gn, q*O.w*2); }
      else if (f[0] === 'p') { x.strokeStyle = '#fff'; x.lineWidth = h*.25*(1-q); x.beginPath(); x.arc(cx, cy, h*(.4 + q*(f[2] ? f[2]+.6 : .6)), 0, 6.29); x.stroke(); }
      else { x.strokeStyle = SK.RENK[(i % 6)][0]; x.lineWidth = 3; x.beginPath(); x.moveTo(cx, cy); x.lineTo((f[2]%8+.5)*h, ((f[2]>>3)+.5)*h); x.stroke(); }
      x.globalAlpha = 1;
    }
    for (i = O.parca.length - 1; i >= 0; i--) {
      var pc = O.parca[i], yas = (t - pc.t0)/1000;
      if (yas > .6) { O.parca.splice(i, 1); continue; }
      var px = (pc.x + pc.vx*yas)*h, py = (pc.y + pc.vy*yas + 6*yas*yas)*h, pr = pc.r*h*(1 - yas/.6)*1.4;
      x.fillStyle = pc.c;
      if (pc.kalp) { x.beginPath(); x.arc(px-pr*.5, py, pr*.65, 0, 6.29); x.arc(px+pr*.5, py, pr*.65, 0, 6.29); x.moveTo(px-pr*1.1, py+pr*.2); x.lineTo(px, py+pr*1.5); x.lineTo(px+pr*1.1, py+pr*.2); x.fill(); }
      else { x.beginPath(); x.arc(px, py, pr, 0, 6.29); x.fill(); }
    }
    x.textAlign = 'center'; x.textBaseline = 'middle';
    for (i = O.yazi.length - 1; i >= 0; i--) {
      var yz = O.yazi[i], o2 = (t - yz.t0)/900;
      if (o2 >= 1) { O.yazi.splice(i, 1); continue; }
      var bb = h*.55*yz.b*(o2 < .2 ? .5 + o2*2.5 : 1);
      x.globalAlpha = o2 > .7 ? (1-o2)/.3 : 1;
      x.font = '900 ' + Math.round(bb) + 'px Segoe UI,Roboto,sans-serif';
      x.lineWidth = bb*.22; x.lineJoin = 'round'; x.strokeStyle = '#fff';
      var tx = Math.max(x.measureText(yz.s).width/2 + 4, Math.min(O.w - x.measureText(yz.s).width/2 - 4, (yz.x+.5)*h)), ty = (yz.y+.5)*h - o2*h*.9;
      x.strokeText(yz.s, tx, ty); x.fillStyle = '#e0187a'; x.fillText(yz.s, tx, ty);
      x.globalAlpha = 1;
    }
  }
  function kare(t){
    if (!O) return;
    O.raf = 0;
    if (O.anim && t - O.anim.t0 >= O.anim.sure) {
      if (O.anim.e.t !== 'sallan') O.gorunen = O.anim.e;
      O.anim = null; hud();
    }
    if (!O.anim && O.sira.length) sonraki(t);
    ciz(t);
    if (O.anim || O.sira.length || O.parca.length || O.yazi.length || O.kirp.length || O.ipucu) { O.raf = requestAnimationFrame(kare); return; }
    durdu();
  }
  function durdu(){
    O.gorunen = M.foto(O.g); O.sonCovgu = '';
    hud(); ciz(simdi()); SK.maskotCiz(O.mk, 0);
    var k = SK.kayit();
    if (O.patlayan) { if (!SK.veriAl().uid || O.mod === 'huzur') { k.top = (k.top || 0) + O.patlayan; SK.misafirYaz(); } O.patlayan = 0; }
    if (O.g.bitti && !O.sonucta) return sonuc();
    ipucuKur();
  }
  function ipucuKur(){
    clearTimeout(O.ipucuZ); clearTimeout(O.uyuZ);
    O.ipucuZ = setTimeout(function(){
      if (!O || mesgul() || document.hidden) return;
      var l = M.hamleler(O.g); if (!l.length) return;
      O.ipucu = l[(Math.random()*l.length)|0]; soyle('Şuraya bir bak 👀'); oynat();
      O.uyuZ = setTimeout(function(){ if (O) { O.ipucu = null; } }, 2600);
    }, 7000);
  }

  /* ---------- sonuç ---------- */
  function sonuc(){
    var o = O, g = o.g, veri = SK.veriAl(), k = veri.kayit;
    o.sonucta = 1; clearTimeout(o.ipucuZ);
    var kazandi = !!g.kazandi, gunluk = o.mod === 'gunluk';
    var yildiz = kazandi ? (g.puan >= o.b.y[1] ? 3 : g.puan >= o.b.y[0] ? 2 : 1) : 0;
    SK.ses(kazandi || gunluk ? 'kazan' : 'bitti');
    if (!veri.uid && o.mod === 'bolum') {
      k.cekic = o.stok.cekic; k.kar = o.stok.kar;
      if (kazandi) {
        if (!k.y[o.n]) { if ((o.n+1) % 5 === 0) k.cekic = Math.min(20, k.cekic+1); if ((o.n+1) % 10 === 0) k.kar = Math.min(20, k.kar+1); }
        for (var q = 0; q < o.n; q++) { k.y[q] = k.y[q] || 0; k.s[q] = k.s[q] || 0; }
        k.y[o.n] = Math.max(k.y[o.n] || 0, yildiz); k.s[o.n] = Math.max(k.s[o.n] || 0, g.puan);
      }
      SK.misafirYaz();
    }
    var p = el('div', 'perde'), kt = el('div', 'kutu'); p.appendChild(kt);
    var mk = el('canvas'); mk.width = mk.height = 180; mk.style.width = mk.style.height = '90px'; SK.maskotCiz(mk, kazandi || gunluk ? 1 : 0); kt.appendChild(mk);
    var baslik = gunluk ? 'Günün turu bitti!' : kazandi ? ['', 'Başardın!', 'Harika!', 'Muhteşem!'][yildiz] : 'Az kaldı!';
    kt.appendChild(el('h3', '', baslik));
    if (kazandi) kt.appendChild(el('div', 'yildizlar', '<b>★</b>'.repeat(yildiz) + '★'.repeat(3 - yildiz)));
    kt.appendChild(el('p', '', kazandi || gunluk ? '<b style="font-size:22px">' + g.puan.toLocaleString('tr') + '</b> puan' : 'Hamleler bitti. Yeni tahta her seferinde farklı, bir daha deneyelim mi?'));
    var mesaj = el('div', 'soluk', ''); kt.appendChild(mesaj);
    var d = el('div', 'izgara'); kt.appendChild(d);
    function dugmeler(){
      d.innerHTML = '';
      if (gunluk) { d.appendChild(dugme('Menü', '', SK.menu)); d.appendChild(dugme('Sıralama', '', function(){ SK.gunlukSayfa(); })); }
      else {
        d.appendChild(dugme('Harita', '', function(){ SK.harita((o.n/20)|0); }));
        if (kazandi && o.n < SK.veri.b.length - 1) d.appendChild(dugme('Sıradaki ▶', 'ana', function(){ SK.oyna('bolum', o.n+1); }));
        else d.appendChild(dugme('Tekrar ↻', 'ana', function(){ SK.oyna('bolum', o.n); }));
      }
    }
    o.alan.parentNode.appendChild(p);
    if (!o.jeton) { dugmeler(); if (!veri.uid && kazandi) mesaj.textContent = 'Giriş yaparsan puanın sıralamaya yazılır.'; return; }
    gonder(3);
    function gonder(hak){
      mesaj.textContent = 'Kaydediliyor…'; d.innerHTML = '';
      SK.ajax('adc_sk_bitti', {jeton: o.jeton, m: JSON.stringify(o.ml)}, function(r){
        if (!r) {
          mesaj.textContent = 'Kaydedilemedi. İnternetini kontrol et.';
          d.appendChild(dugme('Tekrar kaydet', '', function(){ gonder(hak-1); })); d.appendChild(dugme('Menü', '', SK.menu));
          return;
        }
        if (!r.sayildi) mesaj.textContent = 'Bu tur sayılamadı (oyun başka sekmede yeniden başlamış olabilir).';
        else {
          veri.kayit = r.kayit; veri.tablo = r.tablo; veri.gunluk = r.gunluk;
          mesaj.innerHTML = r.mesaj.map(SK.kacis).join('<br>');
        }
        dugmeler();
      });
    }
  }
})();
ADCJS;
    return $p;
} );
